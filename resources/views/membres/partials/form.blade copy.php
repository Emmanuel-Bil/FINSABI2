{{-- 📌 IDENTITÉ --}}
<x-adminlte-card title="Identité" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="nom" label="Nom" value="{{ old('nom', $membre->nom ?? '') }}" required />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="prenom" label="Prénom" value="{{ old('prenom', $membre->prenom ?? '') }}" required />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="date_naissance" type="date" label="Date de naissance" value="{{ old('date_naissance', $membre->date_naissance ?? '') }}" required />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 INFORMATIONS PERSONNELLES --}}
<x-adminlte-card title="Informations personnelles" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="lieu_naissance" label="Lieu de naissance" value="{{ old('lieu_naissance', $membre->lieu_naissance ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="parents" label="Parents (nom père/mère)" value="{{ old('parents', $membre->parents ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="profession" label="Profession" value="{{ old('profession', $membre->profession ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 CONTACT --}}
<x-adminlte-card title="Coordonnées" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="contact1" label="Contact principal" value="{{ old('contact1', $membre->contact1 ?? '') }}" required />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="contact2" label="Contact secondaire" value="{{ old('contact2', $membre->contact2 ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="email" type="email" label="Email" value="{{ old('email', $membre->email ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 PIÈCE D’IDENTITÉ --}}
<x-adminlte-card title="Pièce d'identité" theme="info" collapsible>
    <div class="row">
        <div class="col-md-3">
            <x-adminlte-select name="type_piece" label="Type de pièce">
                <option value="">--</option>
                <option value="CNI" @selected(old('type_piece', $membre->type_piece ?? '') == 'CNI')>CNI</option>
                <option value="Passeport" @selected(old('type_piece', $membre->type_piece ?? '') == 'Passeport')>Passeport</option>
            </x-adminlte-select>
        </div>
        <div class="col-md-3">
            <x-adminlte-input name="numero_piece" label="Numéro de pièce" value="{{ old('numero_piece', $membre->numero_piece ?? '') }}" />
        </div>
        <div class="col-md-3">
            <x-adminlte-input name="date_prod_piece" type="date" label="Date de délivrance" value="{{ old('date_prod_piece', $membre->date_prod_piece ?? '') }}" />
        </div>
        <div class="col-md-3">
            <x-adminlte-input name="date_expi_piece" type="date" label="Date d'expiration" value="{{ old('date_expi_piece', $membre->date_expi_piece ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 SITUATION FAMILIALE --}}
<x-adminlte-card title="Situation familiale" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-select name="situation_matrimoniale" label="Situation matrimoniale">
                <option value="">--</option>
                <option value="célibataire" @selected(old('situation_matrimoniale', $membre->situation_matrimoniale ?? '') == 'célibataire')>Célibataire</option>
                <option value="marié" @selected(old('situation_matrimoniale', $membre->situation_matrimoniale ?? '') == 'marié')>Marié</option>
                <option value="divorcé" @selected(old('situation_matrimoniale', $membre->situation_matrimoniale ?? '') == 'divorcé')>Divorcé</option>
            </x-adminlte-select>
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="nom_epoux_se" label="Nom de l'époux(se)" value="{{ old('nom_epoux_se', $membre->nom_epoux_se ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-select name="civilite" label="Civilité">
                <option value="">--</option>
                <option value="M." @selected(old('civilite', $membre->civilite ?? '') == 'M.')>M.</option>
                <option value="Mme" @selected(old('civilite', $membre->civilite ?? '') == 'Mme')>Mme</option>
                <option value="Mlle" @selected(old('civilite', $membre->civilite ?? '') == 'Mlle')>Mlle</option>
            </x-adminlte-select>
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 ADRESSE --}}
<x-adminlte-card title="Adresse et domicile" theme="info" collapsible>
    <div class="row">
        <div class="col-md-6">
            <x-adminlte-select name="quartier_id" label="Quartier">
                <option value="">--</option>
                @foreach ($quartiers as $quartier)
                    <option value="{{ $quartier->id }}" @selected(old('quartier_id', $membre->quartier_id ?? '') == $quartier->id)>{{ $quartier->nom }}</option>
                @endforeach
            </x-adminlte-select>
        </div>
        <div class="col-md-6">
            <x-adminlte-select name="compte_comptable_id" label="Compte comptable lié">
                <option value="">--</option>
                @foreach ($comptes as $compte)
                    <option value="{{ $compte->id }}" @selected(old('compte_comptable_id', $membre->compte_comptable_id ?? '') == $compte->id)>{{ $compte->numero }} - {{ $compte->intitule }}</option>
                @endforeach
            </x-adminlte-select>
        </div>
        <div class="col-md-6">
            <x-adminlte-select name="domicile_statut" label="Statut du domicile">
                <option value="">--</option>
                <option value="propriétaire" @selected(old('domicile_statut', $membre->domicile_statut ?? '') == 'propriétaire')>Propriétaire</option>
                <option value="locataire" @selected(old('domicile_statut', $membre->domicile_statut ?? '') == 'locataire')>Locataire</option>
            </x-adminlte-select>
        </div>
        <div class="col-md-6">
            <x-adminlte-input name="duree_domicile" type="number" label="Années dans le domicile" value="{{ old('duree_domicile', $membre->duree_domicile ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 HÉRITIERS --}}
<x-adminlte-card title="Héritiers" theme="info" collapsible>
    <div id="heritiers-wrapper">
        {{-- Champs dynamiques ajoutés par JS --}}
    </div>
    <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-heritier">➕ Ajouter un héritier</button>
    <input type="hidden" name="heritiers" id="heritiers-json">
</x-adminlte-card>

{{-- 📌 PHOTO --}}
<x-adminlte-card title="Photo du membre" theme="info" collapsible>
    <div class="form-group">
        <label for="photoInput">Choisissez ou glissez une photo :</label>

        <div id="drop-area" class="border border-primary rounded p-3 text-center" style="cursor:pointer;">
            <input type="file" name="photo" id="photoInput" accept="image/*" style="display: none;">
            <p class="text-muted">Cliquez ou déposez une image ici</p>
            <img id="photoPreview" src="{{ !empty($membre) && $membre->photo ? asset('storage/' . $membre->photo) : '' }}"
                 style="max-width: 150px; display: {{ !empty($membre) && $membre->photo ? 'block' : 'none' }};" class="img-thumbnail mx-auto d-block mt-2" />
            <button type="button" id="clearPreview" class="btn btn-sm btn-outline-danger mt-2" style="display: none;">❌ Supprimer la photo</button>
        </div>
    </div>
</x-adminlte-card>


@push('js')
<script>
    // Ajout des héritiers
    document.getElementById('add-heritier').addEventListener('click', () => {
        const wrapper = document.getElementById('heritiers-wrapper');
        const div = document.createElement('div');
        div.classList.add('heritier-input', 'mb-2');
        div.innerHTML = `
            <div class="input-group">
                <input type="text" class="form-control" name="heritiers_array[]" placeholder="Nom de l'héritier" />
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-heritier">❌</button>
                </div>
            </div>
        `;
        wrapper.appendChild(div);
    });

    document.addEventListener('click', e => {
        if (e.target.classList.contains('remove-heritier')) {
            e.target.closest('.heritier-input').remove();
        }
    });

    document.querySelector('form').addEventListener('submit', () => {
        const values = Array.from(document.querySelectorAll('input[name="heritiers_array[]"]'))
            .map(input => input.value.trim())
            .filter(val => val !== '');
        document.getElementById('heritiers-json').value = JSON.stringify(values);
    });

    // Zone drop & preview image
    const dropArea = document.getElementById('drop-area');
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    const clearPreviewBtn = document.getElementById('clearPreview');

    dropArea.addEventListener('click', () => photoInput.click());

    dropArea.addEventListener('dragover', e => {
        e.preventDefault();
        dropArea.classList.add('bg-light');
    });

    dropArea.addEventListener('dragleave', () => dropArea.classList.remove('bg-light'));

    dropArea.addEventListener('drop', e => {
        e.preventDefault();
        dropArea.classList.remove('bg-light');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            photoInput.files = e.dataTransfer.files;
            previewImage(file);
        }
    });

    photoInput.addEventListener('change', () => {
        const file = photoInput.files[0];
        if (file) previewImage(file);
    });

    function previewImage(file) {
        const reader = new FileReader();
        reader.onload = e => {
            photoPreview.src = e.target.result;
            photoPreview.style.display = 'block';
            clearPreviewBtn.style.display = 'inline-block';
        };
        reader.readAsDataURL(file);
    }

    clearPreviewBtn.addEventListener('click', () => {
        photoPreview.src = '';
        photoPreview.style.display = 'none';
        photoInput.value = '';
        clearPreviewBtn.style.display = 'none';
    });
</script>
@endpush
