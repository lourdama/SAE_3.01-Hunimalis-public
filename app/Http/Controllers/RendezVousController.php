<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Professionnel;
use App\Models\Prestation; 
use App\Models\Reservation;
use App\Models\Reserver;
use App\Models\PlanningEmploye;
use App\Models\Employe;
use App\Models\Animal;

class RendezVousController extends Controller
{
    public function create(Request $request, $idpro)
    {
        $pro = Professionnel::with('prestations')->findOrFail($idpro);
        $userId = Auth::guard('client')->id();
        
        $animaux = collect();
        if ($userId) {
            $animaux = Animal::where('idclient', $userId)->get();
        }

        $dateChoisie = $request->input('date_rdv');
        $idPrestation = $request->input('idprestation');

        $creneauxParEmploye = [];
        $messageInfo = null;

        if ($dateChoisie && $idPrestation) {
            
            $date = Carbon::parse($dateChoisie);
            $prestation = Prestation::findOrFail($idPrestation);
            $dureePrestation = $prestation->dureeenminute ?? 30;
            
            $jourSemaineId = $date->isoFormat('E');

            $employes = Employe::where('idpro', $idpro)->get();

            if ($employes->isEmpty()) {
                $messageInfo = "Aucun employé trouvé pour cet établissement.";
            }

            foreach ($employes as $employe) {
                $slotsDispo = [];

                $planning = PlanningEmploye::with(['planningHeures.creneau'])
                    ->where('idemploye', $employe->idemploye)
                    ->where('idjoursemaine', $jourSemaineId)
                    ->first();

                if (!$planning) continue;
                $ranges = [];
                foreach ($planning->planningHeures as $ph) {
                    if ($ph->creneau) {
                        $s = Carbon::parse($dateChoisie . ' ' . $ph->creneau->heuredebut);
                        $e = Carbon::parse($dateChoisie . ' ' . $ph->creneau->heurefin);
                        $ranges[] = ['start' => $s, 'end' => $e];
                    }
                }

                if (empty($ranges)) continue;

                usort($ranges, function($a, $b) { return $a['start'] <=> $b['start']; });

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

                $conflits = Reservation::where('idemploye', $employe->idemploye)
                    ->where('datereservation', $date->format('Y-m-d'))
                    ->whereIn('statut', ['Validé', 'Confirmé', 'En attente'])
                    ->with('reserver.prestation')
                    ->get();

                $debutJournee = $mergedRanges[0]['start']->copy();
                $finJournee = end($mergedRanges)['end']->copy();
                
                $current = $debutJournee->copy();

                while ($current->copy()->addMinutes($dureePrestation)->lte($finJournee)) {
                    
                    $newStart = $current->copy();
                    $newEnd = $current->copy()->addMinutes($dureePrestation);
                    
                    if ($date->isToday() && $newStart->lt(Carbon::now())) {
                        $current->addMinutes(30);
                        continue;
                    }

                    $fits = false;

                    foreach ($mergedRanges as $range) {
                        if ($newStart->greaterThanOrEqualTo($range['start']) && $newEnd->lessThanOrEqualTo($range['end'])) {
                            $fits = true;
                            break;
                        }
                    }

                    if ($fits) {
                        foreach ($conflits as $c) {
                            $cStart = Carbon::parse($dateChoisie . ' ' . $c->heurereservation);
                            $cDuree = 0;
                            if ($c->reserver) {
                                foreach($c->reserver as $r) {
                                    $cDuree += ($r->prestation->dureeenminute ?? 30) * ($r->quantitereserver ?? 1);
                                }
                            }
                            if($cDuree == 0) $cDuree = 30;
                            
                            $cEnd = (clone $cStart)->addMinutes($cDuree);

                            if ($newStart->lessThan($cEnd) && $newEnd->greaterThan($cStart)) {
                                $fits = false;
                                break;
                            }
                        }
                    }

                    if ($fits) {
                        $slotsDispo[] = $current->format('H:i');
                    }

                    $current->addMinutes(30);
                }

                if (count($slotsDispo) > 0) {
                    $creneauxParEmploye[] = [
                        'employe' => $employe,
                        'slots' => $slotsDispo
                    ];
                }
            }

            if (empty($creneauxParEmploye)) {
                $messageInfo = "Aucun créneau disponible pour cette durée le " . $date->format('d/m/Y') . ".";
            }
        }

        return view('reservation.create', compact('pro', 'animaux', 'creneauxParEmploye', 'messageInfo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpro'         => 'required',
            'idprestation'  => 'required|exists:prestation,idprestation',
            'date_rdv'      => 'required|date',
            'heure_rdv'     => 'required',
            'idanimal'      => 'required|exists:animal,idanimal', 
            'idemploye'     => 'required|exists:employe,idemploye',
            'remarques'     => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $prestation = Prestation::findOrFail($request->idprestation);
            $duree = $prestation->dureeenminute ?? 30;

            $newStart = Carbon::parse($request->date_rdv . ' ' . $request->heure_rdv);
            $newEnd = (clone $newStart)->addMinutes($duree);

            $jourSemaineId = $newStart->isoFormat('E');

            $planning = PlanningEmploye::with(['planningHeures.creneau'])
                ->where('idemploye', $request->idemploye)
                ->where('idjoursemaine', $jourSemaineId)
                ->first();

            if (!$planning) {
                throw new \Exception("L'employé ne travaille pas ce jour-là.");
            }

            $ranges = [];
            foreach ($planning->planningHeures as $ph) {
                if ($ph->creneau) {
                    $s = Carbon::parse($request->date_rdv . ' ' . $ph->creneau->heuredebut);
                    $e = Carbon::parse($request->date_rdv . ' ' . $ph->creneau->heurefin);
                    $ranges[] = ['start' => $s, 'end' => $e];
                }
            }

            usort($ranges, function($a, $b) { return $a['start'] <=> $b['start']; });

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
                throw new \Exception("Le soin ($duree min) dépasse les horaires ou tombe pendant une pause.");
            }

            $conflits = Reservation::where('idemploye', $request->idemploye)
                ->where('datereservation', $request->date_rdv)
                ->whereIn('statut', ['Validé', 'Confirmé', 'En attente'])
                ->with('reserver.prestation')
                ->get();

            foreach ($conflits as $c) {
                $cStart = Carbon::parse($request->date_rdv . ' ' . $c->heurereservation);
                
                $cDuree = 0;
                if ($c->reserver) {
                    foreach($c->reserver as $r) {
                        $cDuree += ($r->prestation->dureeenminute ?? 30) * ($r->quantitereserver ?? 1);
                    }
                }
                if($cDuree == 0) $cDuree = 30;
                
                $cEnd = (clone $cStart)->addMinutes($cDuree);

                if ($newStart->lessThan($cEnd) && $newEnd->greaterThan($cStart)) {
                    throw new \Exception("Impossible de réserver : Ce créneau est déjà pris par un autre rendez-vous.");
                }
            }

            $reservation = Reservation::create([
                'idemploye' => $request->idemploye,
                'datereservation' => $request->date_rdv,
                'heurereservation' => $request->heure_rdv,
                'statut' => 'En attente'
            ]);

            Reserver::create([
                'idclient' => Auth::guard('client')->id(),
                'idreservation' => $reservation->idreservation,
                'idprestation' => $request->idprestation,
                'idanimal' => $request->idanimal,
                'quantitereserver' => 1,
                'numfacture' => null
            ]);

            DB::commit();
            return redirect()->route('client.rendezvous.index')->with('success', 'Rendez-vous confirmé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function index()
    {
        $idClient = Auth::guard('client')->id();
        $reservations = Reserver::where('idclient', $idClient)
                            ->with(['reservation', 'prestation', 'animal'])
                            ->get()
                            ->sortByDesc(function($res) {
                                return $res->reservation->datereservation ?? '';
                            });

        return view('clients.rendezvous.index', compact('reservations'));
    }
}