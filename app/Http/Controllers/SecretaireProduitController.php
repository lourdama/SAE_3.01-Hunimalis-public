<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use Illuminate\Support\Facades\Auth;

class SecretaireProduitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $proId = Auth::guard('employe')->user()->idpro;

        $query = Produit::where('idpro', $proId);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomproduit', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('numserie', 'like', "%{$search}%");
            });
        }

        $produits = $query->orderBy('nomproduit', 'asc')->paginate(12);

        return view('secretaire.produits.index', compact('produits', 'search'));
    }

    public function edit($id)
    {
        $proId = Auth::guard('employe')->user()->idpro;

        $produit = Produit::where('idpro', $proId)->findOrFail($id);
        
        $reserve = $produit->stock - $produit->stock_previsionnel;

        return view('secretaire.produits.edit', compact('produit', 'reserve'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $proId = Auth::guard('employe')->user()->idpro;

        $produit = Produit::where('idpro', $proId)->findOrFail($id);
        
        $produit->stock = $request->input('stock');
        $produit->save();

        return redirect()->route('secretaire.produits.index')
                         ->with('success', 'Le stock réel du produit "' . $produit->nomproduit . '" a été mis à jour.');
    }
}