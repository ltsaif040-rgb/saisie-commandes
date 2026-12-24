<?php

namespace App\Http\Livewire;

use App\Models\Commande;
use App\Services\CalculateurPrix;
use Livewire\Component;

class GestionCommandes extends Component
{
    // Les champs du formulaire. Je ne mets pas le prix ici, sinon
    // on pourrait le modifier depuis le navigateur.
    public $nom_client = '';
    public $adresse_depart = '';
    public $adresse_livraison = '';
    public $distance_km = '';

    // Contient l'id de la commande qu'on modifie, ou null si on en crée une.
    public $commandeId = null;

    protected $rules = [
        'nom_client' => 'required|string|max:255',
        'adresse_depart' => 'required|string|max:255',
        'adresse_livraison' => 'required|string|max:255',
        // La colonne en base a 2 décimales, donc on n'en accepte pas plus.
        'distance_km' => 'required|numeric|gt:0|decimal:0,2',
    ];

    protected $messages = [
        'nom_client.required' => 'Le nom du client est obligatoire.',
        'adresse_depart.required' => "L'adresse de départ est obligatoire.",
        'adresse_livraison.required' => "L'adresse de livraison est obligatoire.",
        'distance_km.required' => 'La distance est obligatoire.',
        'distance_km.numeric' => 'La distance doit être un nombre.',
        'distance_km.gt' => 'La distance doit être supérieure à 0.',
        'distance_km.decimal' => 'La distance doit avoir 2 décimales au maximum.',
        '*.string' => 'Ce champ doit être un texte.',
        '*.max' => 'Ce champ ne doit pas dépasser 255 caractères.',
    ];

    // Donne $this->prix dans la vue, pour l'affichage pendant la saisie.
    public function getPrixProperty()
    {
        if (! is_numeric($this->distance_km) || $this->distance_km <= 0) {
            return null;
        }

        return (new CalculateurPrix())->calculer($this->distance_km);
    }

    public function enregistrer()
    {
        $donnees = $this->validate();

        // On recalcule le prix ici avec la distance qui vient d'être validée.
        $donnees['prix'] = (new CalculateurPrix())->calculer($donnees['distance_km']);

        if ($this->commandeId) {
            Commande::findOrFail($this->commandeId)->update($donnees);
            session()->flash('message', 'Commande modifiée.');
        } else {
            Commande::create($donnees);
            session()->flash('message', 'Commande enregistrée.');
        }

        $this->reset();
    }

    public function modifier($id)
    {
        $commande = Commande::findOrFail($id);

        $this->commandeId = $commande->id;
        $this->nom_client = $commande->nom_client;
        $this->adresse_depart = $commande->adresse_depart;
        $this->adresse_livraison = $commande->adresse_livraison;
        $this->distance_km = $commande->distance_km;

        // Sinon les erreurs de la saisie d'avant restent affichées.
        $this->resetValidation();
    }

    public function annuler()
    {
        $this->reset();
        $this->resetValidation();
    }

    public function supprimer($id)
    {
        Commande::findOrFail($id)->delete();

        // Si cette commande était ouverte dans le formulaire, on le vide.
        if ($this->commandeId == $id) {
            $this->annuler();
        }

        session()->flash('message', 'Commande supprimée.');
    }

    public function render()
    {
        return view('livewire.gestion-commandes', [
            // Tri par id, car deux commandes peuvent avoir la même date de création.
            'commandes' => Commande::latest('id')->get(),
        ]);
    }
}
