<x-adminlte-card title="Informations Entreprise" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="nom_entreprise" label="Nom de l'entreprise"
                value="{{ old('nom_entreprise', $membre->nom_entreprise ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="rccm" label="RCCM"
                value="{{ old('rccm', $membre->rccm ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="annee_creation" label="Année de création" type="number" min="1900" max="2100"
                value="{{ old('annee_creation', $membre->annee_creation ?? '') }}" />
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-4">
            <x-adminlte-input name="contact_entreprise" label="Contact"
                value="{{ old('contact_entreprise', $membre->contact_entreprise ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="email_entreprise" label="E-mail"
                value="{{ old('email_entreprise', $membre->email_entreprise ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="adresse_geo" label="Adresse géographique"
                value="{{ old('adresse_geo', $membre->adresse_geo ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

<x-adminlte-card title="Personnes liées à l'entreprise" theme="info" collapsible>
    <div id="personnes-liees-wrapper">
        @php
            $personnes = old('nom', isset($membre->personnes) ? $membre->personnes->pluck('nom')->toArray() : []);
        @endphp

        @foreach ($personnes as $index => $nom)
            <div class="personne-input mb-3 p-2 border rounded">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="nom[]" class="form-control" placeholder="Nom"
                               value="{{ old('nom.' . $index, $nom) }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="prenom[]" class="form-control" placeholder="Prénom"
                               value="{{ old('prenom.' . $index, $membre->personnes[$index]->prenom ?? '') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_naissance[]" class="form-control"
                               value="{{ old('date_naissance.' . $index, $membre->personnes[$index]->date_naissance ?? '') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="contact[]" class="form-control" placeholder="Contact"
                               value="{{ old('contact.' . $index, $membre->personnes[$index]->contact ?? '') }}">
                    </div>
                    <div class="col-md-2">
                        <input type="file" name="photo[]" class="form-control" accept="image/*">
                    </div>

                    <div class="col-md-3 mt-2">
                        <select name="type_piece[]" class="form-control">
                            <option value="">Type de pièce</option>
                            @foreach (['CNI', 'Passeport', "Carte d'électeur"] as $type)
                                <option value="{{ $type }}"
                                    {{ old('type_piece.' . $index, $membre->personnes[$index]->type_piece ?? '') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mt-2">
                        <input type="text" name="numero_piece[]" class="form-control" placeholder="N° pièce"
                               value="{{ old('numero_piece.' . $index, $membre->personnes[$index]->numero_piece ?? '') }}">
                    </div>
                    <div class="col-md-3 mt-2">
                        <input type="date" name="date_emission[]" class="form-control"
                               value="{{ old('date_emission.' . $index, $membre->personnes[$index]->date_emission ?? '') }}">
                    </div>
                    <div class="col-md-3 mt-2">
                        <input type="date" name="date_expiration[]" class="form-control"
                               value="{{ old('date_expiration.' . $index, $membre->personnes[$index]->date_expiration ?? '') }}">
                    </div>

                    <div class="col-12 mt-2">
                        <button type="button" class="btn btn-danger btn-sm remove-personne">❌ Supprimer</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-personne-liee">
        ➕ Ajouter une personne
    </button>
</x-adminlte-card>
