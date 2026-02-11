<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Employe;
use App\Models\PlanningEmploye;
use App\Models\Reservation;
use App\Models\Reserver;
use App\Models\Client;
use App\Models\Prestation;
use App\Models\Animal;
use App\Models\Facture;
use App\Models\ModeReglement;
use Carbon\Carbon;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $idPro = null;
        $isSecretaire = false;

        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            $idPro = $user->idpro;
        } elseif (Auth::guard('employe')->check()) {
            $user = Auth::guard('employe')->user();
            $idPro = $user->idpro;
            $isSecretaire = true;
        } else {
            return redirect()->route('login');
        }

        $employes = Employe::with(['personne', 'poste'])->where('idpro', $idPro)->get();

        if ($employes->isEmpty()) {
            return view('pro.agenda.index', [
                'employes' => [],
                'selectedEmploye' => null,
                'dateStr' => $request->input('date', Carbon::now()->format('Y-m-d')),
                'creneauxDuJour' => [],
                'clients' => [],
                'prestations' => [],
                'isSecretaire' => $isSecretaire
            ])->withErrors(['error' => "Aucun employé trouvé. Veuillez d'abord créer un employé."]);
        }

        $reqId = $request->input('employe_id');
        $defId = null; 
        
        if (Auth::guard('web')->check()) {
            $defId = Auth::guard('web')->user()->idemploye ?? null;
        }

        $selectedEmploye = null;

        if ($reqId) {
            $selectedEmploye = $employes->firstWhere('idemploye', $reqId);
        }

        if (!$selectedEmploye && $defId) {
            $selectedEmploye = $employes->firstWhere('idemploye', $defId);
        }

        if (!$selectedEmploye) {
            $selectedEmploye = $employes->first();
        }

        $selectedEmployeId = $selectedEmploye->idemploye;
        
        $dateStr = $request->input('date', Carbon::now()->format('Y-m-d'));
        $date = Carbon::parse($dateStr);
        $jourSemaineId = $date->isoFormat('E'); 
        $now = Carbon::now(); 

        $creneauxDuJour = [];

        if ($date->lt(Carbon::today())) {
        } else {
            $planning = PlanningEmploye::with(['planningHeures.creneau'])
                ->where('idemploye', $selectedEmployeId)
                ->where('idjoursemaine', $jourSemaineId)
                ->first();

            if ($planning) {
                foreach ($planning->planningHeures as $ph) {
                    if ($ph->creneau) {
                        $heureDebut = $ph->creneau->heuredebut;
                        $creneauTimestamp = Carbon::parse("$dateStr $heureDebut");
                        
                        if ($date->isToday() && $creneauTimestamp->lt($now)) {
                            continue; 
                        }

                        $creneauxDuJour[] = [
                            'heure_debut' => $heureDebut, 
                            'heure_fin'   => $ph->creneau->heurefin,
                            'etat'        => 'libre',
                            'reservation' => null,
                            'info_client' => null,
                            'info_prest'  => null,
                            'info_animal' => null,
                            'prestation_ids' => [],
                            'paiement'    => 'Non facturé'
                        ];
                    }
                }
            }
        }

        usort($creneauxDuJour, function($a, $b) {
            return strcmp($a['heure_debut'], $b['heure_debut']);
        });

        $reservations = Reservation::with(['reserver.client.personne', 'reserver.prestation', 'reserver.animal'])
            ->where('idemploye', $selectedEmployeId)
            ->where('datereservation', $dateStr)
            ->get();

        $plagesOccupees = [];
        foreach ($reservations as $resa) {
            $debut = Carbon::parse("$dateStr " . $resa->heurereservation);
            
            $dureeMinutes = 0;
            $infoClient = "Client Inconnu";
            $infoPrestArray = [];
            $infoAnimal = ""; 
            $prestationIds = [];
            
            $statutPaiement = 'Non facturé';
            $factureIds = $resa->reserver->pluck('numfacture')->filter()->unique();
            if ($factureIds->isNotEmpty()) {
                $factures = Facture::whereIn('numfacture', $factureIds)->get();
                foreach($factures as $f) {
                    if ($f->statutpaiement === 'Payé' || $f->statutpaiement === 'Réglée') {
                        $statutPaiement = 'Payé';
                        break;
                    } else {
                        $statutPaiement = 'Facturé';
                    }
                }
            }

            $reserverItem = $resa->reserver->first();
            $idClient = $reserverItem->idclient ?? null;
            $idPrestation = $reserverItem->idprestation ?? null;
            $idAnimal = $reserverItem->idanimal ?? null;

            if ($resa->reserver && $resa->reserver->isNotEmpty()) {
                foreach ($resa->reserver as $ligne) {
                    if ($ligne->prestation) {
                        $dureeMinutes += $ligne->prestation->dureeenminute * ($ligne->quantitereserver ?? 1);
                        $infoPrestArray[] = $ligne->prestation->nomprestation;
                        $prestationIds[] = $ligne->prestation->idprestation;
                    }
                    if ($ligne->client && $ligne->client->personne) {
                        $infoClient = $ligne->client->personne->nompersonne . " " . $ligne->client->personne->prenompersonne;
                    }
                    if ($ligne->animal) {
                        $infoAnimal = $ligne->animal->nomanimal;
                    }
                }
            }
            if ($dureeMinutes == 0) $dureeMinutes = 30;
            
            $infoPrest = implode(', ', $infoPrestArray);
            if(count($infoPrestArray) > 1) {
                $infoPrest = count($infoPrestArray) . " soins (" . $dureeMinutes . "min)";
            }

            $fin = (clone $debut)->addMinutes($dureeMinutes);

            $statutRdv = $resa->statut ?? 'VALIDE';

            $plagesOccupees[] = [
                'start'         => $debut,
                'end'           => $fin,
                'client'        => $infoClient,
                'prest'         => $infoPrest,
                'animal'        => $infoAnimal, 
                'obj'           => $resa,
                'statut'        => $statutRdv,
                'prestation_ids' => $prestationIds,
                'idreservation' => $resa->idreservation,
                'idclient'      => $idClient,
                'idanimal'      => $idAnimal,
                'paiement'      => $statutPaiement, 
            ];
        }

        foreach ($creneauxDuJour as &$slot) {
            $slotDebut = Carbon::parse("$dateStr " . $slot['heure_debut']);
            
            foreach ($plagesOccupees as $plage) {
                if ($slotDebut->greaterThanOrEqualTo($plage['start']) && $slotDebut->lessThan($plage['end'])) {
                    
                    if ($plage['statut'] == 'ABSENT') {
                        $slot['etat'] = 'absent';
                    } elseif ($plage['statut'] == 'ANNULE') {
                        $slot['etat'] = 'annule';
                    } else {
                        $slot['etat'] = 'occupe'; 
                    }

                    $slot['info_client'] = $plage['client'];
                    $slot['info_prest'] = $plage['prest'];
                    $slot['info_animal'] = $plage['animal']; 
                    $slot['idreservation'] = $plage['obj']->idreservation;
                    
                    $slot['idreservation'] = $plage['idreservation'];
                    $slot['idclient'] = $plage['idclient'];
                    $slot['idanimal'] = $plage['idanimal'];
                    $slot['prestation_ids'] = $plage['prestation_ids'];
                    $slot['statut'] = $plage['statut'];
                    $slot['paiement'] = $plage['paiement'];
                    
                    if ($slotDebut->equalTo($plage['start'])) {
                        $slot['is_start'] = true;
                    } else {
                        $slot['is_start'] = false;
                    }
                    break;
                }
            }
        }
        unset($slot);

        $clients = Client::whereHas('personne')->with('personne')->orderBy('idclient', 'desc')->get();
        $prestations = Prestation::all(); 

        return view('pro.agenda.index', compact(
            'employes', 'selectedEmploye', 'dateStr', 'creneauxDuJour', 'clients', 'prestations', 'isSecretaire'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employe_id'       => 'required|exists:employe,idemploye',
            'date_resa'        => 'required|date',
            'heure_resa'       => 'required',
            'client_id'        => 'required|exists:client,idclient',
            'prestation_ids'   => 'required|array|min:1',
            'prestation_ids.*' => 'exists:prestation,idprestation',
            'animal_id'        => 'nullable|exists:animal,idanimal', 
        ]);

        DB::beginTransaction();
        try {
            $totalDuree = 0;
            $prestations = Prestation::whereIn('idprestation', $request->prestation_ids)->get();
            
            foreach($prestations as $p) {
                $totalDuree += $p->dureeenminute ?? 30;
            }

            $newStart = Carbon::parse($request->date_resa . ' ' . $request->heure_resa);
            $newEnd = (clone $newStart)->addMinutes($totalDuree);

            $jourSemaineId = $newStart->isoFormat('E');
            $planning = PlanningEmploye::with(['planningHeures.creneau'])
                ->where('idemploye', $request->employe_id)
                ->where('idjoursemaine', $jourSemaineId)
                ->first();

            if (!$planning) {
                throw new \Exception("L'employé ne travaille pas ce jour-là.");
            }

            $ranges = [];
            foreach ($planning->planningHeures as $ph) {
                if ($ph->creneau) {
                    $s = Carbon::parse($request->date_resa . ' ' . $ph->creneau->heuredebut);
                    $e = Carbon::parse($request->date_resa . ' ' . $ph->creneau->heurefin);
                    $ranges[] = ['start' => $s, 'end' => $e];
                }
            }

            usort($ranges, function($a, $b) {
                return $a['start'] <=> $b['start'];
            });

            $mergedRanges = [];
            if (count($ranges) > 0) {
                $current = $ranges[0];
                for ($i = 1; $i < count($ranges); $i++) {
                    if ($ranges[$i]['start']->lessThanOrEqualTo($current['end'])) {
                        if ($ranges[$i]['end']->greaterThan($current['end'])) {
                            $current['end'] = $ranges[$i]['end'];
                        }
                    } else {
                        $mergedRanges[] = $current;
                        $current = $ranges[$i];
                    }
                }
                $mergedRanges[] = $current;
            }

            $fits = false;
            foreach ($mergedRanges as $range) {
                if ($newStart->greaterThanOrEqualTo($range['start']) && $newEnd->lessThanOrEqualTo($range['end'])) {
                    $fits = true;
                    break;
                }
            }

            if (!$fits) {
                throw new \Exception("La durée totale ($totalDuree min) dépasse les horaires d'ouverture ou tombe pendant une pause.");
            }

            $conflits = Reservation::where('idemploye', $request->employe_id)
                ->where('datereservation', $request->date_resa)
                ->where('statut', '!=', 'ANNULE') 
                ->with('reserver.prestation')
                ->get();

            foreach ($conflits as $c) {
                $cStart = Carbon::parse($request->date_resa . ' ' . $c->heurereservation);
                
                $cDuree = 0;
                if ($c->reserver) {
                    foreach($c->reserver as $r) {
                        $cDuree += ($r->prestation->dureeenminute ?? 30) * ($r->quantitereserver ?? 1);
                    }
                }
                if($cDuree == 0) $cDuree = 30;
                
                $cEnd = (clone $cStart)->addMinutes($cDuree);

                if ($newStart->lessThan($cEnd) && $newEnd->greaterThan($cStart)) {
                    throw new \Exception("Impossible de réserver : Ce créneau chevauche un rendez-vous existant.");
                }
            }

            $reservation = new Reservation();
            $reservation->idemploye = $request->employe_id;
            $reservation->datereservation = $request->date_resa;
            $reservation->heurereservation = $request->heure_resa;
            $reservation->statut = 'VALIDE';
            $reservation->save();

            foreach($request->prestation_ids as $prestId) {
                $reserver = new Reserver();
                $reserver->idclient = $request->client_id;
                $reserver->idreservation = $reservation->idreservation;
                $reserver->idprestation = $prestId;
                $reserver->idanimal = $request->animal_id; 
                $reserver->quantitereserver = 1;
                $reserver->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Rendez-vous ajouté avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function getAnimaux($clientId)
    {
        $animaux = Animal::where('idclient', $clientId)
                             ->select('idanimal', 'nomanimal')
                             ->get();
        return response()->json($animaux);
    }
    
    public function updateReservation(Request $request, $isCreation = false)
    {
        $regles = [
            'employe_id'       => 'required|exists:employe,idemploye',
            'date_resa'        => 'required|date',
            'heure_resa'       => 'required',
            'client_id'        => 'required|exists:client,idclient',
            'prestation_ids'   => 'required|array|min:1',
            'animal_id'        => 'nullable|exists:animal,idanimal',
        ];
        
        if (!$isCreation) {
            $regles['idreservation'] = 'required|exists:reservation,idreservation';
            $regles['statut'] = 'nullable|in:VALIDE,ANNULE,ABSENT';
        }

        $request->validate($regles);

        DB::beginTransaction();
        try {
            if (!$isCreation) {
                $linkedInvoices = Reserver::where('idreservation', $request->idreservation)
                                            ->whereNotNull('numfacture')
                                            ->pluck('numfacture');
                
                if ($linkedInvoices->isNotEmpty()) {
                    $isPaid = Facture::whereIn('numfacture', $linkedInvoices)
                        ->where(function($q) {
                            $q->where('statutpaiement', 'Payé')->orWhere('statutpaiement', 'Réglée');
                        })->exists();

                    if ($isPaid) {
                        throw new \Exception("Modification impossible : Ce rendez-vous est associé à une facture réglée.");
                    }
                }
                $reservation = Reservation::findOrFail($request->idreservation);
            } else {
                $reservation = new Reservation();
            }

            $prestations = Prestation::whereIn('idprestation', $request->prestation_ids)->get();
            $dureeTotale = $prestations->sum('dureeenminute') ?: 30;
            
            $start = Carbon::parse($request->date_resa . ' ' . $request->heure_resa);
            $end = (clone $start)->addMinutes($dureeTotale);

            $jourSemaineId = $start->isoFormat('E');
            $planning = PlanningEmploye::with(['planningHeures.creneau'])
                ->where('idemploye', $request->employe_id)
                ->where('idjoursemaine', $jourSemaineId)
                ->first();

            if (!$planning) throw new \Exception("L'employé ne travaille pas ce jour-là.");

            $ranges = [];
            foreach ($planning->planningHeures as $ph) {
                if ($ph->creneau) {
                    $ranges[] = [
                        'start' => Carbon::parse($request->date_resa . ' ' . $ph->creneau->heuredebut),
                        'end'   => Carbon::parse($request->date_resa . ' ' . $ph->creneau->heurefin)
                    ];
                }
            }
            usort($ranges, function($a, $b) { return $a['start'] <=> $b['start']; });
            
            $mergedRanges = [];
            if (count($ranges) > 0) {
                $curr = $ranges[0];
                for ($i = 1; $i < count($ranges); $i++) {
                    if ($ranges[$i]['start']->lessThanOrEqualTo($curr['end'])) {
                        if ($ranges[$i]['end']->greaterThan($curr['end'])) $curr['end'] = $ranges[$i]['end'];
                    } else {
                        $mergedRanges[] = $curr;
                        $curr = $ranges[$i];
                    }
                }
                $mergedRanges[] = $curr;
            }

            $fits = false;
            foreach ($mergedRanges as $range) {
                if ($start->greaterThanOrEqualTo($range['start']) && $end->lessThanOrEqualTo($range['end'])) {
                    $fits = true;
                    break;
                }
            }
            if (!$fits) throw new \Exception("La durée totale ($dureeTotale min) dépasse les horaires ou tombe pendant une pause.");

            $conflits = Reservation::where('idemploye', $request->employe_id)
                ->where('datereservation', $request->date_resa)
                ->where('statut', '!=', 'ANNULE') 
                ->with('reserver.prestation');
            
            if (!$isCreation) $conflits->where('idreservation', '!=', $request->idreservation);
            
            foreach ($conflits->get() as $c) {
                $cStart = Carbon::parse($request->date_resa . ' ' . $c->heurereservation);
                $cDuree = 0;
                foreach($c->reserver as $r) { $cDuree += ($r->prestation->dureeenminute ?? 30) * ($r->quantitereserver ?? 1); }
                if($cDuree == 0) $cDuree = 30;
                $cEnd = (clone $cStart)->addMinutes($cDuree);

                if ($start->lessThan($cEnd) && $end->greaterThan($cStart)) {
                    throw new \Exception("Conflit de planning avec un autre rendez-vous.");
                }
            }

            $reservation->idemploye = $request->employe_id;
            $reservation->datereservation = $request->date_resa;
            $reservation->heurereservation = $request->heure_resa;
            if ($request->has('statut')) $reservation->statut = $request->statut;
            if ($isCreation) $reservation->statut = 'VALIDE';
            $reservation->save();

            $oldResa = null;
            if (!$isCreation) {
                $oldResa = Reserver::where('idreservation', $reservation->idreservation)->first();
                Reserver::where('idreservation', $reservation->idreservation)->delete();
            }

            $pourcentageFacture = 0;
            $doitFacturer = false;

            if ($reservation->statut === 'ANNULE') {
                
            } 
            elseif ($reservation->statut === 'ABSENT') {
                $rdvDate = Carbon::parse($reservation->datereservation . ' ' . $reservation->heurereservation);
                $now = Carbon::now();

                if ($now->gt($rdvDate->copy()->addMinutes(15))) {
                    $pourcentageFacture = 1.0;
                    $doitFacturer = true;
                }
                elseif ($rdvDate->diffInHours($now, false) > -24) { 
                    $pourcentageFacture = 0.3;
                    $doitFacturer = true;
                }
            }

            $numFacture = null;
            if ($oldResa && $oldResa->numfacture) {
                $numFacture = $oldResa->numfacture;
            }

            if ($doitFacturer && $pourcentageFacture > 0) {
                $montantBaseTTC = 0;
                foreach($prestations as $prest) {
                    $ht = $prest->prixht ?? 0;
                    $taxe = $prest->taxeApplicable ?? 20;
                    $montantBaseTTC += $ht * (1 + $taxe/100);
                }
                
                $montantFinal = $montantBaseTTC * $pourcentageFacture;

                if ($numFacture) {
                    $facture = Facture::find($numFacture);
                    if ($facture && $facture->statutpaiement !== 'Réglée' && $facture->statutpaiement !== 'Payé') {
                        $facture->montanttotal = $montantFinal;
                        $facture->save();
                    }
                } else {
                    $mode = ModeReglement::first();
                    $facture = Facture::create([
                        'idclient' => $request->client_id,
                        'datefacture' => Carbon::now(),
                        'dateecheance' => Carbon::now()->addDays(30),
                        'montanttotal' => $montantFinal,
                        'statutpaiement' => 'Non réglée',
                        'idmodereglement' => $mode ? $mode->idmodereglement : 1,
                        'idpro' => Auth::user()->idpro ?? Employe::find($request->employe_id)->idpro
                    ]);
                    $numFacture = $facture->numfacture;
                }
            } else {
                if (!$numFacture) {
                    $numFacture = null; 
                }
            }

            foreach($request->prestation_ids as $pId) {
                Reserver::create([
                    'idclient' => $request->client_id,
                    'idreservation' => $reservation->idreservation,
                    'idprestation' => $pId,
                    'idanimal' => $request->animal_id,
                    'quantitereserver' => 1,
                    'numfacture' => $numFacture
                ]);

                if ($numFacture) {
                    DB::table('facturerprestation')->updateOrInsert(
                        ['numfacture' => $numFacture, 'idprestation' => $pId],
                        ['quantitefacturee' => 1]
                    );
                }
            }

            DB::commit();
            return redirect()->back()->with('success', $isCreation ? 'Rendez-vous créé' : 'Rendez-vous mis à jour');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()])->withInput(); 
        }
    }
}