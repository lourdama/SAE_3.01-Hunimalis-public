<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Employe;
use App\Models\JourSemaine;
use App\Models\CreneauHeure;
use App\Models\PlanningEmploye;
use App\Models\PlanningHeure;

class PlanningEmployeController extends Controller
{

    public function edit($id)
    {
        $employe = Employe::with('personne')->findOrFail($id);
        $jours = JourSemaine::orderBy('idjoursemaine')->get();
        $creneaux = CreneauHeure::orderBy('heuredebut')->get();

        $planningActuel = [];
        
        $planningsDb = PlanningEmploye::where('idemploye', $id)->with('planningHeures')->get();

        foreach ($planningsDb as $p) {
            foreach ($p->planningHeures as $ph) {
                $planningActuel[$p->idjoursemaine][$ph->idcreneau] = true;
            }
        }

        return view('employes.planning', compact('employe', 'jours', 'creneaux', 'planningActuel'));
    }


    public function update(Request $request, $id)
    {
        $employe = Employe::findOrFail($id);

        DB::beginTransaction();
        try {
            $oldPlannings = PlanningEmploye::where('idemploye', $id)->get();
            foreach($oldPlannings as $op) {
                PlanningHeure::where('idplanning', $op->idplanning)->delete();
                $op->delete();
            }

            if ($request->has('slots')) {
                foreach ($request->slots as $jourId => $creneaux) {
                    
                    $planningJour = PlanningEmploye::create([
                        'idjoursemaine' => $jourId,
                        'idtypejour' => 1, 
                        'idemploye' => $id
                    ]);

                    foreach ($creneaux as $creneauId => $val) {
                        PlanningHeure::create([
                            'idplanning' => $planningJour->idplanning,
                            'idcreneau' => $creneauId
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('employes.index')->with('success', 'Planning de ' . $employe->personne->prenompersonne . ' mis à jour avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => "Erreur lors de la sauvegarde : " . $e->getMessage()]);
        }
    }
}