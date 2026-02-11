<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Client;
use App\Models\EspeceAnimal;
use App\Models\RaceAnimal;
use App\Models\SexeAnimal;
use App\Models\TaillePelage;
use App\Models\Behavior;
use App\Mail\PreventionAlerteEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail; 

use Illuminate\Support\Facades\Config;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS unaccent');

        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;

        $query = Animal::with(['client', 'client.personne', 'race', 'espece']);

        $query->whereHas('client', function ($clientQuery) use ($idPro) {
            $clientQuery->whereHas('professionnels', function ($proQuery) use ($idPro) {
                $proQuery->where('client_pro.idpro', $idPro);
            });
        });

        $search = $request->input('search');
        if ($search) {
            $cleanTerm = str_replace([' ', '-', '_'], '%', $search);

            $query->where(function($q) use ($cleanTerm) {
                $q->whereRaw('unaccent(nomanimal) ILIKE unaccent(?)', ['%' . $cleanTerm . '%'])
                  ->orWhereHas('espece', function($sq) use ($cleanTerm) {
                      $sq->whereRaw('unaccent(espece) ILIKE unaccent(?)', ['%' . $cleanTerm . '%']);
                  })
                  ->orWhereHas('race', function($sq) use ($cleanTerm) {
                      $sq->whereRaw('unaccent(raceanimal) ILIKE unaccent(?)', ['%' . $cleanTerm . '%']);
                  })
                  ->orWhereHas('client.personne', function($sq) use ($cleanTerm) {
                      $sq->whereRaw('unaccent(nompersonne) ILIKE unaccent(?)', ['%' . $cleanTerm . '%'])
                         ->orWhereRaw('unaccent(prenompersonne) ILIKE unaccent(?)', ['%' . $cleanTerm . '%']);
                  });
            });
        }

        $animaux = $query->orderBy('nomanimal')->paginate(10);
        
        $animaux->appends(['search' => $search]);
        
        $especes = EspeceAnimal::orderBy('espece')->get();

        return view('animaux.index', compact('animaux', 'search', 'especes'));
    }

    public function alertRaceForm(Request $request)
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS unaccent');

        $user = Auth::user();
        $idPro = $user->idpro ?? $user->id;

        $targetRace = $request->input('race');
        $animaux = collect();

        if ($targetRace) {
            $cleanTerm = str_replace([' ', '-', '_'], '%', $targetRace);

            $animaux = Animal::whereHas('client', function ($clientQuery) use ($idPro) {
                    $clientQuery->whereHas('professionnels', function ($proQuery) use ($idPro) {
                        $proQuery->where('client_pro.idpro', $idPro);
                    });
                })
                ->where(function($q) use ($cleanTerm) {
                    $q->whereHas('race', function($sq) use ($cleanTerm) {
                        $sq->whereRaw('unaccent(raceanimal) ILIKE unaccent(?)', ['%' . $cleanTerm . '%']);
                    })
                    ->orWhereHas('espece', function($sq) use ($cleanTerm) {
                        $sq->whereRaw('unaccent(espece) ILIKE unaccent(?)', ['%' . $cleanTerm . '%']);
                    });
                })
                ->with(['client.personne', 'race', 'espece'])
                ->get();
        }

        return view('pro.alerte.race_form', compact('animaux', 'targetRace'));
    }

    public function autocompleteRace(Request $request)
    {
        $races = RaceAnimal::select('raceanimal as label', 'idrace as id')
            ->orderBy('raceanimal')
            ->get()
            ->map(function($item) { 
                $item->type = 'Race'; 
                return $item; 
            });

        $especes = EspeceAnimal::select('espece as label', 'idespece as id')
            ->orderBy('espece')
            ->get()
            ->map(function($item) { 
                $item->type = 'Espèce'; 
                return $item; 
            });

        return response()->json($especes->merge($races));
    }

    public function previewAlert(Request $request)
    {
        $selectedIds = $request->input('animal_ids', []);
        $targetRace = $request->input('race_name');

        if (empty($selectedIds)) {
            return back()->with('error', "Veuillez sélectionner au moins un animal pour envoyer l'alerte.");
        }

        $animaux = Animal::whereIn('idanimal', $selectedIds)
            ->with(['client.personne', 'race', 'espece'])
            ->get();

        $demoAnimal = $animaux->first();

        return view('pro.alerte.preview', compact('animaux', 'targetRace', 'demoAnimal'));
    }

    public function sendAlert(Request $request)
    {

        $animalIds = $request->input('animal_ids');
        $messageTemplate = $request->input('message_perso');
        $sujetTemplate = $request->input('sujet');

        if (empty($animalIds)) {
            return redirect()->route('pro.alertes.race.form')->with('error', "Aucun destinataire sélectionné.");
        }

        $animaux = Animal::whereIn('idanimal', $animalIds)
                        ->with(['client.personne', 'race', 'espece'])
                        ->get();

        $count = 0;

        foreach ($animaux as $animal) {
            $email = $animal->client->personne->email ?? ($animal->client->email ?? null);

            if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                
                $vraiNomClient = ($animal->client->personne->prenompersonne ?? '') . ' ' . ($animal->client->personne->nompersonne ?? '');
                $vraiEspece = strtolower($animal->espece->espece ?? 'animal');
                $vraiRace = $animal->race->raceanimal ?? 'race non spécifiée';
                $vraiNomAnimal = $animal->nomanimal;

                $messageFinal = str_replace(
                    ['{NOM_CLIENT}', '{NOM_ANIMAL}', '{ESPECE}', '{RACE}'],
                    [$vraiNomClient, $vraiNomAnimal, $vraiEspece, $vraiRace],
                    $messageTemplate
                );

                $sujetFinal = str_replace(
                    ['{NOM_CLIENT}', '{NOM_ANIMAL}', '{ESPECE}', '{RACE}'],
                    [$vraiNomClient, $vraiNomAnimal, $vraiEspece, $vraiRace],
                    $sujetTemplate
                );

                try {
                    Mail::to($email)->queue(new PreventionAlerteEmail($animal, $messageFinal, $sujetFinal));
                    $count++;
                } catch (\Exception $e) {
                }
            }
        }

        return redirect()->route('pro.alertes.race.form')
            ->with('success', "Campagne envoyée avec succès à $count propriétaire(s) de type " . ($animaux->first()->race->raceanimal ?? 'sélectionné') . ".");
    }

    
    public function createForClient($idclient)
    {
        $client = Client::with('personne')->findOrFail($idclient);
        $especes = EspeceAnimal::allCached();
        $races = RaceAnimal::allCached()->sortBy('raceanimal');
        $sexes = SexeAnimal::allCached();
        $taillesPelage = TaillePelage::allCached(); 

        return view('animaux.create', compact('client', 'especes', 'races', 'sexes', 'taillesPelage'));
    }

    public function create(Request $request)
    {
        $preselectedClientId = $request->input('client_id');
        $client = null;
        
        if ($preselectedClientId) {
            $client = \App\Models\Client::with('personne')->find($preselectedClientId);
        }

        $clients = \App\Models\Client::with('personne')->get();
        $especes = \App\Models\EspeceAnimal::all(); 
        $races = \App\Models\RaceAnimal::orderBy('raceanimal')->get();
        $sexes = \App\Models\SexeAnimal::all();
        $taillesPelage = \App\Models\TaillePelage::all(); 

        return view('animaux.create', compact(
            'clients', 
            'especes', 
            'races', 
            'sexes', 
            'taillesPelage', 
            'preselectedClientId', 
            'client'
        ));
    }

    public function store(Request $request, $idclient)
    {
         $client = Client::findOrFail($idclient);

        $validated = $request->validate([
            'nomanimal'           => 'required|string|max:100',
            'idespece'            => 'required|integer',
            'idrace'              => 'nullable|integer',
            'idracecroisement'    => 'nullable|integer',
            'idsexe'              => 'required|integer',
            'datenaissanceanimal' => 'nullable|date|before:tomorrow',
            'poids'               => 'nullable|numeric|min:0',
            'taille'              => 'nullable|numeric|min:0',
            'idtaillepelage'      => 'nullable|integer|exists:taillepelage,idtaillepelage', 
        ]);

        $animal = Animal::create([
            'idclient'            => $client->idclient,
            'idespece'            => $validated['idespece'],
            'idrace'              => $validated['idrace'] ?? null,
            'idracecroisement'    => $validated['idracecroisement'] ?? null,
            'idsexe'              => $validated['idsexe'],
            'nomanimal'           => $validated['nomanimal'],
            'datenaissanceanimal' => $validated['datenaissanceanimal'],
            'poids'               => $validated['poids'] ?? null,
            'taille'              => $validated['taille'] ?? null,
            'sterilise'           => false,
            'marchesautorisee'    => true,
            'photosautorisee'     => true
        ]);

        if ($request->filled('idtaillepelage')) {
            $animal->taillePelages()->attach($request->idtaillepelage);
        }

        if ($request->filled('poids') || $request->filled('taille')) {
            DB::table('historiquemesuresanimal')->insert([
                'idanimal' => $animal->idanimal,
                'poids' => $request->poids,
                'taille' => $request->taille,
                'datemesure' => now()
            ]);
        }

        return redirect()->route('clients.show', $client->idclient)
            ->with('success', 'Animal ajouté avec succès.');
    }

    public function show($id)
    {
        $animal = Animal::with([
            'espece', 'race', 'client.personne', 'aspectPelage', 'couleurPrincipale', 'couleursYeux'
        ])->findOrFail($id);
        
        $historique = DB::table('historiquemesuresanimal')
                        ->where('idanimal', $id)
                        ->orderBy('datemesure', 'asc')
                        ->get();

        $chartLabels = $historique->pluck('datemesure')->map(fn($d) => Carbon::parse($d)->format('d/m/Y'));
        $chartPoids = $historique->pluck('poids');
        $chartTaille = $historique->pluck('taille');
        $chartTemp = $historique->pluck('temperature');

        return view('animaux.show', compact('animal', 'historique', 'chartLabels', 'chartPoids', 'chartTaille', 'chartTemp'));
    }

    public function edit($id)
    {
        $animal = Animal::findOrFail($id);
        
        $especes = EspeceAnimal::allCached();
        $races = RaceAnimal::allCached();
        $behaviors = \App\Models\Behavior::allCached();
        $taillesPelage = TaillePelage::allCached();

        $traits = \App\Models\TraitCaractere::allCached();
        $couleurs = \App\Models\CouleurAnimal::allCached();
        $yeux = \App\Models\CouleursYeux::allCached();
        $pelages = \App\Models\AspectPelage::allCached();

        return view('animaux.edit', compact(
            'animal', 
            'especes', 
            'races', 
            'behaviors',
            'traits',
            'couleurs',
            'yeux',
            'pelages',
            'taillesPelage'
        ));
    }

    public function update(Request $request, $id)
    {
         $animal = Animal::findOrFail($id);

        $request->validate([
            'nomanimal'       => 'required|string|max:100',
            'new_poids'       => 'nullable|numeric|min:0',
            'new_taille'      => 'nullable|numeric|min:0',
            'new_temperature' => 'nullable|numeric|min:30|max:45',
            'idtaillepelage'  => 'nullable|integer|exists:taillepelage,idtaillepelage',
        ]);

        $data = $request->except(['new_poids', 'new_taille', 'new_temperature', '_token', '_method', 'behaviors', 'idtaillepelage']);
        
        $checkboxes = ['sterilise', 'protectioninterne', 'protectionexterne', 'griffeurmordeur', 'marchesautorisee', 'photosautorisee'];
        foreach($checkboxes as $box) {
            $data[$box] = $request->has($box);
        }

        if ($request->filled('new_poids')) $data['poids'] = $request->new_poids;
        if ($request->filled('new_taille')) $data['taille'] = $request->new_taille;
        if ($request->filled('new_temperature')) $data['temperature'] = $request->new_temperature;

        $animal->update($data);

        $animal->behaviors()->sync($request->input('behaviors', []));

        if ($request->filled('idtaillepelage')) {
            $animal->taillePelages()->sync([$request->idtaillepelage]);
        } else {
            $animal->taillePelages()->detach();
        }

        if ($request->filled('new_poids') || $request->filled('new_taille') || $request->filled('new_temperature')) {
            DB::table('historiquemesuresanimal')->insert([
                'idanimal' => $animal->idanimal,
                'poids' => $request->new_poids ?? $animal->poids, 
                'taille' => $request->new_taille ?? $animal->taille,
                'temperature' => $request->new_temperature,
                'datemesure' => now()
            ]);
        }

        return redirect()->route('animaux.show', $animal->idanimal)->with('success', 'Fiche animale mise à jour.');
    }
}