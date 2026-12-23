<?php

use App\Http\Livewire\GestionCommandes;
use Illuminate\Support\Facades\Route;

// Toute l'application tient dans ce composant Livewire.
Route::get('/', GestionCommandes::class);
