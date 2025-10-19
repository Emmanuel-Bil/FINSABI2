@extends('adminlte::page')

@section('title', 'Nouvelle Alimentation')

@section('content_header')
    <h1 class="text-primary text-center">💰 Effectuer une Alimentation de Zone</h1>
@stop

@section('content')
@if(session('success'))
    <x-adminlte-alert theme="success" title="Succès" dismissable>
        {{ session('success') }}
    </x-adminlte-alert>
@endif

@if ($errors->any())
    <x-adminlte-alert theme="danger" title="Erreurs" dismissable>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-adminlte-alert>
@endif

<form method="POST" action="{{ route('alimentations.store') }}" id="form-alimentation">
    @csrf

    {{-- 🎯 Choix Agent et Zone --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-gradient-primary text-white">🔎 Sélection de l’Agent et Zone</div>
        <div class="card-body row">
            <div class="col-md-6">
                <label>👤 Agent</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Choisir un agent --</option>
                    @foreach ($users ?? $agents as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label>📍 Zone</label>
                <select name="zone_id" class="form-control" required>
                    <option value="">-- Choisir une zone --</option>
                    @foreach ($zones as $zone)
                        <option value="{{ $zone->id }}">{{ $zone->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- 💵 Billetage --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-gradient-warning text-white">💵 Billetage</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <label>Billet</label>
                    <select id="billet" class="form-control">
                        <option value="">-- Sélectionner --</option>
                        <option value="10000">10 000 FCFA</option>
                        <option value="5000">5 000 FCFA</option>
                        <option value="2000">2 000 FCFA</option>
                        <option value="1000">1 000 FCFA</option>
                        <option value="500">500 FCFA</option>
                        <option value="250">250 FCFA</option>
                        <option value="200">200 FCFA</option>
                        <option value="100">100 FCFA</option>
                        <option value="50">50 FCFA</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Quantité</label>
                    <input type="number" id="quantite" class="form-control" min="1">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="btn-ajouter" class="btn btn-secondary w-100">➕ Ajouter</button>
                </div>
            </div>

            <table class="table table-sm mt-4" id="panier-table">
                <thead>
                    <tr>
                        <th>Billet</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody></tbody>
                <tfoot>
                    <tr>
                        <th colspan="2">Montant total</th>
                        <th id="montant_total">0</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>

            <input type="hidden" name="montant_initial" id="montant_final" required>

            <div class="form-group">
                <label>📝 Description (optionnel)</label>
                <input type="text" name="description" class="form-control">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-success">✅ Valider l’Alimentation</button>
            </div>
        </div>
    </div>
</form>
@stop

@section('js')
<script>
    const montantFinal = document.getElementById('montant_final');
    const panierTable = document.querySelector('#panier-table tbody');
    let totalAlimentation = 0;

    document.getElementById('btn-ajouter').addEventListener('click', () => {
        const billet = parseInt(document.getElementById('billet').value);
        const quantite = parseInt(document.getElementById('quantite').value);

        if (!billet || !quantite || quantite <= 0) return;

        const total = billet * quantite;
        totalAlimentation += total;
        montantFinal.value = totalAlimentation;
        document.getElementById('montant_total').textContent = totalAlimentation.toLocaleString();

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${billet.toLocaleString()} FCFA</td>
            <td>${quantite}</td>
            <td>${total.toLocaleString()} FCFA</td>
            <td><button type="button" class="btn btn-sm btn-danger btn-supprimer">❌</button></td>
        `;
        row.querySelector('.btn-supprimer').addEventListener('click', () => {
            totalAlimentation -= total;
            montantFinal.value = totalAlimentation;
            document.getElementById('montant_total').textContent = totalAlimentation.toLocaleString();
            row.remove();
        });

        panierTable.appendChild(row);
        document.getElementById('billet').value = '';
        document.getElementById('quantite').value = '';
    });
</script>
@stop
