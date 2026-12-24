<?php

namespace Database\Seeders;

use App\Models\Commande;
use App\Services\CalculateurPrix;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $calculateur = new CalculateurPrix();

        // Client, départ, livraison, distance en km (données inventées).
        $commandes = [
            ['Client 1', 'Adresse de départ 1', 'Adresse de livraison 1', 5],
            ['Client 2', 'Adresse de départ 2', 'Adresse de livraison 2', 10],
            ['Client 3', 'Adresse de départ 3', 'Adresse de livraison 3', 12.5],
            ['Client 4', 'Adresse de départ 4', 'Adresse de livraison 4', 25],
            ['Client 5', 'Adresse de départ 5', 'Adresse de livraison 5', 40],
        ];

        foreach ($commandes as [$client, $depart, $livraison, $distance]) {
            Commande::create([
                'nom_client' => $client,
                'adresse_depart' => $depart,
                'adresse_livraison' => $livraison,
                'distance_km' => $distance,
                'prix' => $calculateur->calculer($distance),
            ]);
        }
    }
}
