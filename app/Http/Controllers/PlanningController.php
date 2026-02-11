<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserver;
use App\Models\Facture;
use App\Models\Prestation;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Models\Reservation;
use App\Models\Client;
use App\Models\Employe;
use Illuminate\Support\Facades\Auth;

class PlanningController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index(Request $request)
    {
        $dateInput = $request->input('date', session('planning_date'));

        if ($dateInput) {
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dateInput)) {
                $date = \Carbon\Carbon::createFromFormat('d/m/Y', $dateInput)->format('Y-m-d');
            } else {
                $date = \Carbon\Carbon::parse($dateInput)->format('Y-m-d');
            }
        } else {
            $date = \Carbon\Carbon::today()->format('Y-m-d');
        }

        session(['planning_date' => $date]);

        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;

        $employes = Employe::where('idpro', $idPro)
                ->with('personne')
                ->get();

        $query = Reservation::where('datereservation', $date)
            ->where('statut', 'VALIDE') 
            ->whereHas('employe', function($q) use ($idPro) {
                $q->where('idpro', $idPro);
            })
            ->with(['reserver.client.personne', 'reserver.prestation', 'employe.personne'])
            ->orderBy('heurereservation', 'asc');

        if ($request->filled('employe_id')) {
            $query->where('idemploye', $request->input('employe_id'));
        }

        $reservations = $query->get();

        $clientIds = $reservations
            ->flatMap(fn($r) => $r->reserver->pluck('idclient'))
            ->filter()
            ->unique()
            ->values();
        
        $facturesByClient = Facture::whereDate('dateecheance', $date)
            ->whereIn('idclient', $clientIds)
            ->orderByDesc('numfacture')
            ->get()
            ->keyBy('idclient');
        
        $aTraiterCount = $reservations->filter(function ($rdv) use ($facturesByClient) {
            $clientId = optional($rdv->reserver->first())->idclient;
            return $rdv->statut === 'VALIDE' && $clientId && !isset($facturesByClient[$clientId]);
        })->count();

        return view('planning.rendezvous', compact('reservations', 'date', 'employes', 'facturesByClient', 'aTraiterCount'));
    }

    protected function createFactureFromReservation(Reservation $reservation, float $fraisPercent = 100, ?string $newStatut = 'TERMINE')
    {
        $reservation->load(['reserver.prestation', 'reserver.client', 'employe']);

        $details = $reservation->reserver;

        if ($details->isEmpty()) {
            throw new \Exception('Aucune prestation liée à ce rendez-vous, facture impossible.');
        }

        $firstDetail = $details->first();
        if (!$firstDetail || !$firstDetail->client) {
             throw new \Exception('Client introuvable pour ce rendez-vous.');
        }
        $clientId = $firstDetail->idclient;

        $prestationIds = $details->pluck('idprestation')->filter()->unique()->values();

        if ($prestationIds->isEmpty()) {
            throw new \Exception('Aucune prestation valide trouvée pour ce rendez-vous.');
        }

        $totalTTC = $details->sum(function ($detail) {
            $prestation = $detail->prestation;
            if (!$prestation) return 0;
            $tva = $prestation->taxeapplicable ?? 0;
            return $prestation->prixht * (1 + $tva / 100);
        });

        $totalTTC = round($totalTTC * ($fraisPercent / 100), 2);

        if ($totalTTC <= 0 && $fraisPercent > 0) {
            throw new \Exception('Montant total nul ou négatif, facture non générée.');
        }

        return DB::transaction(function () use ($reservation, $clientId, $prestationIds, $totalTTC, $newStatut) {
            $user = Auth::user();
            $idpro = $user->idpro ?? $user->id;
        
            $existingFacture = Facture::where('idclient', $clientId)
                ->whereDate('dateecheance', $reservation->datereservation)
                ->where('idpro', $idpro)
                ->orderByDesc('numfacture')
                ->first();

            if ($existingFacture) {
                $existingFacture->montanttotal = round(((float)$existingFacture->montanttotal + (float)$totalTTC), 2);
                $existingFacture->save();
            
                $existingFacture->prestation()->syncWithoutDetaching($prestationIds->all());
            
                if ($newStatut && $newStatut !== 'FACTURE') {
                    $reservation->statut = $newStatut;
                    $reservation->save();
                }
            
                return $existingFacture;
            }

            $facture = Facture::create([
                'idclient'        => $clientId,
                'idmodereglement' => 1,
                'datefacture'     => now()->toDateString(),
                'dateecheance'    => $reservation->datereservation,
                'montanttotal'    => $totalTTC,
                'statutpaiement'  => 'En attente',
                'idpro'           => $idpro
            ]);

            $facture->prestation()->attach($prestationIds->all());

            if ($newStatut) {
                $reservation->statut = $newStatut;
                $reservation->save();
            }

            return $facture;
        });
    }

    public function genererFactureAbsence(Request $request)
    {
        $idClient = $request->input('idclient');
        $idPrestation = $request->input('idprestation');
        $idReservation = $request->input('idreservation');

        if (!$idClient || !$idPrestation || !$idReservation) {
            return redirect()->back()->with('error', 'Erreur : Informations manquantes.');
        }

        $reservation = Reservation::findOrFail($idReservation);
        $rdvDateTime = \Carbon\Carbon::parse($reservation->datereservation . ' ' . $reservation->heurereservation);
        $now = now();

        if ($now->greaterThanOrEqualTo($rdvDateTime->copy()->addMinutes(15))) {
            $fraisPercent = 100;
            $motif = 'Client absent (>15 min) (100%)';
        } elseif ($now->greaterThanOrEqualTo($rdvDateTime->copy()->subHours(24))) {
            $fraisPercent = 30;
            $motif = 'Annulation < 24h (30%)';
        } else {
            $fraisPercent = 0;
            $motif = 'Annulation > 24h (0%)';
        }

        if ($fraisPercent === 0) {
            Reservation::where('idreservation', $idReservation)->update(['statut' => 'ABSENT']);
            return redirect()->back()->with('success', "Aucun frais généré : $motif. Le client n'a rien à payer.");
        }

        $prestation = Prestation::findOrFail($idPrestation);
        $tva = $prestation->taxeapplicable ?? 20;
        $prixTtc = $prestation->prixht * (1 + $tva / 100); 

        $montantAvecFrais = round($prixTtc * ($fraisPercent / 100), 2);

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $idpro = $user->idpro ?? $user->id;

            $facture = new Facture();
            $facture->idclient = $idClient;
            $facture->idmodereglement = 1;
            $facture->datefacture = now()->toDateString();
            $facture->dateecheance = now()->toDateString();
            $facture->montanttotal = $montantAvecFrais;
            $facture->statutpaiement = 'En attente';
            $facture->idpro = $idpro;
            $facture->timestamps = false;
            $facture->save();

            DB::table('facturerprestation')->insert([
                'idprestation' => $idPrestation,
                'numfacture'   => $facture->numfacture,
            ]);

            Reservation::where('idreservation', $idReservation)
                ->update(['statut' => 'ABSENT']);

            DB::commit();

            return redirect()->back()
                ->with('generated_factures', [$facture->numfacture]) 
                ->with('facture_created', [
                    'idreservation' => $idReservation,
                    'numfacture'    => $facture->numfacture,
                    'fraisPercent'  => $fraisPercent,
                    'motif'         => $motif,
                    'montant'       => $montantAvecFrais,
                ])
                ->with('success', "Facture N°{$facture->numfacture} générée : $motif.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur technique : ' . $e->getMessage());
        }
    }

    public function annulerRdvClient(Request $request)
    {
        $idReservation = $request->input('idreservation');
        if (!$idReservation) return redirect()->back()->with('error', 'Erreur : idreservation manquant.');

        $reservation = Reservation::findOrFail($idReservation);
        $tz = config('app.timezone', 'Europe/Paris');

        $rdvDateTime = \Carbon\Carbon::createFromFormat(
            'Y-m-d H:i:s',
            $reservation->datereservation . ' ' . $reservation->heurereservation,
            $tz
        );

        $now = \Carbon\Carbon::now($tz);
        $diffSeconds = $now->diffInSeconds($rdvDateTime, false);

        if ($diffSeconds <= 0) {
            return redirect()->back()->with('error', "Impossible : le rendez-vous est déjà passé.");
        }

        
        if ($diffSeconds >= 24 * 3600) {
            $reservation->statut = 'ANNULATION_CLIENT'; 
            $reservation->save();
            return redirect()->back()->with('success', "Annulation client enregistrée : aucun frais (> 24h).");
        }

        
        try {
            $facture = $this->createFactureFromReservation($reservation, 30, 'ANNULATION_CLIENT');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()
            ->with('success', "Facture de pénalité générée.");
    }

    public function annulerRdvIntervenant(Request $request)
    {
        $idReservation = $request->input('idreservation');
        $idClient = $request->input('idclient');

        DB::beginTransaction();
        try {
            $detailsToBeDeleted = Reserver::where('idreservation', $idReservation);
            $detailsToBeDeleted->delete();

            $theReservationToBeDeleted = Reservation::where('idreservation', $idReservation);
            $theReservationToBeDeleted->delete();
            
            $clientEmail = null;
            $client = Client::find($idClient);
            if ($client && !empty($client->email)) {
                $clientEmail = $client->email;
            } else {
            }

            $sujet = "Annulation de votre Rendez-vous Hunimalis";
            $messageContent = "Bonjour,\n\nVotre rendez-vous est annulé en raison de l'absence de votre toiletteur.\n\nCordialement,\nHunimalis.";

            if ($clientEmail) {
                try {
                    Mail::raw($messageContent, function ($m) use ($clientEmail, $sujet) {
                        $m->to($clientEmail)->subject($sujet);
                    });
                } catch (\Exception $e) {}
            }

            DB::commit();
            return redirect()->back()->with('success', 'Rendez-vous annulé et retiré du planning.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function genererFactureRdv(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'idreservation' => 'required|integer|exists:reservation,idreservation',
        ]);

        $reservation = Reservation::findOrFail($data['idreservation']);

        try {
            $facture = $this->createFactureFromReservation($reservation, 100, 'TERMINE');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('factures.show', $facture->numfacture)
            ->with('success', 'La facture pour ce rendez-vous a été générée avec succès.');
    }

    public function genererFacturesJour(\Illuminate\Http\Request $request)
    {
        $date = $request->input('date');
        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;

        $reservations = Reservation::where('datereservation', $date)
            ->where('statut', 'VALIDE')
            ->whereHas('employe', function($q) use ($idPro) {
                $q->where('idpro', $idPro);
            })
            ->with(['reserver.prestation', 'reserver.client'])
            ->get();

        if ($reservations->isEmpty()) {
            return redirect()
                ->route('planning.rdv', ['date' => $date])
                ->with('info', "Aucune réservation VALIDE à facturer pour le $date.");
        }

        $compteurFactures = 0;
        $facturesGenerees = [];
        
        foreach ($reservations as $reservation) {
            try {
                $facture = $this->createFactureFromReservation($reservation, 100, 'TERMINE');
                
                if (!in_array($facture->numfacture, $facturesGenerees)) {
                    $facturesGenerees[] = $facture->numfacture;
                    $compteurFactures++;
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Erreur génération facture', [
                    'date' => $date,
                    'idreservation' => $reservation->idreservation ?? null,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('planning.rdv', ['date' => $date])
            ->with([
                'success' => "$compteurFactures facture(s) générée(s) (ou mise(s) à jour) pour le $date.",
            ]);
    }
    
    public function updateRdvStatut(Request $request)
    {
        $validStatuts = ['VALIDE', 'ANNULE', 'ABSENT'];

        $data = $request->validate([
            'idreservation' => 'required|integer|exists:reservation,idreservation',
            'statut'        => 'required|string|in:' . implode(',', $validStatuts), 
        ]);

        $idReservation = $data['idreservation'];
        $nouveauStatut = $data['statut'];

        try {
            $reservation = Reservation::findOrFail($idReservation);

            if ($reservation->statut === $nouveauStatut) {
                return redirect()->back()->with('info', "Le statut est déjà '{$nouveauStatut}'. Aucune modification effectuée.");
            }
            
            $reservation->statut = $nouveauStatut;
            $reservation->save();

            return redirect()->back()->with('success', "Le statut du rendez-vous N°{$idReservation} a été mis à jour à '{$nouveauStatut}'.");

        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), "Action refusée : Ce rendez-vous est déjà facturé.")) {
                return redirect()->back()->with('error', $e->getMessage());
            }

            return redirect()->back()->with('error', 'Erreur technique lors de la mise à jour : ' . $e->getMessage());
        }
    }
}