<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Professionnel;
use Illuminate\Support\Facades\Http;

class GeocodePros extends Command
{
    protected $signature = 'geo:pros';
    protected $description = 'Met à jour les coordonnées GPS des professionnels';

    public function handle()
    {
        // On prend les pros qui n'ont PAS encore de coordonnées
        $pros = Professionnel::whereNull('latitude')->orWhereNull('longitude')->get();

        $this->info("Démarrage du géocodage pour " . $pros->count() . " professionnels...");

        foreach ($pros as $pro) {
            $adresse = $pro->adresserue . ', ' . $pro->adressecp . ' ' . $pro->adresseville;
            
            try {
                // Appel à l'API gratuite OpenStreetMap
                $response = Http::withUserAgent('HunimalisApp/1.0')
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q' => $adresse,
                        'format' => 'json',
                        'limit' => 1
                    ]);

                if ($response->successful() && !empty($response->json())) {
                    $data = $response->json()[0];
                    
                    // Sauvegarde en base de données
                    $pro->latitude = $data['lat'];
                    $pro->longitude = $data['lon'];
                    $pro->save();

                    $this->info("✅ OK : " . $pro->nometablissement);
                } else {
                    $this->error("❌ Introuvable : " . $pro->nometablissement);
                }

                // PAUSE OBLIGATOIRE (1 seconde) pour ne pas être banni par l'API gratuite
                sleep(1);

            } catch (\Exception $e) {
                $this->error("Erreur : " . $e->getMessage());
            }
        }

        $this->info("Terminé !");
    }
}