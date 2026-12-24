<?php

namespace App\Services;

// Le formulaire et le seeder passent tous les deux par cette classe,
// comme ça le calcul n'est écrit qu'une fois.
class CalculateurPrix
{
    public function calculer(float $distanceKm): float
    {
        return round($distanceKm * config('livraison.tarif_km'), 2);
    }
}
