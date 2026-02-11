<?php

namespace App\Http\Controllers;

use App\Models\CategoriePrestation;
use App\Models\SousCategorieSoin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $items = CategoriePrestation::with(['sousCategorie.prestations'])
                    ->orderBy('libellecategorie')
                    ->get()
                    ->groupBy('libellecategorie');

        return view('categories.index', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'libellecategorie' => 'required|string|max:100', 
            'nomsouscategorie' => 'required|string|max:100', 
        ]);

        try {
            DB::transaction(function () use ($request) {
                $sousCat = SousCategorieSoin::firstOrCreate([
                    'nomsouscategorie' => $request->nomsouscategorie
                ]);

                CategoriePrestation::firstOrCreate([
                    'idsouscategoriesoin' => $sousCat->idsouscategoriesoin,
                    'libellecategorie' => $request->libellecategorie
                ]);
            });

            return redirect()->route('categories.index')
                             ->with('success', 'Configuration ajoutée au catalogue.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $cat = CategoriePrestation::findOrFail($id);
        $cat->delete();

        return back()->with('success', 'Catégorie retirée de la liste.');
    }
}