<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Behavior;

class BehaviorSeeder extends Seeder
{
    public function run()
    {
        // On vide la table pour éviter les doublons si on relance
        // Behavior::truncate(); // Décommente si besoin, attention aux clés étrangères

        $behaviors = [
            [
                'name' => 'Mordeur',
                'color' => 'danger', // Rouge pour le danger
                'description' => 'Risque de morsure, manipuler avec précaution.'
            ],
            [
                'name' => 'Fugueur',
                'color' => 'warning', // Orange pour l'attention
                'description' => 'Surveiller les portes, tendance à s\'échapper.'
            ],
            [
                'name' => 'Sociable',
                'color' => 'success', // Vert pour positif
                'description' => 'S\'entend bien avec les autres animaux.'
            ],
            [
                'name' => 'Peureux',
                'color' => 'info', // Bleu
                'description' => 'Craint les bruits forts et les gestes brusques.'
            ],
        ];

        foreach ($behaviors as $b) {
            Behavior::create($b);
        }
    }
}