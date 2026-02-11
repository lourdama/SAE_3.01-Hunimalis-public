<?php

namespace App\Http\Controllers;

use App\Models\ValidationRendezvous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProValidationController extends Controller
{
    public function create()
    {
        $pro = Auth::user(); 
        
        $demandes = ValidationRendezvous::where('idpro', $pro->idpro)
                        ->orderBy('daterdv', 'desc')
                        ->get();

        return view('pro.validation.create', compact('pro', 'demandes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'daterdv'     => 'required|date|after:today',
            'heurerdv'    => 'required|date_format:H:i',
            'commentaire' => 'nullable|string|max:500',
        ], [
            'daterdv.after' => 'Le rendez-vous doit être dans le futur.',
        ]);

        ValidationRendezvous::create([
            'idpro'       => Auth::user()->idpro,
            'daterdv'     => $validated['daterdv'],
            'heurerdv'    => $validated['heurerdv'],
            'statut'      => 'propose',
            'commentaire' => $validated['commentaire'],
        ]);

        return redirect()
            ->route('pro.validation.rendezvous.create')
            ->with('success', 'Votre demande de rendez-vous a été envoyée.');
    }
}