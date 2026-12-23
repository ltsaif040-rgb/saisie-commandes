<?php

namespace Tests\Feature;

use App\Http\Livewire\GestionCommandes;
use App\Models\Commande;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class GestionCommandesTest extends TestCase
{
    // Chaque test démarre avec une base vide.
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['livraison.tarif_km' => 2.10]);
    }

    public function test_on_peut_creer_une_commande(): void
    {
        Livewire::test(GestionCommandes::class)
            ->set('nom_client', 'Client Test')
            ->set('adresse_depart', '1 rue du Départ')
            ->set('adresse_livraison', '2 rue de la Livraison')
            ->set('distance_km', '25')
            ->call('enregistrer')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('commandes', [
            'nom_client' => 'Client Test',
            'adresse_depart' => '1 rue du Départ',
            'adresse_livraison' => '2 rue de la Livraison',
            'distance_km' => 25,
            'prix' => 52.50,
        ]);
    }

    public function test_on_peut_modifier_une_commande(): void
    {
        $commande = $this->creerCommande();

        Livewire::test(GestionCommandes::class)
            ->call('modifier', $commande->id)
            ->assertSet('nom_client', 'Client Test')
            ->set('nom_client', 'Client Modifié')
            ->set('distance_km', '10')
            ->call('enregistrer')
            ->assertHasNoErrors();

        // Toujours une seule commande : elle a été modifiée, pas dupliquée.
        $this->assertDatabaseCount('commandes', 1);
        $this->assertDatabaseHas('commandes', [
            'id' => $commande->id,
            'nom_client' => 'Client Modifié',
            'distance_km' => 10,
            'prix' => 21.00,
        ]);
    }

    public function test_on_peut_supprimer_une_commande(): void
    {
        $commande = $this->creerCommande();

        Livewire::test(GestionCommandes::class)
            ->call('supprimer', $commande->id);

        $this->assertDatabaseMissing('commandes', ['id' => $commande->id]);
    }

    public function test_une_distance_negative_est_refusee(): void
    {
        $this->verifierDistanceRefusee('-5');
    }

    public function test_une_distance_egale_a_0_est_refusee(): void
    {
        $this->verifierDistanceRefusee('0');
    }

    private function verifierDistanceRefusee(string $distance): void
    {
        // Les autres champs sont valides : seule la distance peut bloquer.
        Livewire::test(GestionCommandes::class)
            ->set('nom_client', 'Client Test')
            ->set('adresse_depart', '1 rue du Départ')
            ->set('adresse_livraison', '2 rue de la Livraison')
            ->set('distance_km', $distance)
            ->call('enregistrer')
            ->assertHasErrors(['distance_km' => 'gt']);

        $this->assertDatabaseCount('commandes', 0);
    }

    private function creerCommande(): Commande
    {
        return Commande::create([
            'nom_client' => 'Client Test',
            'adresse_depart' => '1 rue du Départ',
            'adresse_livraison' => '2 rue de la Livraison',
            'distance_km' => 25,
            'prix' => 52.50,
        ]);
    }
}
