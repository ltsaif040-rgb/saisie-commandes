<?php

namespace Tests\Unit;

use App\Services\CalculateurPrix;
use Tests\TestCase;

class CalculateurPrixTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // On fixe le tarif, sinon les tests cassent dès qu'il change dans la config.
        config(['livraison.tarif_km' => 2.10]);
    }

    public function test_25_km_donnent_52_euros_50(): void
    {
        $prix = (new CalculateurPrix())->calculer(25);

        $this->assertSame(52.50, $prix);
    }

    public function test_le_prix_est_arrondi_a_2_decimales(): void
    {
        // 33,33 × 2,10 = 69,993
        $prix = (new CalculateurPrix())->calculer(33.33);

        $this->assertSame(69.99, $prix);
    }
}
