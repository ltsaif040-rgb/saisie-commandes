{{-- Livewire veut une seule balise autour de tout le composant. --}}
<div>
    <h1 class="h3 mb-4">Saisie de commandes</h1>

    @if (session()->has('message'))
        <div class="alert alert-success" role="status">{{ session('message') }}</div>
    @endif

    {{-- .prevent évite de recharger la page à l'envoi. --}}
    <form wire:submit.prevent="enregistrer" class="card card-body mb-4" novalidate>
        <h2 class="h5 mb-3">{{ $commandeId ? 'Modifier la commande' : 'Nouvelle commande' }}</h2>

        <div class="row g-3">
            {{-- Avec .defer, la valeur part au serveur quand on enregistre. --}}
            <div class="col-md-6">
                <label for="nom_client" class="form-label">Nom du client</label>
                <input type="text" id="nom_client" wire:model.defer="nom_client"
                       class="form-control @error('nom_client') is-invalid @enderror">
                @error('nom_client') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Pas de .defer ici, il faut la distance tout de suite pour afficher le prix. --}}
            <div class="col-md-6">
                <label for="distance_km" class="form-label">Distance (km)</label>
                <input type="number" id="distance_km" wire:model="distance_km" min="0.01" step="0.01"
                       class="form-control @error('distance_km') is-invalid @enderror">
                @error('distance_km') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="adresse_depart" class="form-label">Adresse de départ</label>
                <input type="text" id="adresse_depart" wire:model.defer="adresse_depart"
                       class="form-control @error('adresse_depart') is-invalid @enderror">
                @error('adresse_depart') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label for="adresse_livraison" class="form-label">Adresse de livraison</label>
                <input type="text" id="adresse_livraison" wire:model.defer="adresse_livraison"
                       class="form-control @error('adresse_livraison') is-invalid @enderror">
                @error('adresse_livraison') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                Prix :
                <strong>
                    {{ $this->prix === null ? '—' : number_format($this->prix, 2, ',', ' ') . ' €' }}
                </strong>
            </div>

            <div>
                @if ($commandeId)
                    <button type="button" wire:click="annuler" class="btn btn-outline-secondary">Annuler</button>
                @endif
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </form>

    <h2 class="h5 mb-3">Commandes</h2>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Départ</th>
                    <th>Livraison</th>
                    <th class="text-end">Distance</th>
                    <th class="text-end">Prix</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($commandes as $commande)
                    {{-- Sans wire:key, Livewire peut mélanger les lignes après une suppression. --}}
                    <tr wire:key="commande-{{ $commande->id }}">
                        <td>{{ $commande->nom_client }}</td>
                        <td>{{ $commande->adresse_depart }}</td>
                        <td>{{ $commande->adresse_livraison }}</td>
                        <td class="text-end text-nowrap">{{ number_format($commande->distance_km, 2, ',', ' ') }} km</td>
                        <td class="text-end text-nowrap">{{ number_format($commande->prix, 2, ',', ' ') }} €</td>
                        <td class="text-end text-nowrap">
                            <button type="button" wire:click="modifier({{ $commande->id }})"
                                    class="btn btn-sm btn-outline-primary">Modifier</button>
                            {{-- Si on clique sur Annuler, le clic n'arrive pas jusqu'à Livewire. --}}
                            <button type="button" wire:click="supprimer({{ $commande->id }})"
                                    onclick="confirm('Supprimer cette commande ?') || event.stopImmediatePropagation()"
                                    class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucune commande pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
