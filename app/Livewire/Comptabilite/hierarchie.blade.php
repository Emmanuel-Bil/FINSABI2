@foreach($classes as $classe)
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <strong>{{ $classe->code }} - {{ $classe->intitule }}</strong>
            <div class="float-right">
                <button class="btn btn-sm btn-light" data-toggle="modal" data-target="#modalEditClasse{{ $classe->id }}">Modifier</button>
                <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#modalAddCategorie{{ $classe->id }}">+ Catégorie</button>
            </div>
        </div>

        <div class="card-body">
            @if($classe->categories->isEmpty())
                <p class="text-muted ml-3">Aucune catégorie pour cette classe.</p>
            @else
                @foreach($classe->categories as $categorie)
                    <div class="ml-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $categorie->code }} - {{ $categorie->intitule }}</strong>
                            </div>
                            <div>
                                <button class="btn btn-sm btn-light" data-toggle="modal" data-target="#modalEditCategorie{{ $categorie->id }}">Modifier</button>
                                <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#modalAddSousCategorie{{ $categorie->id }}">+ Sous-Catégorie</button>
                            </div>
                        </div>

                        @if($categorie->sousCategories->isEmpty())
                            <p class="text-muted ml-4">Aucune sous-catégorie</p>
                        @else
                            @foreach($categorie->sousCategories as $sousCat)
                                <div class="ml-4 mb-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            → <strong>{{ $sousCat->code }} - {{ $sousCat->intitule }}</strong>
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-light" data-toggle="modal" data-target="#modalEditSousCategorie{{ $sousCat->id }}">Modifier</button>
                                            <button class="btn btn-sm btn-outline-secondary" data-toggle="modal" data-target="#modalAddCompte{{ $sousCat->id }}">+ Compte</button>
                                        </div>
                                    </div>

                                    @if($sousCat->comptes->isEmpty())
                                        <p class="text-muted ml-4">Aucun compte</p>
                                    @else
                                        @foreach($sousCat->comptes as $compte)
                                            <div class="ml-5">
                                                ▪︎ {{ $compte->numero }} - {{ $compte->libelle }}
                                                <button class="btn btn-sm btn-light" data-toggle="modal" data-target="#modalEditCompte{{ $compte->id }}">Modifier</button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endforeach
