<?php

use App\Http\Livewire\GestionCommandes;
use Illuminate\Support\Facades\Route;

// Il n'y a qu'une page, gérée par ce composant Livewire.
Route::get('/', GestionCommandes::class);
