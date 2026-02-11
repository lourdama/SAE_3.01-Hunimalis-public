<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;               
use Carbon\Carbon;                   
use Illuminate\Support\Str;          
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AnonymisationClients extends Command
{
    protected $signature = 'app:anonymisation-clients';
    protected $description = 'Anonymise à 3 ans et supprime totalement à 10 ans (RGPD)';

    public function handle()
    {
        $limitAnonyme = Carbon::now()->subYears(3);
        $limitDelete = Carbon::now()->subYears(10);

        // --- PHASE 1 : SUPPRESSION TOTALE (10 ANS) ---
        $this->info("1. Suppression des clients inactifs avant le : " . $limitDelete->format('d/m/Y'));

        $clientsToDelete = Client::whereDoesntHave('facture', function ($query) use ($limitDelete) {
            $query->where('datefacture', '>', $limitDelete);
        })->get();

        foreach ($clientsToDelete as $client) {
            DB::transaction(function () use ($client) {
                foreach ($client->animaux as $animal) {
                    if ($animal->photoanimal && Storage::exists($animal->photoanimal)) {
                        Storage::delete($animal->photoanimal);
                    }
                }
                if ($client->photoprofil && Storage::exists($client->photoprofil)) {
                    Storage::delete($client->photoprofil);
                }

                
                $client->professionnels()->detach(); 

                foreach ($client->animaux as $animal) {
                    $animal->taillePelages()->detach(); 
                    $animal->behaviors()->detach();      
                    DB::table('historiquemesuresanimal')->where('idanimal', $animal->idanimal)->delete();
                    DB::table('aspectcaracteristiquepelage')->where('idanimal', $animal->idanimal)->delete();
                    DB::table('aspectsignesdistinctifs')->where('idanimal', $animal->idanimal)->delete();
                    DB::table('histoirepeur')->where('idanimal', $animal->idanimal)->delete();
                    $animal->delete(); 
                }

                $invoiceIds = $client->facture()->pluck('numfacture');
                if ($invoiceIds->isNotEmpty()) {
                    DB::table('acheter')->whereIn('numfacture', $invoiceIds)->delete();
                    
                    DB::table('facturerprestation')->whereIn('numfacture', $invoiceIds)->delete();
                    
                    DB::table('reserver')->whereIn('numfacture', $invoiceIds)->update(['numfacture' => null]);
                }

                $client->facture()->delete(); 
                $client->commandes()->delete(); 
                $client->photos()->delete(); 
                $client->rendezVous()->delete();

                $personne = $client->personne;
                $client->delete(); 

                if ($personne && !DB::table('employe')->where('idpersonne', $personne->idpersonne)->exists()) {
                    $personne->delete();
                }
            });
        }
        if ($clientsToDelete->isNotEmpty()) {
            $this->info(count($clientsToDelete) . " clients supprimés définitivement.");
        }

        // --- PHASE 2 : ANONYMISATION (3 ANS) ---
        $this->info("2. Anonymisation des clients inactifs avant le : " . $limitAnonyme->format('d/m/Y'));

        $clientsToAnonymize = Client::with(['personne', 'animaux']) 
            ->whereDoesntHave('facture', function ($query) use ($limitAnonyme) {
                $query->where('datefacture', '>', $limitAnonyme);
            })
            ->where('email', 'not like', 'deleted_%')
            ->get();

        if ($clientsToAnonymize->isNotEmpty()) {
            $bar = $this->output->createProgressBar(count($clientsToAnonymize));
            $bar->start();
            foreach ($clientsToAnonymize as $client) {
                if ($client->personne) {
                    $client->personne->update([
                        'nompersonne' => 'ANONYME_' . $client->idclient,
                        'prenompersonne' => 'Utilisateur'
                    ]);
                }
                $client->update([
                    'email' => 'deleted_' . $client->idclient . '@hunimalis.local',
                    'telclient' => null,
                    'adresseville' => null,
                    'adressecp' => null,
                    'adresserue' => null,
                    'mdp' => bcrypt(Str::random(16))
                ]);
                foreach ($client->animaux as $animal) {
                    if ($animal->photoanimal && Storage::exists($animal->photoanimal)) {
                        Storage::delete($animal->photoanimal);
                    }
                    $animal->update([
                        'nomanimal' => 'Animal_' . $animal->idanimal,
                        'photoanimal' => null,
                        'comportement' => 'X'
                    ]);
                }
                $bar->advance();
            }
            $bar->finish();
            $this->newLine();
            $this->info(count($clientsToAnonymize) . ' clients anonymisés.');
        }
    }
}