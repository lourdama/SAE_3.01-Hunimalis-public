<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Personne;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use App\Models\Animal;
use Illuminate\Support\Facades\Mail;
use App\Mail\PreventionAlerteEmail;
use Illuminate\Database\Eloquent;

class ClientController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;



        $clients = Client::query()
        ->whereHas('professionnels', function($q) use ($idPro) {
            $q->where('client_pro.idpro', $idPro);
        })
        ->WhereHas('personne', function ($q) {
            $q->whereNotIn('nompersonne', ['ANONYME_', 'ANONYME', 'Utilisateur']);
        })
        ->with('personne')
        ->get()
        ->sortBy('personne.nompersonne');

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nompersonne'    => 'required|string|max:100',
            'prenompersonne' => 'required|string|max:100',
            'telclient'      => 'required|string|max:20|min:10',
            'email'          => 'required|email|unique:client,email', 
            'password'       => ['required', 'confirmed', Rules\Password::defaults()->min(12)],
            'adresserue'     => 'nullable|string|max:255',
            'adressecp'      => 'nullable|string|max:10',
            'adresseville'   => 'nullable|string|max:100',
            'adressepays'    => 'nullable|string|max:100',
        ]);

        $personne = Personne::firstOrCreate(
            [
                'nompersonne'    => strtoupper($validated['nompersonne']),
                'prenompersonne' => ucfirst(strtolower($validated['prenompersonne'])),
            ]
        );

        if (Client::where('idpersonne', $personne->idpersonne)->exists()) {
             $existingClient = Client::where('idpersonne', $personne->idpersonne)->first();
             return back()->withErrors(['nompersonne' => 'Cette personne est déjà enregistrée comme client.']);
        }

        $client = Client::create([
            'idpersonne'   => $personne->idpersonne,
            'telclient'    => $validated['telclient'],
            'email'        => $validated['email'],
            'mdp'          => Hash::make($validated['password']), 
            'adresserue'   => $validated['adresserue'] ?? null,
            'adressecp'    => $validated['adressecp'] ?? null,
            'adresseville' => $validated['adresseville'] ?? null,
            'adressepays'  => $validated['adressepays'] ?? 'France',
        ]);

        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;
        
        $client->professionnels()->attach($idPro);

        return redirect()
            ->route('clients.show', $client->idclient)
            ->with('success', 'Client créé et ajouté à votre liste.');
    }

    public function show($idclient)
    {
        $client = Client::with(['personne', 'animaux.espece', 'animaux.race', 'facture.achats.produit', 'facture.reservations.prestation'])
                        ->findOrFail($idclient);
        return view('clients.show', compact('client'));
    }
    
    public function destroy($id) {
        $client = Client::findOrFail($id);
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé.');
    }

    public function sendRaceAlertEmail(Request $request)
    {
        $request->validate([
            'race' => 'required|string',
            'emails' => 'required|array'
        ]);

        $race = $request->input('race');
        $emails = $request->input('emails');

        $countEnvoyes = 0;

        foreach ($emails as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                
                $animal = Animal::whereHas('client.personne', function($q) use ($email) {
                    $q->where('email', $email);
                })->first();

                if ($animal) {
                    try {
                        Mail::to($email)->send(new PreventionAlerteEmail($animal, $race));
                        $countEnvoyes++;
                    } catch (\Exception $e) {

                    }
                }
            }
        }

        if ($countEnvoyes > 0) {
            return back()->with('success', "L'alerte a été envoyée à $countEnvoyes destinataire(s).");
        } else {
            return back()->with('error', "Aucun mail n'a pu être envoyé.");
        }
    }
}