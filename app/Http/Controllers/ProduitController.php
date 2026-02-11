<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Produit;
use App\Models\SousCategorieProduit;
use App\Models\CategorieProduit;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;

        $query = Produit::with(['sousCategorie'])
            ->where('idpro', $idPro); 

        if ($request->filled('nomproduit')) {
            $query->where('nomproduit', 'ILIKE', '%' . $request->nomproduit . '%');
        }

        if ($request->filled('categorie')) {
            $query->where('idsouscategorieproduit', $request->categorie);
        }

        if ($request->filled('prix_max')) {
            $query->where('prixht', '<=', $request->prix_max);
        }

        $produits = $query->orderBy('nomproduit')->paginate(5)->withQueryString();
        
        
        $categories = SousCategorieProduit::allCached()->sortBy('libellesouscategorie');
        
        return view('produits.index', compact('produits', 'categories'));
    }

    public function create()
    {
        $categories = SousCategorieProduit::allCached()->sortBy('libellesouscategorie');
        return view('produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomproduit' => 'required|string|max:100',
            'idsouscategorieproduit' => 'required|exists:souscategorieproduit,idsouscategorieproduit',
            'prixachat' => 'nullable|numeric|min:0|max:100000000',
            'prixht' => 'required|numeric|min:0|max:100000000',
            'taxeapplicable' => 'required|numeric|min:0|max:100',
            'numserie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'imagepath' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stock' => 'nullable|int|max:100'
        ]);

        $user = Auth::user();
        $validated['idpro'] = $user->idpro ?? $user->id;

        if ($request->hasFile('imagepath')) {
            $file = $request->file('imagepath');
            $filename = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('image'), $filename);
            $validated['imagepath'] = $filename;
        } else {
            $validated['imagepath'] = null;
        }

        Produit::create($validated);

        return redirect()->route('produits.index')->with('success', 'Produit ajouté au catalogue.');
    }
    
    public function edit($id){
        $produit = Produit::findOrFail($id);
        $categories = SousCategorieProduit::allCached()->sortBy('libellesouscategorie');
        return view('produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $produit = Produit::findOrFail($id);

        $request->validate([
            'nomproduit' => 'required|string|max:100',
            'idsouscategorieproduit' => 'required|exists:souscategorieproduit,idsouscategorieproduit',
            'prixachat' => 'nullable|numeric|min:0|max:100000000',
            'prixht' => 'required|numeric|min:0|max:100000000',
            'taxeapplicable' => 'required|numeric|min:0|max:100',
            'numserie' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'imagepath' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stock' => 'nullable|int|max:100'
        ]);

        $produit->nomproduit = $request->input('nomproduit');
        $produit->idsouscategorieproduit = $request->input('idsouscategorieproduit');
        $produit->numserie = $request->input('numserie');
        $produit->prixachat = $request->input('prixachat');
        $produit->prixht = $request->input('prixht');
        $produit->taxeapplicable = $request->input('taxeapplicable');
        $produit->stock = $request->input('stock');

        if ($request->hasFile('imagepath')) {
            if ($produit->imagepath && file_exists(public_path('image/' . $produit->imagepath))) {
               unlink(public_path('image/' . $produit->imagepath));
            }

            $file = $request->file('imagepath');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('image'), $filename);
            $produit->imagepath = $filename;
        }

        $produit->save();

        return redirect()->route('produits.index')->with('success', 'Produit mis à jour avec succès !');
    }

    public function show($id){
        $produit = Produit::with('sousCategorie')->findOrFail($id);
        return view('produits.show', compact('produit'));
    }

    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);

        if ($produit->imagepath) {
            $imagePath = public_path('image/' . $produit->imagepath);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé.');
    }
}