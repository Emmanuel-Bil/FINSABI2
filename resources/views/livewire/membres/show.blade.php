<div>
    <x-adminlte-card title="Détails du Membre" icon="fas fa-user" theme="primary">

        <div class="row mb-4">
            <div class="col-md-3 text-center">
                @if ($membre->photo)
                    <img src="{{ asset('storage/' . $membre->photo) }}" class="img-fluid rounded-circle" width="120">
                @else
                    <span class="text-muted">Aucune photo</span>
                @endif
            </div>
            <div class="col-md-9">
                <h4>{{ $membre->nom }} {{ $membre->prenom }}</h4>
                <p><strong>Né(e) le :</strong> {{ $membre->date_naissance }} à {{ $membre->lieu_naissance }}</p>
                <p><strong>Contacts :</strong> {{ $membre->contact1 }} {{ $membre->contact2 ? ' / ' . $membre->contact2 : '' }}</p>
                <p><strong>Email :</strong> {{ $membre->email ?? 'Non renseigné' }}</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h5>Informations administratives</h5>
                <p><strong>Type de pièce :</strong> {{ $membre->type_piece ?? '-' }}</p>
                <p><strong>Numéro :</strong> {{ $membre->numero_piece ?? '-' }}</p>
                <p><strong>Produit le :</strong> {{ $membre->date_prod_piece ?? '-' }}</p>
                <p><strong>Expire le :</strong> {{ $membre->date_expi_piece ?? '-' }}</p>
            </div>
            <div class="col-md-6">
                <h5>Localisation & Comptabilité</h5>
                <p><strong>Quartier :</strong> {{ $membre->quartier?->nom ?? '-' }}</p>
                <p><strong>Compte comptable :</strong> {{ $membre->compteComptable?->code }} - {{ $membre->compteComptable?->libelle }}</p>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <h5>Parents</h5>
                <p>{{ $membre->parents ?? 'Non renseigné' }}</p>
            </div>
            <div class="col-md-6">
                <h5>Ayants droit</h5>
                <p>{{ $membre->ayants_droit ?? 'Non renseigné' }}</p>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('membre.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>
        </div>
    </x-adminlte-card>
</div>
