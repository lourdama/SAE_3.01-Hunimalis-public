<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Professionnel;
use App\Models\JourSemaine;
use App\Models\Animal;
use App\Models\Prestation;
use App\Models\Employe;
use App\Models\Reservation;
use App\Models\Reserver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EtablissementController extends Controller
{
    public function show(Request $request)
    {
        $id = $request->input('id');

        if (!$id) {
            return redirect()->route('client.search');
        }

        $pro = Professionnel::with([
            'prestations.sousCategorie', 
            'prestations.especes',
            'planningEtablissement'
        ])->findOrFail($id);

        $jours = JourSemaine::orderBy('idjoursemaine')->get();
        $todayId = Carbon::now()->dayOfWeekIso;
        $horairesSemaine = [];

        foreach ($jours as $jour) {
            $creneauxDuJour = $pro->planningEtablissement
                                ->filter(function ($creneau) use ($jour) {
                                    return $creneau->idjoursemaine == $jour->idjoursemaine 
                                        && $creneau->idtypejour == 1;
                                })
                                ->sortBy('heuredebut');

            if ($creneauxDuJour->isEmpty()) {
                $texteHoraire = 'Fermé';
                $isClosed = true;
            } else {
                $plages = [];
                foreach ($creneauxDuJour as $creneau) {
                    $debut = Carbon::parse($creneau->heuredebut)->format('H:i');
                    $fin = Carbon::parse($creneau->heurefin)->format('H:i');
                    $plages[] = "{$debut} - {$fin}";
                }
                $texteHoraire = implode(' / ', $plages);
                $isClosed = false;
            }

            $horairesSemaine[] = [
                'jour'     => $jour->joursemaine,
                'horaires' => $texteHoraire,
                'isClosed' => $isClosed,
                'isToday'  => ($jour->idjoursemaine == $todayId)
            ];
        }

        $animaux = collect();
        if (Auth::guard('client')->check()) {
            $client = Auth::guard('client')->user();
            $animaux = Animal::with('espece')->where('idclient', $client->idclient)->get();
        }

        return view('clients.details', compact('pro', 'horairesSemaine', 'animaux'));
    }

    public function checkDisponibility(Request $request)
    {
        try {
            $request->validate([
                'idpro' => 'required|integer',
                'idprestation' => 'required|integer',
                'date' => 'required|date', 
            ]);

            $idPro = $request->idpro;
            $idPrestation = $request->idprestation;
            $date = $request->date; 

            if (Carbon::parse($date)->lt(Carbon::today())) {
                return response()->json(['creneaux' => [], 'error' => 'La date est passée.']);
            }

            $prestation = Prestation::find($idPrestation);
            if (!$prestation) {
                return response()->json(['creneaux' => [], 'error' => 'Prestation introuvable.']);
            }
            $dureeMinutes = $prestation->dureeenminute ?? 30; 
            
            $dayOfWeek = Carbon::parse($date)->dayOfWeekIso;

            $employes = Employe::where('idpro', $idPro)
                ->whereHas('planningEmployes', function($q) use ($dayOfWeek) {
                    $q->where('idjoursemaine', $dayOfWeek)
                      ->where('idtypejour', 1);
                })
                ->with(['planningEmployes' => function($q) use ($dayOfWeek) {
                    $q->where('idjoursemaine', $dayOfWeek)
                      ->where('idtypejour', 1)
                      ->with('planningHeures.creneau');
                }])
                ->get();

            if ($employes->isEmpty()) {
                return response()->json(['creneaux' => []]);
            }

            $slotsDisponibles = [];

            foreach ($employes as $employe) {
                
                $planningDuJour = $employe->planningEmployes->first();
                if (!$planningDuJour) continue;

                $rawSlots = [];
                foreach ($planningDuJour->planningHeures as $ph) {
                    if(!$ph->creneau) continue;
                    $rawSlots[] = [
                        'start' => Carbon::parse($date . ' ' . $ph->creneau->heuredebut),
                        'end' => Carbon::parse($date . ' ' . $ph->creneau->heurefin)
                    ];
                }

                if (empty($rawSlots)) continue;

                usort($rawSlots, function($a, $b) {
                    return $a['start']->timestamp <=> $b['start']->timestamp;
                });

                $mergedSlots = [];
                $currentSlot = $rawSlots[0];

                for ($i = 1; $i < count($rawSlots); $i++) {
                    $nextSlot = $rawSlots[$i];

                    if ($nextSlot['start']->lessThanOrEqualTo($currentSlot['end'])) {
                        if ($nextSlot['end']->greaterThan($currentSlot['end'])) {
                            $currentSlot['end'] = $nextSlot['end'];
                        }
                    } else {
                        $mergedSlots[] = $currentSlot;
                        $currentSlot = $nextSlot;
                    }
                }
                $mergedSlots[] = $currentSlot; 

                $reservations = Reservation::where('idemploye', $employe->idemploye)
                    ->where('datereservation', $date)
                    ->where('statut', '!=', 'ANNULE')
                    ->with('reserver.prestation')
                    ->get();

                $busySlots = [];
                foreach ($reservations as $resa) {
                    $startResa = Carbon::parse($date . ' ' . $resa->heurereservation);
                    $dureeResa = 0;
                    foreach ($resa->reserver as $r) {
                        if ($r->prestation) {
                            $dureeResa += $r->prestation->dureeenminute;
                        }
                    }
                    if ($dureeResa == 0) $dureeResa = 30;
                    $endResa = (clone $startResa)->addMinutes($dureeResa);
                    
                    $busySlots[] = [
                        'start' => $startResa,
                        'end' => $endResa
                    ];
                }

                foreach ($mergedSlots as $ws) {
                    $cursor = clone $ws['start'];
                    $limit = clone $ws['end'];

                    while ((clone $cursor)->addMinutes($dureeMinutes)->lte($limit)) {
                        
                        $potentialStart = clone $cursor;
                        $potentialEnd = (clone $cursor)->addMinutes($dureeMinutes);

                        $isCollision = false;
                        foreach ($busySlots as $busy) {
                            if ($potentialStart->lt($busy['end']) && $potentialEnd->gt($busy['start'])) {
                                $isCollision = true;
                                break;
                            }
                        }

                        if (!$isCollision) {
                            if (Carbon::parse($date)->isToday() && $potentialStart->lt(Carbon::now())) {
                            } else {
                                $heureStr = $potentialStart->format('H:i');
                                if (!in_array($heureStr, $slotsDisponibles)) {
                                    $slotsDisponibles[] = $heureStr;
                                }
                            }
                        }
                        $cursor->addMinutes(30);
                    }
                }
            }

            sort($slotsDisponibles);

            return response()->json(['creneaux' => $slotsDisponibles]);

        } catch (\Exception $e) {
            return response()->json(['creneaux' => [], 'error' => 'Erreur technique : ' . $e->getMessage()], 500);
        }
    }

    public function storeReservation(Request $request)
    {
        $request->validate([
            'idpro' => 'required|integer',
            'idanimal' => 'required|integer',
            'idprestation' => 'required|integer',
            'date' => 'required|date',
            'heure' => 'required',
        ]);

        if (!Auth::guard('client')->check()) {
            return redirect()->route('client.login')->with('error', 'Vous devez être connecté.');
        }

        $clientId = Auth::guard('client')->id();
        
        $animal = Animal::where('idanimal', $request->idanimal)
                        ->where('idclient', $clientId)
                        ->firstOrFail();

        $date = $request->date;
        $heure = $request->heure;
        $dureePrestation = Prestation::findOrFail($request->idprestation)->dureeenminute ?? 30;

        DB::beginTransaction();

        try {
            $dayOfWeek = Carbon::parse($date)->dayOfWeekIso;
            
            $employes = Employe::where('idpro', $request->idpro)
                ->whereHas('planningEmployes', function($q) use ($dayOfWeek) {
                    $q->where('idjoursemaine', $dayOfWeek)->where('idtypejour', 1);
                })
                ->get();

            $selectedEmployeId = null;

            foreach ($employes as $employe) {
                $startReq = Carbon::parse("$date $heure");
                $endReq = (clone $startReq)->addMinutes($dureePrestation);

                $conflit = Reservation::where('idemploye', $employe->idemploye)
                    ->where('datereservation', $date)
                    ->where('statut', '!=', 'ANNULE')
                    ->get()
                    ->contains(function ($resa) use ($startReq, $endReq) {
                        $startResa = Carbon::parse($resa->datereservation . ' ' . $resa->heurereservation);
                        
                        $duree = 0;
                        foreach($resa->reserver as $r) {
                            $duree += ($r->prestation->dureeenminute ?? 30);
                        }
                        if($duree == 0) $duree = 30;
                        $endResa = (clone $startResa)->addMinutes($duree);

                        return $startReq->lt($endResa) && $endReq->gt($startResa);
                    });

                if (!$conflit) {
                    $selectedEmployeId = $employe->idemploye;
                    break;
                }
            }

            if (!$selectedEmployeId) {
                throw new \Exception("Désolé, ce créneau n'est plus disponible.");
            }

            $reservation = new Reservation();
            $reservation->idemploye = $selectedEmployeId;
            $reservation->datereservation = $date;
            $reservation->heurereservation = $heure;
            $reservation->statut = 'VALIDE';
            $reservation->save();

            $reserver = new Reserver();
            $reserver->idclient = $clientId;
            $reserver->idreservation = $reservation->idreservation;
            $reserver->idprestation = $request->idprestation;
            $reserver->idanimal = $animal->idanimal;
            $reserver->quantitereserver = 1;
            $reserver->save();

            DB::commit();

            return redirect()->back()->with('success', 'Rendez-vous confirmé pour le ' . Carbon::parse($date)->format('d/m/Y') . ' à ' . $heure . '.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}