<x-adminlte-card title="Informations Groupement" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="nom_groupement" label="Nom du groupement"
                value="{{ old('nom_groupement', $membre->nom_groupement ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="numero_enregistrement" label="Numéro d'enregistrement"
                value="{{ old('numero_enregistrement', $membre->numero_enregistrement ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="date_creation" label="Date de création" type="date"
                value="{{ old('date_creation', $membre->date_creation ?? '') }}" />
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-md-4">
            <x-adminlte-input name="contact_groupement" label="Téléphone"
                value="{{ old('contact_groupement', $membre->contact_groupement ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="email_groupement" label="E-mail"
                value="{{ old('email_groupement', $membre->email_groupement ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="adresse_geo_groupement" label="Adresse géographique"
                value="{{ old('adresse_geo_groupement', $membre->adresse_geo_groupement ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

<x-adminlte-card title="Membres du groupement" theme="info" collapsible>
    <div id="membres-groupement-wrapper">
        {{-- Réaffichage si erreur de validation --}}
        @if(old('membres_groupement'))
            @foreach(old('membres_groupement') as $i => $membreGrp)
                @include('partials.membre-groupement', ['index' => $i, 'membreGrp' => $membreGrp])
            @endforeach
        @endif
    </div>
    <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-membre-groupement">
        ➕ Ajouter un membre
    </button>
</x-adminlte-card>

@push('js')
<script>
    let membreIndex = {{ old('membres_groupement') ? count(old('membres_groupement')) : 0 }};

    function createMembreBlock(index) {
        return `
            <div class="personne-input mb-3 p-2 border rounded">
                <div class="row g-2">
                    <div class="col-md-3"><input type="text" name="membres_groupement[${index}][nom]" class="form-control" placeholder="Nom"></div>
                    <div class="col-md-3"><input type="text" name="membres_groupement[${index}][prenom]" class="form-control" placeholder="Prénom"></div>
                    <div class="col-md-2"><input type="date" name="membres_groupement[${index}][date_naissance]" class="form-control"></div>
                    <div class="col-md-2"><input type="text" name="membres_groupement[${index}][contact]" class="form-control" placeholder="Contact"></div>
                    <div class="col-md-2"><input type="file" name="membres_groupement[${index}][photo]" class="form-control" accept="image/*"></div>

                    <div class="col-md-3 mt-2">
                        <select name="membres_groupement[${index}][type_piece]" class="form-control">
                            <option value="">Type de pièce</option>
                            <option value="CNI">CNI</option>
                            <option value="Passeport">Passeport</option>
                            <option value="Carte d'électeur">Carte d'électeur</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-2"><input type="text" name="membres_groupement[${index}][numero_piece]" class="form-control" placeholder="N° pièce"></div>
                    <div class="col-md-3 mt-2"><input type="date" name="membres_groupement[${index}][date_emission]" class="form-control"></div>
                    <div class="col-md-3 mt-2"><input type="date" name="membres_groupement[${index}][date_expiration]" class="form-control"></div>

                    <div class="col-12 mt-2">
                        <button type="button" class="btn btn-danger btn-sm remove-personne">❌ Supprimer</button>
                    </div>
                </div>
            </div>
        `;
    }

    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'add-membre-groupement') {
            document.getElementById('membres-groupement-wrapper')
                .insertAdjacentHTML('beforeend', createMembreBlock(membreIndex));
            membreIndex++;
        }
        if (e.target && e.target.classList.contains('remove-personne')) {
            e.target.closest('.personne-input').remove();
        }
    });
</script>
@endpush
