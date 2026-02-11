<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\PlanningEtablissement;
use App\Models\JourSemaine;
use App\Models\Professionnel;
use App\Models\Employe;
use App\Models\CreneauHeure;

class PlanningEtablissementController extends Controller
{
    private function getConnectedPro()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        if ($user instanceof Professionnel) {
            return $user;
        }

        $email = $user->emailpro ?? $user->email;

        if (!$email) {
            return null;
        }

        $pro = Professionnel::where('emailpro', $email)->first();
        if ($pro) {
            return $pro;
        }

        $employe = Employe::where('email', $email)->first();
        if ($employe) {
            return Professionnel::find($employe->idpro);
        }

        return null;
    }

    public function index()
    {
        $pro = $this->getConnectedPro();
        if (!$pro) abort(403, 'Accès refusé : Profil professionnel introuvable.');

        $jours = JourSemaine::orderBy('idjoursemaine')->get();
        
        $planningsDb = PlanningEtablissement::where('idpro', $pro->idpro)
                        ->where('idtypejour', 1)
                        ->orderBy('heuredebut')
                        ->get();

        $planningData = [];
        foreach ($jours as $jour) {
            $entries = $planningsDb->where('idjoursemaine', $jour->idjoursemaine);
            
            if ($entries->count() > 0) {
                $horaires = [];
                foreach($entries as $entry) {
                    $debut = date('H:i', strtotime($entry->heuredebut));
                    $fin = date('H:i', strtotime($entry->heurefin));
                    $horaires[] = "$debut - $fin";
                }
                $txtHoraires = implode(' / ', $horaires);
                $status = 'Ouvert';
                $color = 'bg-green-100 text-green-800';
            } else {
                $txtHoraires = '-';
                $status = 'Fermé';
                $color = 'bg-red-100 text-red-800';
            }

            $planningData[] = [
                'nom' => $jour->joursemaine,
                'status' => $status,
                'color' => $color,
                'horaires' => $txtHoraires,
            ];
        }

        return view('pro.planning.index', compact('planningData', 'pro'));
    }

    public function edit()
    {
        $pro = $this->getConnectedPro();
        if (!$pro) abort(403, 'Accès refusé.');

        $jours = JourSemaine::orderBy('idjoursemaine')->get();
        $creneaux = CreneauHeure::orderBy('heuredebut')->get();

        $planningsDb = PlanningEtablissement::where('idpro', $pro->idpro)
                        ->where('idtypejour', 1)
                        ->get();
                        
        $planningActuel = [];
        
        foreach ($planningsDb as $plage) {
            foreach ($creneaux as $c) {
                if ($c->heuredebut >= $plage->heuredebut && $c->heurefin <= $plage->heurefin) {
                    $planningActuel[$plage->idjoursemaine][$c->idcreneau] = true;
                }
            }
        }

        return view('pro.planning.edit', compact('pro', 'jours', 'creneaux', 'planningActuel'));
    }

    public function update(Request $request)
    {
        $pro = $this->getConnectedPro();
        if (!$pro) abort(403, 'Session expirée ou invalide.');

        $idPro = $pro->idpro;

        DB::beginTransaction();
        try {
            PlanningEtablissement::where('idpro', $idPro)->delete();

            if ($request->has('slots')) {
                foreach ($request->slots as $jourId => $creneauxIds) {
                    
                    $creneauxDuJour = CreneauHeure::whereIn('idcreneau', array_keys($creneauxIds))
                                        ->orderBy('heuredebut')
                                        ->get();
                                        
                    if ($creneauxDuJour->isEmpty()) continue;

                    $startCurrent = null;
                    $endCurrent = null;

                    foreach ($creneauxDuJour as $c) {
                        if ($startCurrent === null) {
                            $startCurrent = $c->heuredebut;
                            $endCurrent = $c->heurefin;
                        } else {
                            if ($c->heuredebut == $endCurrent) {
                                $endCurrent = $c->heurefin;
                            } else {
                                $this->createPlage($idPro, $jourId, $startCurrent, $endCurrent);
                                $startCurrent = $c->heuredebut;
                                $endCurrent = $c->heurefin;
                            }
                        }
                    }
                    if ($startCurrent !== null) {
                        $this->createPlage($idPro, $jourId, $startCurrent, $endCurrent);
                    }
                }
            }

            DB::commit();
            return redirect()->route('planning.index')->with('success', 'Planning enregistré avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    private function createPlage($idPro, $idJour, $debut, $fin) {
        PlanningEtablissement::create([
            'idpro' => $idPro,
            'idjoursemaine' => $idJour,
            'idtypejour' => 1,
            'heuredebut' => $debut,
            'heurefin' => $fin
        ]);
    }
}