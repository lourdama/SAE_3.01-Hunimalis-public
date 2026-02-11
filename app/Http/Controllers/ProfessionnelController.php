<?php

namespace App\Http\Controllers;

use App\Models\Professionnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Http; 

class ProfessionnelController extends Controller
{
    public function create()
    {
        return view('auth.register-pro');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nompro' => 'required|string|max:100',
            'prenompro' => 'required|string|max:100',
            'nometablissement' => 'required|string|max:100',
            'emailpro' => 'required|email|unique:professionnel,emailpro',
            
            'password' => [
                'required', 'confirmed', 'min:12',
                'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[@$!%*#?&]/',
            ],
            
            'siretpro' => 'required|size:14',
            'telpro' => 'required', 
            'adresserue' => 'required',
            'adressecp' => 'required',
            'adresseville' => 'required',
        ], [
            'password.min' => 'Le mot de passe doit faire au moins 12 caractères.',
            'password.regex' => 'Le mot de passe doit contenir majuscule, minuscule, chiffre et caractère spécial.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'emailpro.unique' => 'Cet email est déjà utilisé.',
            'siretpro.size' => 'Le SIRET doit faire exactement 14 caractères.',
        ]);

        $lat = null;
        $lon = null;
        
        $adresseComplete = $validated['adresserue'] . ' ' . $validated['adressecp'] . ' ' . $validated['adresseville'] . ', France';

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'HunimalisApp/1.0' 
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $adresseComplete,
                'format' => 'json',
                'limit' => 1
            ]);

            $data = $response->json();

            if (!$response->successful() || empty($data)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'adresserue' => "Adresse introuvable par le GPS. Veuillez vérifier l'orthographe de la rue, du code postal et de la ville."
                    ]);
            }

            $lat = $data[0]['lat'];
            $lon = $data[0]['lon'];

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['adresserue' => "Erreur technique de vérification d'adresse. Veuillez réessayer."]);
        }
        Professionnel::create([
            'nompro' => strtoupper($validated['nompro']),
            'prenompro' => ucfirst(strtolower($validated['prenompro'])),
            'nometablissement' => $validated['nometablissement'],
            'emailpro' => $validated['emailpro'],
            
            'mdp' => Hash::make($validated['password']),
            
            'siretpro' => $validated['siretpro'],
            'telpro' => $validated['telpro'],
            'adresserue' => $validated['adresserue'],
            'adressecp' => $validated['adressecp'],
            'adresseville' => strtoupper($validated['adresseville']),
            'adressepays' => 'France', 
            
            'latitude' => $lat,
            'longitude' => $lon,
            
            'civilite' => $request->civilite ?? 'Monsieur',
            'ribpro' => $request->ribpro ?? null,
            'numtva' => $request->numtva ?? null,
            
            'statut_creation'   => 'En attente',
            'statut_validation' => 'En attente' 
        ]);

        return redirect()
            ->route('welcome')
            ->with(
                'success',
                "Votre demande de création de compte a bien été enregistrée. Le service clientèle Hunimalis va vérifier vos informations avant d'activer votre compte."
            );
    }
}