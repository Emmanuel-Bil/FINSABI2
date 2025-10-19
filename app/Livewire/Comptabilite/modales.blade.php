@foreach($classes as $classe)
    {{-- Modale d'ajout de catégorie --}}
    <div class="modal fade" id="modalAddCategorie{{ $classe->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <input type="hidden" name="classe_id" value="{{ $classe->id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ajouter une catégorie à {{ $classe->code }}</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input name="code" class="form-control mb-2" placeholder="Code" required>
                        <input name="intitule" class="form-control" placeholder="Intitulé" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Modale modification classe --}}
    <div class="modal fade" id="modalEditClasse{{ $classe->id }}" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form method="POST" action="{{ route('classes.update', $classe->id) }}">
                @csrf @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier la classe</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input name="code" class="form-control mb-2" value="{{ $classe->code }}" required>
                        <input name="intitule" class="form-control" value="{{ $classe->intitule }}" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning">Modifier</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @foreach($classe->categories as $categorie)
        {{-- Modale ajout sous-cat --}}
        <div class="modal fade" id="modalAddSousCategorie{{ $categorie->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <form method="POST" action="{{ route('sous-categories.store') }}">
                    @csrf
                    <input type="hidden" name="categorie_id" value="{{ $categorie->id }}">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Ajouter une sous-catégorie</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <input name="code" class="form-control mb-2" placeholder="Code" required>
                            <input name="intitule" class="form-control" placeholder="Intitulé" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Ajouter</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modale modif catégorie --}}
        <div class="modal fade" id="modalEditCategorie{{ $categorie->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <form method="POST" action="{{ route('categories.update', $categorie->id) }}">
                    @csrf @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Modifier catégorie</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <input name="code" class="form-control mb-2" value="{{ $categorie->code }}" required>
                            <input name="intitule" class="form-control" value="{{ $categorie->intitule }}" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-warning">Modifier</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @foreach($categorie->sousCategories as $sousCat)
            {{-- Modale ajout compte --}}
            <div class="modal fade" id="modalAddCompte{{ $sousCat->id }}" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form method="POST" action="{{ route('comptes.store') }}">
                        @csrf
                        <input type="hidden" name="sous_categorie_id" value="{{ $sousCat->id }}">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Ajouter un compte</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input name="numero" class="form-control mb-2" placeholder="Numéro" required>
                                <input name="libelle" class="form-control" placeholder="Libellé" required>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Ajouter</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modale modif sous-cat --}}
            <div class="modal fade" id="modalEditSousCategorie{{ $sousCat->id }}" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form method="POST" action="{{ route('sous-categories.update', $sousCat->id) }}">
                        @csrf @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Modifier sous-catégorie</h5>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <input name="code" class="form-control mb-2" value="{{ $sousCat->code }}" required>
                                <input name="intitule" class="form-control" value="{{ $sousCat->intitule }}" required>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-warning">Modifier</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @foreach($sousCat->comptes as $compte)
                {{-- Modale modif compte --}}
                <div class="modal fade" id="modalEditCompte{{ $compte->id }}" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <form method="POST" action="{{ route('comptes.update', $compte->id) }}">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Modifier compte</h5>
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input name="numero" class="form-control mb-2" value="{{ $compte->numero }}" required>
                                    <input name="libelle" class="form-control" value="{{ $compte->libelle }}" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-warning">Modifier</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach
        @endforeach
    @endforeach
@endforeach

{{-- Modale d'ajout de classe (en dehors des boucles) --}}
<div class="modal fade" id="modalAddClasse" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('classes.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une classe comptable</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input name="code" class="form-control mb-2" placeholder="Code" required>
                    <input name="intitule" class="form-control" placeholder="Intitulé" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                </div>
            </div>
        </form>
    </div>
</div>
