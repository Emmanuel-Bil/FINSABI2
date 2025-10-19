@extends('adminlte::page')

@section('title', 'Modifier un Membre')

@section('content_header')
    <h1 class="text-primary">Modifier le Membre</h1>
@stop

@section('content')
<form action="{{ route('membres.update', $membre->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Affichage erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Sélecteur type membre --}}
    <div class="mb-3">
        <label for="membreType">Type de membre</label>
        <select id="membreType" name="type_membre" class="form-control">
            <option value="physique" {{ $membre->type_membre === 'physique' ? 'selected' : '' }}>Physique</option>
            <option value="moral" {{ $membre->type_membre === 'moral' ? 'selected' : '' }}>Moral</option>
            <option value="groupement" {{ $membre->type_membre === 'groupement' ? 'selected' : '' }}>Groupement</option>
        </select>
    </div>

    {{-- Formulaires partiels --}}
    <div id="form-physique" class="type-form">@include('membres.partials.form-physique', ['membre' => $membre])</div>
    <div id="form-moral" class="type-form">
        @include('membres.partials.form-moral', [
            'membre' => $membre,
            'personnes_liees' => $membre->personnesLiees
        ])
    </div>
    <div id="form-groupement" class="type-form">
        @include('membres.partials.form-groupement', [
            'membre' => $membre,
            'membres_groupement' => $membre->membresGroupement
        ])
    </div>

    <button type="submit" class="btn btn-primary mt-3">💾 Mettre à jour</button>
</form>
@endsection

@push('js')
<script>
    // Toggle affichage formulaires selon type
    function toggleForms() {
        const type = document.getElementById('membreType').value;
        document.querySelectorAll('.type-form').forEach(el => el.style.display = 'none');
        document.getElementById(`form-${type}`).style.display = 'block';
    }
    document.getElementById('membreType').addEventListener('change', toggleForms);
    toggleForms();

    // Création bloc personne/membre pour JS dynamique
    function createPersonneBlock(index, wrapper) {
        return `
        <div class="personne-input mb-3 p-2 border rounded">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="${wrapper}[${index}][nom]" class="form-control" placeholder="Nom">
                </div>
                <div class="col-md-3">
                    <input type="text" name="${wrapper}[${index}][prenom]" class="form-control" placeholder="Prénom">
                </div>
                <div class="col-md-2">
                    <input type="date" name="${wrapper}[${index}][date_naissance]" class="form-control">
                </div>
                <div class="col-md-2">
                    <input type="text" name="${wrapper}[${index}][contact]" class="form-control" placeholder="Contact">
                </div>
                <div class="col-md-2">
                    <input type="file" name="${wrapper}[${index}][photo]" class="form-control" accept="image/*">
                </div>
                <div class="col-md-3 mt-2">
                    <select name="${wrapper}[${index}][type_piece]" class="form-control">
                        <option value="">Type de pièce</option>
                        <option value="CNI">CNI</option>
                        <option value="Passeport">Passeport</option>
                        <option value="Carte d'électeur">Carte d'électeur</option>
                    </select>
                </div>
                <div class="col-md-3 mt-2">
                    <input type="text" name="${wrapper}[${index}][numero_piece]" class="form-control" placeholder="N° pièce">
                </div>
                <div class="col-md-3 mt-2">
                    <input type="date" name="${wrapper}[${index}][date_emission]" class="form-control">
                </div>
                <div class="col-md-3 mt-2">
                    <input type="date" name="${wrapper}[${index}][date_expiration]" class="form-control">
                </div>
                <div class="col-12 mt-2">
                    <button type="button" class="btn btn-danger btn-sm remove-personne">❌ Supprimer</button>
                </div>
            </div>
        </div>`;
    }

    // Gestion événements
    let personnesCount = {{ isset($personnes_liees) ? count($personnes_liees) : 0 }};
    let membresGroupementCount = {{ isset($membres_groupement) ? count($membres_groupement) : 0 }};

    document.addEventListener('click', function(e) {
        if(e.target && e.target.id === 'add-personne-liee') {
            const wrapper = 'personnes_liees';
            document.getElementById('personnes-liees-wrapper')
                .insertAdjacentHTML('beforeend', createPersonneBlock(personnesCount++, wrapper));
        }
        if(e.target && e.target.id === 'add-membre-groupement') {
            const wrapper = 'membres_groupement';
            document.getElementById('membres-groupement-wrapper')
                .insertAdjacentHTML('beforeend', createPersonneBlock(membresGroupementCount++, wrapper));
        }
        if(e.target && e.target.classList.contains('remove-personne')) {
            e.target.closest('.personne-input').remove();
        }
    });
</script>
@endpush
