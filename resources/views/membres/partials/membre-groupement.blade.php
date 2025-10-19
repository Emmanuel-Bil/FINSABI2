{{-- resources/views/partials/membre-groupement.blade.php --}}
<div class="personne-input mb-3 p-2 border rounded">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="text" name="nom[]" class="form-control" placeholder="Nom"
                   value="{{ old('nom.' . $index) }}">
        </div>
        <div class="col-md-3">
            <input type="text" name="prenom[]" class="form-control" placeholder="Prénom"
                   value="{{ old('prenom.' . $index) }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_naissance[]" class="form-control"
                   value="{{ old('date_naissance.' . $index) }}">
        </div>
        <div class="col-md-2">
            <input type="text" name="contact[]" class="form-control" placeholder="Contact"
                   value="{{ old('contact.' . $index) }}">
        </div>
        <div class="col-md-2">
            <input type="file" name="photo[]" class="form-control" accept="image/*">
        </div>

        <div class="col-md-3 mt-2">
            <select name="type_piece[]" class="form-control">
                <option value="">Type de pièce</option>
                <option value="CNI" {{ old('type_piece.' . $index) == 'CNI' ? 'selected' : '' }}>CNI</option>
                <option value="Passeport" {{ old('type_piece.' . $index) == 'Passeport' ? 'selected' : '' }}>Passeport</option>
                <option value="Carte d'électeur" {{ old('type_piece.' . $index) == "Carte d'électeur" ? 'selected' : '' }}>Carte d'électeur</option>
            </select>
        </div>
        <div class="col-md-3 mt-2">
            <input type="text" name="numero_piece[]" class="form-control" placeholder="N° pièce"
                   value="{{ old('numero_piece.' . $index) }}">
        </div>
        <div class="col-md-3 mt-2">
            <input type="date" name="date_emission[]" class="form-control"
                   value="{{ old('date_emission.' . $index) }}">
        </div>
        <div class="col-md-3 mt-2">
            <input type="date" name="date_expiration[]" class="form-control"
                   value="{{ old('date_expiration.' . $index) }}">
        </div>

        <div class="col-12 mt-2">
            <button type="button" class="btn btn-danger btn-sm remove-personne">❌ Supprimer</button>
        </div>
    </div>
</div>
