<form action="{{ route('moraux.update', $moral->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- 📌 INFOS MORAL --}}
    <x-adminlte-card title="Informations société" theme="info" collapsible>
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-input name="raison_sociale" label="Raison sociale" value="{{ old('raison_sociale', $moral->raison_sociale) }}" required/>
            </div>
            <div class="col-md-6">
                <x-adminlte-input name="forme_juridique" label="Forme juridique" value="{{ old('forme_juridique', $moral->forme_juridique) }}" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <x-adminlte-input name="rccm" label="RCCM" value="{{ old('rccm', $moral->rccm) }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="nif" label="NIF" value="{{ old('nif', $moral->nif) }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="siege_social" label="Siège social" value="{{ old('siege_social', $moral->siege_social) }}" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <x-adminlte-input name="contact1" label="Contact principal" value="{{ old('contact1', $moral->contact1) }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="contact2" label="Contact secondaire" value="{{ old('contact2', $moral->contact2) }}" />
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="email" type="email" label="Email" value="{{ old('email', $moral->email) }}" />
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-4">
                <x-adminlte-input name="date_creation" type="date" label="Date de création" value="{{ old('date_creation', $moral->date_creation) }}" />
            </div>
        </div>
    </x-adminlte-card>

    {{-- 📌 PERSONNES LIÉES --}}
    <x-adminlte-card title="Personnes liées" theme="info" collapsible>
        <div id="personnes-wrapper">
            @foreach(old('personnes', $moral->personnes ?? []) as $i => $p)
                <div class="border rounded p-2 mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <x-adminlte-input name="personnes[{{ $i }}][nom]" label="Nom" value="{{ $p['nom'] ?? $p->nom ?? '' }}" />
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-input name="personnes[{{ $i }}][prenom]" label="Prénom" value="{{ $p['prenom'] ?? $p->prenom ?? '' }}" />
                        </div>
                        <div class="col-md-4">
                            <x-adminlte-input name="personnes[{{ $i }}][fonction]" label="Fonction" value="{{ $p['fonction'] ?? $p->fonction ?? '' }}" />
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
                            <x-adminlte-input name="personnes[{{ $i }}][date_naissance]" type="date" label="Date de naissance" value="{{ $p['date_naissance'] ?? $p->date_naissance ?? '' }}" />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-input name="personnes[{{ $i }}][contact1]" label="Contact 1" value="{{ $p['contact1'] ?? $p->contact1 ?? '' }}" />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-input name="personnes[{{ $i }}][contact2]" label="Contact 2" value="{{ $p['contact2'] ?? $p->contact2 ?? '' }}" />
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
                            <x-adminlte-input name="personnes[{{ $i }}][numero_piece]" label="Numéro de pièce" value="{{ $p['numero_piece'] ?? $p->numero_piece ?? '' }}" />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-input name="personnes[{{ $i }}][date_emission]" type="date" label="Date d’émission" value="{{ $p['date_emission'] ?? $p->date_emission ?? '' }}" />
                        </div>
                        <div class="col-md-3">
                            <x-adminlte-input name="personnes[{{ $i }}][date_expiration]" type="date" label="Date d’expiration" value="{{ $p['date_expiration'] ?? $p->date_expiration ?? '' }}" />
                        </div>
                    </div>

                    {{-- Photo --}}
                    <div class="row mt-2">
                        <div class="col-md-4">
                            <label>Photo :</label>
                            <input type="file" name="personnes[{{ $i }}][photo]" accept="image/*">
                            @if(!empty($p->photo ?? ''))
                                <img src="{{ asset('storage/' . $p->photo) }}" style="max-width:100px" class="mt-1"/>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="ajouterPersonne()">➕ Ajouter une personne</button>
    </x-adminlte-card>

    <button type="submit" class="btn btn-success">Enregistrer</button>
</form>

@push('js')
<script>
function ajouterPersonne() {
    let wrapper = document.getElementById('personnes-wrapper');
    let index = wrapper.children.length;
    wrapper.insertAdjacentHTML('beforeend', `
        <div class="border rounded p-2 mb-3">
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
            <div class="row mt-2">
                <div class="col-md-4">
                    <label>Photo :</label>
                    <input type="file" name="personnes[${index}][photo]" accept="image/*">
                </div>
            </div>
        </div>
    `);
}
</script>
@endpush
