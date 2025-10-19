{{-- 📌 IDENTITÉ --}}
<x-adminlte-card title="Identité" theme="info" collapsible>
    <div class="row">
        {{-- Nom --}}
        <div class="col-md-4">
            <x-adminlte-input 
                name="nom" 
                label="Nom" 
                value="{{ is_array(old('nom')) ? old('nom')[0] ?? '' : old('nom', $membre->nom ?? '') }}" 
                required 
            />
        </div>

        {{-- Prénom --}}
        <div class="col-md-4">
            <x-adminlte-input 
                name="prenom" 
                label="Prénom" 
                value="{{ is_array(old('prenom')) ? old('prenom')[0] ?? '' : old('prenom', $membre->prenom ?? '') }}" 
            />
        </div>

        {{-- Date de naissance --}}
        <div class="col-md-4">
            <x-adminlte-input 
                name="date_naissance" 
                type="date" 
                label="Date de naissance" 
                value="{{ is_array(old('date_naissance')) ? old('date_naissance')[0] ?? '' : old('date_naissance', $membre->date_naissance ?? '') }}" 
            />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 INFORMATIONS PERSONNELLES --}}
<x-adminlte-card title="Informations personnelles" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="lieu_naissance" label="Lieu de naissance" 
                value="{{ is_array(old('lieu_naissance')) ? old('lieu_naissance')[0] ?? '' : old('lieu_naissance', $membre->lieu_naissance ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="parents" label="Parents (nom père/mère)" 
                value="{{ is_array(old('parents')) ? old('parents')[0] ?? '' : old('parents', $membre->parents ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="profession" label="Profession" 
                value="{{ is_array(old('profession')) ? old('profession')[0] ?? '' : old('profession', $membre->profession ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>

{{-- 📌 CONTACT --}}
<x-adminlte-card title="Coordonnées" theme="info" collapsible>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-input name="contact1" label="Contact principal" 
                value="{{ is_array(old('contact1')) ? old('contact1')[0] ?? '' : old('contact1', $membre->contact1 ?? '') }}" required />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="contact2" label="Contact secondaire" 
                value="{{ is_array(old('contact2')) ? old('contact2')[0] ?? '' : old('contact2', $membre->contact2 ?? '') }}" />
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="email" type="email" label="Email" 
                value="{{ is_array(old('email')) ? old('email')[0] ?? '' : old('email', $membre->email ?? '') }}" />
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
            <x-adminlte-input name="numero_piece" label="Numéro de pièce" 
                value="{{ is_array(old('numero_piece')) ? old('numero_piece')[0] ?? '' : old('numero_piece', $membre->numero_piece ?? '') }}" />
        </div>
        <div class="col-md-3">
            <x-adminlte-input name="date_prod_piece" type="date" label="Date de délivrance" 
                value="{{ is_array(old('date_prod_piece')) ? old('date_prod_piece')[0] ?? '' : old('date_prod_piece', $membre->date_prod_piece ?? '') }}" />
        </div>
        <div class="col-md-3">
            <x-adminlte-input name="date_expi_piece" type="date" label="Date d'expiration" 
                value="{{ is_array(old('date_expi_piece')) ? old('date_expi_piece')[0] ?? '' : old('date_expi_piece', $membre->date_expi_piece ?? '') }}" />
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
            <x-adminlte-input name="nom_epoux_se" label="Nom de l'époux(se)" 
                value="{{ is_array(old('nom_epoux_se')) ? old('nom_epoux_se')[0] ?? '' : old('nom_epoux_se', $membre->nom_epoux_se ?? '') }}" />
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
            <x-adminlte-input name="duree_domicile" type="number" label="Années dans le domicile" 
                value="{{ is_array(old('duree_domicile')) ? old('duree_domicile')[0] ?? '' : old('duree_domicile', $membre->duree_domicile ?? '') }}" />
        </div>
    </div>
</x-adminlte-card>
