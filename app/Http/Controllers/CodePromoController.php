<?php

namespace App\Http\Controllers;

use App\Models\CodePromo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CodePromoController extends Controller
{
    public function index()
    {
        $codes = Auth::user()->codesPromo;
        return view('codespromo.index', compact('codes'));
    }

    public function create()
    {
        return view('codespromo.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'contenucode' => strtoupper($request->contenucode)
        ]);

        $request->validate([
            'contenucode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('codepromo', 'contenucode')->where(function ($query) {
                    return $query->where('idpro', Auth::id());
                }),
            ],
            'valeur'      => 'required|numeric|min:0',
            'typepromo'   => 'required|in:Fixe,Pourcentage',
        ], [
            'contenucode.unique' => 'Vous avez déjà créé un code promo avec ce nom.',
        ]);

        CodePromo::create([
            'contenucode' => $request->contenucode,
            'valeur'      => $request->valeur,
            'typepromo'   => $request->typepromo,
            'idpro'       => Auth::id(),
        ]);

        return redirect()->route('codespromo.index')->with('success', 'Code promo créé avec succès.');
    }

    public function destroy($id)
    {
        $code = CodePromo::where('idcode', $id)->where('idpro', Auth::id())->firstOrFail();
        $code->delete();

        return redirect()->route('codespromo.index')->with('success', 'Code promo supprimé.');
    }
}