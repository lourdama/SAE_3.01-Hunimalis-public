<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\AspectPelage;
use App\Models\Corpulence;
use App\Models\CouleurAnimal;
use App\Models\CouleursYeux;
use App\Models\SexeAnimal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MesAnimauxController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();

        $animaux = Animal::where('idclient', $client->idclient)
            ->orderBy('idanimal', 'asc')
            ->get();

        return view('clients.animaux.index', compact('animaux'));
    }

    public function edit($idanimal)
    {
        $client = Auth::guard('client')->user();

        $animal = Animal::where('idanimal', $idanimal)
            ->where('idclient', $client->idclient)
            ->firstOrFail();

        $sexes = SexeAnimal::orderBy('idsexe')->get();

        $corpulences = Corpulence::orderBy('corpulence')->get();
        $aspectsPelage = AspectPelage::orderBy('aspectpelage')->get();
        $couleursYeux = CouleursYeux::orderBy('couleuryeux')->get();
      
        $couleurs = CouleurAnimal::orderBy('couleuranimal')->get();

        return view('clients.animaux.edit', compact(
            'animal',
            'sexes',
            'corpulences',
            'aspectsPelage',
            'couleursYeux',
            'couleurs'
        ));
    }

    public function update(Request $request, $id)
    {
        $client = Auth::guard('client')->user();
        $animal = Animal::where('idanimal', $id)->where('idclient', $client->idclient)->firstOrFail();

        $validated = $request->validate([
            'nomanimal' => 'required|string|max:50',
            'datenaissanceanimal' => 'nullable|date',
            'idsexe' => 'nullable|exists:sexeanimal,idsexe',
            'poids' => 'nullable|numeric|min:0',
            'taille' => 'nullable|numeric|min:0',
            'idcorpulence' => 'nullable|exists:corpulence,idcorpulence',
            'idaspectpelage' => 'nullable|exists:aspectpelage,idaspectpelage',
            'idcouleursyeux' => 'nullable|exists:couleursyeux,idcouleursyeux',
            'idcouleurprincipale' => 'nullable|exists:couleuranimal,idcouleuranimal',
            'idcouleursecondaire' => 'nullable|exists:couleuranimal,idcouleuranimal',
            'sterilise' => 'nullable|in:on,off,1,0',
            'marchesautorisee' => 'nullable|in:on,off,1,0',
            'photosautorisee' => 'nullable|in:on,off,1,0',
            'griffeurmordeur' => 'nullable|in:on,off,1,0',
            'degriffe' => 'nullable|in:on,off,1,0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $animal->fill($validated);

        $animal->sterilise = $request->has('sterilise');
        $animal->marchesautorisee = $request->has('marchesautorisee');
        $animal->photosautorisee = $request->has('photosautorisee');
        $animal->griffeurmordeur = $request->has('griffeurmordeur');
        $animal->degriffe = $request->has('degriffe');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos_animaux', 'public');
            $animal->photo_path = $path;
        }

        $animal->save();

        return redirect()->route('client.animaux.index')->with('success', 'Animal mis à jour avec succès.');
    }
}
