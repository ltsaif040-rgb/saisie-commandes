<?php

namespace App\Services;

// Le calcul est isolé ici pour que l'affichage en direct, l'enregistrement
// et le seeder utilisent exactement la même règle.
class CalculateurPrix
{
    public function calculer(float $distanceKm): float
    {
        return round($distanceKm * config('livraison.tarif_km'), 2);
    }
}
