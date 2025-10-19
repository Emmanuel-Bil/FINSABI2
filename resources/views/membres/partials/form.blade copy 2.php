{{-- 📌 TYPE DE MEMBRE --}}
<x-adminlte-card title="Type de membre" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-select name="type" id="membreType" label="Type" required>
                <option value="">--</option>
                <option value="physique" @selected(old('type', $membre->type ?? '') == 'physique')>Physique</option>
                <option value="moral" @selected(old('type', $membre->type ?? '') == 'moral')>Moral</option>
                <option value="groupement" @selected(old('type', $membre->type ?? '') == 'groupement')>Groupement</option>
            </x-adminlte-select>
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 FORMULAIRE PHYSIQUE --}}
<div id="form-physique" class="type-form">
    @include('membres.partials.form-physique')
</div>

{{-- 📌 FORMULAIRE MORAL --}}
<div id="form-moral" class="type-form" style="display:none;">
    <x-adminlte-card title="Informations Entreprise" theme="info" collapsible>
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-input name="nom_entreprise" label="Nom de l'entreprise" value="{{ old('nom_entreprise', $membre->nom_entreprise ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="rccm" label="RCCM" value="{{ old('rccm', $membre->rccm ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="annee_creation" label="Année de création" type="number" min="1900" max="2100" value="{{ old('annee_creation', $membre->annee_creation ?? '') }}" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <x-adminlte-input name="contact_entreprise" label="Contact" value="{{ old('contact_entreprise', $membre->contact_entreprise ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="email_entreprise" label="E-mail" value="{{ old('email_entreprise', $membre->email_entreprise ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="adresse_geo" label="Adresse géographique" value="{{ old('adresse_geo', $membre->adresse_geo ?? '') }}" />
            </div>
        </div>
    </x-adminlte-card>

    <x-adminlte-card title="Personnes liées à l'entreprise" theme="info" collapsible>
        <div id="personnes-liees-wrapper"></div>
        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-personne-liee">➕ Ajouter une personne</button>
    </x-adminlte-card>
</div>

{{-- 📌 FORMULAIRE GROUPEMENT --}}
<div id="form-groupement" class="type-form" style="display:none;">
    <x-adminlte-card title="Informations Groupement" theme="info" collapsible>
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-input name="nom_groupement" label="Nom du groupement" value="{{ old('nom_groupement', $membre->nom_groupement ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="numero_enregistrement" label="Numéro d'enregistrement" value="{{ old('numero_enregistrement', $membre->numero_enregistrement ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="date_creation" label="Date de création" type="date" value="{{ old('date_creation', $membre->date_creation ?? '') }}" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <x-adminlte-input name="contact_groupement" label="Téléphone" value="{{ old('contact_groupement', $membre->contact_groupement ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="email_groupement" label="E-mail" value="{{ old('email_groupement', $membre->email_groupement ?? '') }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="adresse_geo_groupement" label="Adresse géographique" value="{{ old('adresse_geo_groupement', $membre->adresse_geo_groupement ?? '') }}" />
            </div>
        </div>
    </x-adminlte-card>

    <x-adminlte-card title="Membres du groupement" theme="info" collapsible>
        <div id="membres-groupement-wrapper"></div>
        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-membre-groupement">➕ Ajouter un membre</button>
    </x-adminlte-card>
</div>

@push('js')
<script>
    // 📌 Gestion affichage formulaires selon type
    function toggleForms() {
        const type = document.getElementById('membreType').value;
        document.querySelectorAll('.type-form').forEach(el => el.style.display = 'none');
        if (type === 'physique') document.getElementById('form-physique').style.display = 'block';
        if (type === 'moral') document.getElementById('form-moral').style.display = 'block';
        if (type === 'groupement') document.getElementById('form-groupement').style.display = 'block';
    }
    document.getElementById('membreType').addEventListener('change', toggleForms);
    toggleForms();

    // 📌 Fonction générant un bloc personne avec type de pièce
    function createPersonneBlock() {
        return `
            <div class="personne-input mb-3 p-2 border rounded">
                <div class="row g-2">
                    <div class="col-md-3"><input type="text" class="form-control" placeholder="Nom"></div>
                    <div class="col-md-3"><input type="text" class="form-control" placeholder="Prénom"></div>
                    <div class="col-md-2"><input type="date" class="form-control" placeholder="Date naissance"></div>
                    <div class="col-md-2"><input type="text" class="form-control" placeholder="Contact"></div>
                    <div class="col-md-2"><input type="file" class="form-control" accept="image/*"></div>

                    <div class="col-md-3 mt-2">
                        <select class="form-control">
                            <option value="">Type de pièce</option>
                            <option value="CNI">CNI</option>
                            <option value="Passeport">Passeport</option>
                            <option value="Carte d'électeur">Carte d'électeur</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-2"><input type="text" class="form-control" placeholder="N° pièce"></div>
                    <div class="col-md-3 mt-2"><input type="date" class="form-control" placeholder="Date émission"></div>
                    <div class="col-md-3 mt-2"><input type="date" class="form-control" placeholder="Date expiration"></div>

                    <div class="col-12 mt-2">
                        <button type="button" class="btn btn-danger btn-sm remove-personne">❌ Supprimer</button>
                    </div>
                </div>
            </div>
        `;
    }

    // 📌 Ajout Personne liée (Moral)
    document.getElementById('add-personne-liee').addEventListener('click', () => {
        document.getElementById('personnes-liees-wrapper').insertAdjacentHTML('beforeend', createPersonneBlock());
    });

    // 📌 Ajout Membre groupement
    document.getElementById('add-membre-groupement').addEventListener('click', () => {
        document.getElementById('membres-groupement-wrapper').insertAdjacentHTML('beforeend', createPersonneBlock());
    });

    // 📌 Suppression dynamique
    document.addEventListener('click', e => {
        if (e.target.classList.contains('remove-personne')) {
            e.target.closest('.personne-input').remove();
        }
    });
</script>
@endpush
