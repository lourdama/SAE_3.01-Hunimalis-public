<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Facture; 
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DpoController extends Controller
{

    public function index()
    {
        return view('dpo.index');
    }

    public function store(Request $request)
    {

        $request->validate([
            'date_limite' => 'required|date|before:today',
        ]);

        $limitDate = Carbon::parse($request->date_limite);
        
        $clients = Client::with(['personne', 'animaux'])
            ->whereDoesntHave('facture', function ($query) use ($limitDate) {
                $query->where('datefacture', '>', $limitDate);
            })->get();

        $countClients = 0;

        foreach ($clients as $client) {
            

            if ($client->personne) {
                $personne = $client->personne;
                if (!str_starts_with($personne->nompersonne, 'ANONYME_')) {
                    $personne->nompersonne = 'ANONYME_' . $client->idclient;
                    $personne->prenompersonne = 'Utilisateur';
                    $personne->save();
                }
            }

 
            if (!str_starts_with($client->email, 'deleted_')) {
                $client->email = 'deleted_' . $client->idclient . '@hunimalis.local';
                $client->telclient = null;
                $client->adresserue = null;
                $client->password = bcrypt(Str::random(16));
                

                foreach ($client->animaux as $animal) {
                    if ($animal->photo_path && Storage::exists($animal->photo_path)) {
                        Storage::delete($animal->photo_path);
                    }
                    $animal->nomanimal = 'Animal_' . $animal->idanimal;
                    $animal->photo_path = null;
                    $animal->comportement = 'Anonymisé';
                    $animal->save();
                }

                $client->save();
                $countClients++;
            }
        }

        $dateTenYearsAgo = Carbon::now()->subYears(10);

        $deletedFactures = Facture::where('datefacture', '<', $dateTenYearsAgo)->delete();

        return back()->with('success', 
            "$countClients clients anonymisés et $deletedFactures factures de plus de 10 ans supprimées définitivement."
        );
    }
}