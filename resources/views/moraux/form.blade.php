{{-- 📌 IDENTITÉ DE L’ENTREPRISE --}}
<x-adminlte-card title="Identité de l’entreprise" theme="info" collapsible>
    <div class="row">
        <div class="col-md-6">
            <x-adminlte-input name="raison_sociale" label="Raison sociale" 
                value="{{ old('raison_sociale', $moral->raison_sociale ?? '') }}" required />
        </div>
        <div class="col-md-6">
            <x-adminlte-input name="forme_juridique" label="Forme juridique" 
                value="{{ old('forme_juridique', $moral->forme_juridique ?? '') }}" />
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="rccm" label="RCCM" 
                value="{{ old('rccm', $moral->rccm ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="nif" label="NIF" 
                value="{{ old('nif', $moral->nif ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="date_creation" type="date" label="Date de création" 
                value="{{ old('date_creation', $moral->date_creation ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 COORDONNÉES --}}
<x-adminlte-card title="Coordonnées" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="siege_social" label="Siège social" 
                value="{{ old('siege_social', $moral->siege_social ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="contact1" label="Contact principal" 
                value="{{ old('contact1', $moral->contact1 ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="contact2" label="Contact secondaire" 
                value="{{ old('contact2', $moral->contact2 ?? '') }}" />
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <x-adminlte-input name="email" type="email" label="Email" 
                value="{{ old('email', $moral->email ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 PERSONNES LIÉES --}}
<x-adminlte-card title="Personnes liées" theme="info" collapsible>
    <div id="personnes-wrapper">
        @php $personnes = old('personnes', $moral->personnes ?? []); @endphp
        @foreach($personnes as $i => $p)
            <div class="border rounded p-2 mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-input name="personnes[{{ $i }}][nom]" label="Nom"
                            value="{{ $p['nom'] ?? $p->nom ?? '' }}" />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="personnes[{{ $i }}][prenom]" label="Prénom"
                            value="{{ $p['prenom'] ?? $p->prenom ?? '' }}" />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="personnes[{{ $i }}][fonction]" label="Fonction"
                            value="{{ $p['fonction'] ?? $p->fonction ?? '' }}" />
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-3">
                        <x-adminlte-select name="personnes[{{ $i }}][sexe]" label="Sexe">
                            <option value="">--</option>
                            <option value="M" @selected(($p['sexe'] ?? $p->sexe ?? '') == 'M')>Homme</option>
                            <option value="F" @selected(($p['sexe'] ?? $p->sexe ?? '') == 'F')>Femme</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-input name="personnes[{{ $i }}][date_naissance]" type="date" 
                            label="Date de naissance"
                            value="{{ $p['date_naissance'] ?? $p->date_naissance ?? '' }}" />
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-input name="personnes[{{ $i }}][contact1]" label="Contact 1"
                            value="{{ $p['contact1'] ?? $p->contact1 ?? '' }}" />
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-input name="personnes[{{ $i }}][contact2]" label="Contact 2"
                            value="{{ $p['contact2'] ?? $p->contact2 ?? '' }}" />
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-3">
                        <x-adminlte-select name="personnes[{{ $i }}][type_piece]" label="Type de pièce">
                            <option value="">--</option>
                            <option value="CNI" @selected(($p['type_piece'] ?? $p->type_piece ?? '') == 'CNI')>CNI</option>
                            <option value="Passeport" @selected(($p['type_piece'] ?? $p->type_piece ?? '') == 'Passeport')>Passeport</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-input name="personnes[{{ $i }}][numero_piece]" label="Numéro de pièce"
                            value="{{ $p['numero_piece'] ?? $p->numero_piece ?? '' }}" />
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-input name="personnes[{{ $i }}][date_emission]" type="date" label="Date d’émission"
                            value="{{ $p['date_emission'] ?? $p->date_emission ?? '' }}" />
                    </div>
                    <div class="col-md-3">
                        <x-adminlte-input name="personnes[{{ $i }}][date_expiration]" type="date" label="Date d’expiration"
                            value="{{ $p['date_expiration'] ?? $p->date_expiration ?? '' }}" />
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="ajouterPersonne()">➕ Ajouter une personne</button>
</x-adminlte-card>

