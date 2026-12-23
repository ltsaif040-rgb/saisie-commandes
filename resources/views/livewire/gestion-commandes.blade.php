{{-- Livewire impose un seul élément racine. --}}
<div>
    <h1 class="h3 mb-4">Saisie de commandes</h1>

    @if (session()->has('message'))
        <div class="alert alert-success" role="status">{{ session('message') }}</div>
    @endif

    {{-- .prevent empêche le navigateur de recharger la page. --}}
    <form wire:submit.prevent="enregistrer" class="card card-body mb-4" novalidate>
        <h2 class="h5 mb-3">Nouvelle commande</h2>

        <div class="row g-3">
            {{-- .defer : la valeur est envoyée seulement à l'enregistrement. --}}
            <div class="col-md-6">
                <label for="nom_client" class="form-label">Nom du client</label>
                <input type="text" id="nom_client" wire:model.defer="nom_client"
                       class="form-control @error('nom_client') is-invalid @enderror">
                @error('nom_client') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Sans .defer : la valeur part pendant la saisie, pour le prix en direct. --}}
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

            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
