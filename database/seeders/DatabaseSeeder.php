<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $pro = \App\Models\User::factory()->create([
            'name' => 'Pascal Colin (Toiletteur)',
            'email' => 'pro@hunimalis.com',
            'password' => bcrypt('password'),
        ]);

        $client = \App\Models\User::factory()->create([
            'name' => 'Moi le Client',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Prestation::create([
            'libelle' => 'Tonte Complète Chien Moyen',
            'description' => 'Shampoing, coupe ciseaux, et soins des oreilles.',
            'prix' => 4500, 
            'user_id' => $pro->id 
        ]);

        \App\Models\Prestation::create([
            'libelle' => 'Bain & Brushing Chat',
            'description' => 'Soin douceur pour chats à poils longs.',
            'prix' => 3000, 
            'user_id' => $pro->id 
        ]);
        
        \App\Models\Prestation::create([
            'libelle' => 'Coupe des griffes',
            'description' => 'Soin rapide et sans douleur.',
            'prix' => 1000, 
            'user_id' => $pro->id 
        ]);
    }
}