@push('js')
<script>
function ajouterPersonne() {
    let wrapper = document.getElementById('personnes-wrapper');
    let index = wrapper.children.length;

    wrapper.insertAdjacentHTML('beforeend', `
        <div class="border rounded p-3 mb-3 bg-light">
            <button type="button" class="btn btn-sm btn-danger mb-2 float-right" onclick="this.closest('.border').remove()">❌ Supprimer</button>
            
            {{-- 📌 Identité --}}
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-input name="personnes[${index}][nom]" label="Nom" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input name="personnes[${index}][prenom]" label="Prénom" />
                </div>
                <div class="col-md-4">
                    <x-adminlte-input name="personnes[${index}][fonction]" label="Fonction" />
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-md-3">
                    <x-adminlte-select name="personnes[${index}][sexe]" label="Sexe">
                        <option value="">--</option>
                        <option value="M">Homme</option>
                        <option value="F">Femme</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input name="personnes[${index}][date_naissance]" type="date" label="Date de naissance" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input name="personnes[${index}][contact1]" label="Contact 1" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input name="personnes[${index}][contact2]" label="Contact 2" />
                </div>
            </div>

            {{-- 📌 Pièce d’identité --}}
            <div class="row mt-2">
                <div class="col-md-3">
                    <x-adminlte-select name="personnes[${index}][type_piece]" label="Type de pièce">
                        <option value="">--</option>
                        <option value="CNI">CNI</option>
                        <option value="Passeport">Passeport</option>
                    </x-adminlte-select>
                </div>
                <div class="col-md-3">
                    <x-adminlte-input name="personnes[${index}][numero_piece]" label="Numéro de pièce" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input name="personnes[${index}][date_emission]" type="date" label="Date d’émission" />
                </div>
                <div class="col-md-3">
                    <x-adminlte-input name="personnes[${index}][date_expiration]" type="date" label="Date d’expiration" />
                </div>
            </div>

            {{-- 📌 Photo --}}
            <div class="row mt-3">
                <div class="col-md-12">
                    <label>Photo</label>
                    <div class="border border-primary rounded p-3 text-center drop-area" style="cursor:pointer;">
                        <input type="file" name="personnes[${index}][photo]" accept="image/*" class="d-none photo-input">
                        <p class="text-muted">Cliquez ou déposez une image ici</p>
                        <img src="" class="img-thumbnail mx-auto d-block mt-2 photo-preview" style="max-width: 150px; display:none;" />
                        <button type="button" class="btn btn-sm btn-outline-danger mt-2 clear-preview" style="display:none;">❌ Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    `);

    // Ajout des events pour la photo (preview + clear)
    initPhotoPreview(wrapper.lastElementChild);
}

function initPhotoPreview(container) {
    const dropArea = container.querySelector('.drop-area');
    const photoInput = container.querySelector('.photo-input');
    const photoPreview = container.querySelector('.photo-preview');
    const clearBtn = container.querySelector('.clear-preview');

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
            previewImage(file, photoPreview, clearBtn);
        }
    });

    photoInput.addEventListener('change', () => {
        const file = photoInput.files[0];
        if (file) previewImage(file, photoPreview, clearBtn);
    });

    clearBtn.addEventListener('click', () => {
        photoPreview.src = '';
        photoPreview.style.display = 'none';
        photoInput.value = '';
        clearBtn.style.display = 'none';
    });
}

function previewImage(file, preview, clearBtn) {
    const reader = new FileReader();
    reader.onload = e => {
        preview.src = e.target.result;
        preview.style.display = 'block';
        clearBtn.style.display = 'inline-block';
    };
    reader.readAsDataURL(file);
}
</script>

@endpush
