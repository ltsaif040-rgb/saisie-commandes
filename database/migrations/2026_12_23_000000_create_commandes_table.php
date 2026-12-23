<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('nom_client');
            $table->string('adresse_depart');
            $table->string('adresse_livraison');
            $table->decimal('distance_km', 8, 2);
            // Le prix est enregistré pour qu'un futur changement de tarif
            // ne modifie pas les anciennes commandes.
            $table->decimal('prix', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
