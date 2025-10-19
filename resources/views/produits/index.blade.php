@extends('adminlte::page')

@section('title', 'Liste des produits')

@section('content_header')
    <h1 class="text-primary">Liste des produits / services</h1>
    <a href="{{ route('produits.create') }}" class="btn btn-success mb-3">Ajouter un produit</a>
@stop

@section('content')
    <div id="alert-success" class="alert alert-success d-none" role="alert"></div>
    <div id="alert-error" class="alert alert-danger d-none" role="alert"></div>

    @if($produits->count())
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Type</th>
                <th>Stock</th>
                <th>Compte comptable</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $produit)
            <tr id="produit-row-{{ $produit->id }}">
                <td>{{ $produit->nom }}</td>
                <td>{{ number_format($produit->prix, 2, ',', ' ') }}</td>
                <td>{{ ucfirst($produit->type) }}</td>
                <td>{{ $produit->stock ?? '-' }}</td>
                <td>{{ $produit->compteComptable->code ?? '' }} - {{ $produit->compteComptable->libelle ?? $produit->compteComptable->nom ?? '' }}</td>
                <td>
                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-primary btn-sm">Éditer</a>
                    <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $produit->id }}">Supprimer</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $produits->links() }}

    @else
    <p>Aucun produit/service trouvé.</p>
    @endif

    <script>
        // Suppression AJAX avec confirmation
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function () {
                if (!confirm('Voulez-vous vraiment supprimer ce produit ?')) return;

                const produitId = this.getAttribute('data-id');
                const url = "{{ url('produits') }}/" + produitId;

                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('produit-row-' + produitId).remove();
                        const alertSuccess = document.getElementById('alert-success');
                        alertSuccess.textContent = data.message;
                        alertSuccess.classList.remove('d-none');
                    } else {
                        const alertError = document.getElementById('alert-error');
                        alertError.textContent = data.message || 'Erreur lors de la suppression.';
                        alertError.classList.remove('d-none');
                    }
                })
                .catch(() => {
                    const alertError = document.getElementById('alert-error');
                    alertError.textContent = 'Erreur réseau, veuillez réessayer.';
                    alertError.classList.remove('d-none');
                });
            });
        });
    </script>
@stop
