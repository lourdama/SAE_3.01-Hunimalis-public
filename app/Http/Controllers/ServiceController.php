<?php

namespace App\Http\Controllers;

use App\Models\Service; 
use Illuminate\Http\Request;
use App\Models\CategoriePrestation; 
use App\Models\Employe; 
use App\Models\EspeceAnimal; 
use App\Models\TaillePelage; 
use App\Models\SousCategorieSoin; 



class ServiceController extends Controller
{
    public function create()
    {
        $categories = CategoriePrestation::all();
        $praticiens = Employe::with('personne')->get();
        $especes = EspeceAnimal::all();
        $taillePoils = TaillePelage::all(); 
        
        return view('services.ajouter_prestation', compact('categories', 'praticiens', 'especes', 'taillePoils'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'idsouscategoriesoin' => 'required|integer|exists:souscategoriesoin,idsouscategoriesoin', 
            'idstatut' => 'required|integer',
            'idtypeprestation' => 'required|integer',
            'nomprestation' => 'required|string|max:100', 
            'prixht' => 'required|numeric|min:0', 
            'taxeapplicable' => 'nullable|numeric|min:0|max:100', 
            'dureeenminute' => 'nullable|integer|min:1', 
            'tailleanimal' => 'nullable|string|max:50', 
            'taillepoils' => 'nullable|string|max:50', 
        ]);

        $service = Service::create($validatedData);

        return redirect()->route('services.create')->with('success', 'La prestation "' . $service->nomprestation . '" a été ajoutée avec succès !');
    }


    public function index(Request $request)
    {
        $query = Service::query()
                            ->join('souscategoriesoin', 'prestation.idsouscategoriesoin', '=', 'souscategoriesoin.idsouscategoriesoin')
                            ->selectRaw('prestation.*, 
                                         souscategoriesoin.nomsouscategorie, 
                                         prestation.prixht * (1 + prestation.taxeapplicable / 100) AS prix_ttc'); 
        
        $searchName = $request->input('nom');
        $searchCategoryId = $request->input('idsouscategoriesoin'); 
        $searchPrixHt = $request->input('prix_ht');
        $searchPrixTtc = $request->input('prix_ttc'); 
        $searchDuree = $request->input('duree');
        
        if ($searchName) {
            $query->where('nomprestation', 'ILIKE', '%' . $searchName . '%');
        }
        
        if ($searchCategoryId) {
            $query->where('prestation.idsouscategoriesoin', $searchCategoryId);
        }
        
        if ($searchPrixHt) {
            $query->where('prixht', '<=', $searchPrixHt); 
        }
        
        if ($searchPrixTtc) {
            $query->whereRaw('prestation.prixht * (1 + prestation.taxeapplicable / 100) <= ?', [$searchPrixTtc]);
        }
    
        if ($searchDuree) {
            $query->where('dureeenminute', '<=', $searchDuree);
        }

        $categories = SousCategorieSoin::all();
        $prestations = $query->get(); 
        return view('services.liste_prestations', compact('prestations', 'categories'));
    }

    public function show($idprestation)
    {
        $prestation = Service::with([
            'souscategorie', 
        ])->findOrFail($idprestation);

        return view('services.details_prestation', compact('prestation'));
    }

    public function edit($idprestation)
    {
        $prestation = Service::findOrFail($idprestation);
        $categories = SousCategorieSoin::all();
        $taillesAnimal = ['Petit', 'Moyen', 'Grand'];
        $taillesPoils = TaillePelage::all(); 
        return view('services.edit_prestation', compact(
            'prestation', 
            'categories',  
            'taillesAnimal',   
            'taillesPoils'     
        ));
    }

    public function update(Request $request, $idprestation)
    {
        $validatedData = $request->validate([
            'nomprestation' => 'required|string|max:100',
            'idsouscategoriesoin' => 'required|integer|exists:souscategoriesoin,idsouscategoriesoin', 
            'prixht' => 'required|numeric|min:0',
            'taxeapplicable' => 'nullable|numeric|min:0|max:100',
            'dureeenminute' => 'required|integer|min:1', 
            'tailleanimal' => 'nullable|string|max:50', 
            'taillepoils' => 'nullable|string|max:50', 
            'idstatut' => 'required|integer', 
            'idtypeprestation' => 'required|integer', 
        ],
        [
            'dureeenminute.min' => 'La durée doit être supérieure à zéro (au moins 1 minute).'
        ]);

        $prestation = Service::findOrFail($idprestation);
        $prestation->update($validatedData);
        return redirect()->route('services.index')->with('success', 'Prestation mise à jour avec succès.');
    }
    public function destroy($idprestation)
    {
        $prestation = Service::findOrFail($idprestation);
        $nom = $prestation->nomprestation;
        $prestation->delete();

        return redirect()->route('services.index')->with('success', 'La prestation "' . $nom . '" a été supprimée avec succès.');
    }
}