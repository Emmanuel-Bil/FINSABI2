@extends('adminlte::page')

@section('title', 'Ajouter un Membre')

@section('content_header')
    <h1 class="text-success">Ajouter un Membre</h1>
@stop

@section('content')
    <form action="{{ route('membres.store') }}" method="POST" enctype="multipart/form-data" id="membreForm">
        @csrf

        {{-- Sélecteur type membre --}}
        <div class="mb-3">
            <label for="membreType">Type de membre</label>
            <select id="membreType" name="type" class="form-control">
                <option value="physique">Physique</option>
                <option value="moral">Moral</option>
                <option value="groupement">Groupement</option>
            </select>
        </div>

        {{-- Formulaires partiels --}}
        <div id="form-physique" class="type-form">@include('membres.partials.form-physique')</div>
        <div id="form-moral" class="type-form">@include('membres.partials.form-moral')</div>
        <div id="form-groupement" class="type-form">@include('membres.partials.form-groupement')</div>

        <button type="submit" class="btn btn-success">✅ Enregistrer</button>
    </form>
@endsection

@push('js')
<script>
    function toggleForms() {
        const type = document.getElementById('membreType').value;

        // Masquer et désactiver tous les formulaires
        document.querySelectorAll('.type-form').forEach(el => {
            el.style.display = 'none';
            el.querySelectorAll('input, select, textarea').forEach(input => {
                input.disabled = true;
            });
        });

        // Afficher et activer uniquement celui sélectionné
        const activeForm = document.getElementById(`form-${type}`);
        if (activeForm) {
            activeForm.style.display = 'block';
            activeForm.querySelectorAll('input, select, textarea').forEach(input => {
                input.disabled = false;
            });
        }
    }

    // Gestion des blocs dynamiques (ajout/suppression)
    function createPersonneBlock() {
        return `
            <div class="personne-input mb-3 p-2 border rounded">
                <div class="row g-2">
                    <div class="col-md-3"><input type="text" name="nom[]" class="form-control" placeholder="Nom"></div>
                    <div class="col-md-3"><input type="text" name="prenom[]" class="form-control" placeholder="Prénom"></div>
                    <div class="col-md-2"><input type="date" name="date_naissance[]" class="form-control"></div>
                    <div class="col-md-2"><input type="text" name="contact[]" class="form-control" placeholder="Contact"></div>
                    <div class="col-md-2"><input type="file" name="photo[]" class="form-control" accept="image/*"></div>

                    <div class="col-md-3 mt-2">
                        <select name="type_piece[]" class="form-control">
                            <option value="">Type de pièce</option>
                            <option value="CNI">CNI</option>
                            <option value="Passeport">Passeport</option>
                            <option value="Carte d'électeur">Carte d'électeur</option>
                        </select>
                    </div>
                    <div class="col-md-3 mt-2"><input type="text" name="numero_piece[]" class="form-control" placeholder="N° pièce"></div>
                    <div class="col-md-3 mt-2"><input type="date" name="date_emission[]" class="form-control"></div>
                    <div class="col-md-3 mt-2"><input type="date" name="date_expiration[]" class="form-control"></div>

                    <div class="col-12 mt-2">
                        <button type="button" class="btn btn-danger btn-sm remove-personne">❌ Supprimer</button>
                    </div>
                </div>
            </div>
        `;
    }

    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'add-personne-liee') {
            document.getElementById('personnes-liees-wrapper').insertAdjacentHTML('beforeend', createPersonneBlock());
        }
        if (e.target && e.target.id === 'add-membre-groupement') {
            document.getElementById('membres-groupement-wrapper').insertAdjacentHTML('beforeend', createPersonneBlock());
        }
        if (e.target && e.target.classList.contains('remove-personne')) {
            e.target.closest('.personne-input').remove();
        }
    });

    document.getElementById('membreType').addEventListener('change', toggleForms);

    // Initialisation à l'ouverture
    toggleForms();
</script>
@endpush
