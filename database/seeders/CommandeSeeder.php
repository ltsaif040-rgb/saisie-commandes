<?php

namespace Database\Seeders;

use App\Models\Commande;
use App\Services\CalculateurPrix;
use Illuminate\Database\Seeder;

class CommandeSeeder extends Seeder
{
    public function run(): void
    {
        $calculateur = new CalculateurPrix();

        // Données entièrement fictives.
        $commandes = [
            ['Boulangerie Martin', '12 rue des Lilas, Lyon', '4 place du Marché, Villeurbanne', 25],
            ['Claire Dubois', '8 avenue de la Gare, Lille', '31 rue du Moulin, Roubaix', 12.5],
            ['Garage Petit', '5 rue de la Forge, Nantes', '18 chemin des Vignes, Clisson', 33.33],
            ['Hugo Bernard', '27 quai des Brumes, Bordeaux', '9 allée des Pins, Arcachon', 66.4],
            ['Fleurs de Sophie', '3 rue des Roses, Toulouse', '14 rue Haute, Muret', 21.75],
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
