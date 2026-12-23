<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    // Seuls ces champs peuvent être remplis en une fois avec create() ou update().
    protected $fillable = [
        'nom_client',
        'adresse_depart',
        'adresse_livraison',
        'distance_km',
        'prix',
    ];

    protected $casts = [
        'distance_km' => 'float',
        // Garde toujours 2 décimales, car c'est un montant en euros.
        'prix' => 'decimal:2',
    ];
}
