<?php

namespace App\Http\Controllers;

use App\Models\Prestation;
use App\Models\CategoriePrestation;
use App\Models\TypePrestation;
use App\Models\EspeceAnimal;
use App\Models\Employe;
use App\Models\SousCategorieSoin;
use App\Models\Corpulence;
use App\Models\TaillePelage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrestationController extends Controller
{
    private function getCurrentProId()
    {
        return Auth::user()->employe->idpro ?? 1;
    }

    public function index(Request $request)
    {
        $idPro = $this->getCurrentProId();

        $query = Prestation::where('idpro', $idPro)
                           ->with(['sousCategorie', 'type', 'especes']);

        if ($request->filled('nom')) {
            $query->where('nomprestation', 'ILIKE', '%' . $request->nom . '%');
        }

        if ($request->filled('categorie')) {
            $query->where('idsouscategoriesoin', $request->categorie);
        }

        if ($request->filled('prix_max')) {
            $query->where('prixht', '<=', $request->prix_max);
        }

        $prestations = $query->orderBy('nomprestation')->get();

        $categories = CategoriePrestation::with('sousCategorie')
            ->get()
            ->groupBy('libellecategorie');

        return view('prestations.index', compact('prestations', 'categories'));
    }

    public function create()
    {
        $idPro = $this->getCurrentProId();

        $groupedCategories = CategoriePrestation::with('sousCategorie')
            ->get()
            ->groupBy('libellecategorie');

        $types = TypePrestation::allCached();
        $especes = EspeceAnimal::allCached();
        
        $employes = Employe::with('personne')
                           ->where('idpro', $idPro)
                           ->get();

        $corpulences = Corpulence::allCached();
        $taillesPelage = TaillePelage::allCached();

        return view('prestations.create', compact('groupedCategories', 'types', 'especes', 'employes', 'corpulences', 'taillesPelage'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomprestation'       => 'required|string|max:100',
            'idsouscategoriesoin' => 'required|exists:souscategoriesoin,idsouscategoriesoin',
            'idtypeprestation'    => 'required|exists:typeprestation,idtypeprestation',
            'prix_ttc'            => 'required|numeric|min:0',
            'taxeapplicable'      => 'required|numeric|min:0|max:100',
            'dureeenminute'       => 'required|integer|min:1',
            'tailleanimal'        => 'nullable|string|max:50',
            'taillepoils'         => 'nullable|string|max:50',
            'especes'             => 'required|array',
            'employes'            => 'nullable|array',
        ]);

        $idPro = $this->getCurrentProId();
        $prixHT = $request->prix_ttc / (1 + ($request->taxeapplicable / 100));

        $prestation = Prestation::create([
            'idpro'               => $idPro,
            'nomprestation'       => $request->nomprestation,
            'idsouscategoriesoin' => $request->idsouscategoriesoin,
            'idtypeprestation'    => $request->idtypeprestation,
            'prixht'              => $prixHT,
            'taxeapplicable'      => $request->taxeapplicable,
            'dureeenminute'       => $request->dureeenminute,
            'idstatut'            => 1,
            'tailleanimal'        => $request->tailleanimal,
            'taillepoils'         => $request->taillepoils,
        ]);

        $prestation->especes()->attach($request->especes);

        if($request->has('employes')) {
            $prestation->employes()->attach($request->employes);
        }

        return redirect()->route('prestations.index')->with('success', 'Prestation ajoutée au catalogue.');
    }

    public function edit($id)
    {
        $idPro = $this->getCurrentProId();

        $prestation = Prestation::where('idpro', $idPro)
                                ->with(['especes', 'employes', 'sousCategorie'])
                                ->findOrFail($id);

        $groupedCategories = CategoriePrestation::with('sousCategorie')
            ->get()
            ->groupBy('libellecategorie');

        $types = TypePrestation::allCached();
        $especes = EspeceAnimal::allCached();


        $employes = Employe::with('personne')->where('idpro', $idPro)->get();

        $corpulences = Corpulence::allCached();
        $taillesPelage = TaillePelage::allCached();

        return view('prestations.edit', compact('prestation', 'groupedCategories', 'types', 'especes', 'employes', 'corpulences', 'taillesPelage'));
    }

    public function show($id)
    {
        $idPro = $this->getCurrentProId();

        $prestation = Prestation::where('idpro', $idPro)
            ->with(['sousCategorie', 'type', 'especes'])
            ->findOrFail($id);

        $reservations = DB::table('reserver as l')
            ->join('reservation as r', 'r.idreservation', '=', 'l.idreservation')
            ->join('client as c', 'c.idclient', '=', 'l.idclient')
            ->join('personne as p', 'p.idpersonne', '=', 'c.idpersonne')
            ->join('employe as e', 'e.idemploye', '=', 'r.idemploye')
            ->join('personne as pe', 'pe.idpersonne', '=', 'e.idpersonne')
            ->where('l.idprestation', $prestation->idprestation)
            ->orderBy('r.datereservation')
            ->orderBy('r.heurereservation')
            ->get([
                'r.idreservation',
                'r.datereservation',
                'r.heurereservation',
                'p.nompersonne as nom_client',
                'p.prenompersonne as prenom_client',
                'pe.nompersonne as nom_employe',
                'pe.prenompersonne as prenom_employe',
            ]);

        return view('prestations.show', compact('prestation', 'reservations'));
    }

    public function update(Request $request, $id)
    {
        $idPro = $this->getCurrentProId();
        $prestation = Prestation::where('idpro', $idPro)->findOrFail($id);

        $request->validate([
            'nomprestation'       => 'required|string|max:100',
            'idsouscategoriesoin' => 'required|exists:souscategoriesoin,idsouscategoriesoin',
            'idtypeprestation'    => 'required|exists:typeprestation,idtypeprestation',
            'prix_ttc'            => 'required|numeric|min:0',
            'taxeapplicable'      => 'required|numeric|min:0',
            'dureeenminute'       => 'required|integer|min:1',
            'tailleanimal'        => 'nullable|string|max:50',
            'taillepoils'         => 'nullable|string|max:50',
            'especes'             => 'required|array',
            'employes'            => 'nullable|array',
        ]);

        $prixHT = $request->prix_ttc / (1 + ($request->taxeapplicable / 100));

        $prestation->update([
            'nomprestation'       => $request->nomprestation,
            'idsouscategoriesoin' => $request->idsouscategoriesoin,
            'idtypeprestation'    => $request->idtypeprestation,
            'prixht'              => $prixHT,
            'taxeapplicable'      => $request->taxeapplicable,
            'dureeenminute'       => $request->dureeenminute,
            'tailleanimal'        => $request->tailleanimal,
            'taillepoils'         => $request->taillepoils,
        ]);

        $prestation->especes()->sync($request->especes);

        if($request->has('employes')) {
            $prestation->employes()->sync($request->employes);
        } else {
            $prestation->employes()->detach();
        }

        return redirect()->route('prestations.index')->with('success', 'Prestation mise à jour.');
    }

    public function destroy($id)
    {
        $idPro = $this->getCurrentProId();
        $prestation = Prestation::where('idpro', $idPro)->findOrFail($id);
        
        $prestation->especes()->detach();
        $prestation->employes()->detach();
        $prestation->delete();

        return redirect()->route('prestations.index')->with('success', 'Prestation supprimée.');
    }
}