<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    // Les champs que create() et update() ont le droit de remplir.
    protected $fillable = [
        'nom_client',
        'adresse_depart',
        'adresse_livraison',
        'distance_km',
        'prix',
    ];

    protected $casts = [
        'distance_km' => 'float',
        // C'est un montant en euros, on garde 2 décimales.
        'prix' => 'decimal:2',
    ];
}
