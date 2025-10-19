
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1 class="text-bold">📊 Tableau de bord</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-md-3">
        <x-adminlte-small-box title="Total Membres" text="1 200" icon="fas fa-users" theme="info" url="#" url-text="Voir tout" />
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="Crédits en cours" text="25 M FCFA" icon="fas fa-hand-holding-usd" theme="success" url="#" url-text="Voir" />
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="Paiements reçus" text="12 M FCFA" icon="fas fa-money-bill-wave" theme="warning" url="#" url-text="Détails" />
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="Liquidités disponibles" text="6.5 M FCFA" icon="fas fa-piggy-bank" theme="primary" url="#" url-text="Voir solde" />
    </div>
</div>

{{-- Graphique --}}
<div class="row mt-4">
    <div class="col-md-8">
        <x-adminlte-card title="📈 Évolution des crédits par mois" theme="info" icon="fas fa-chart-bar" collapsible>
            <canvas id="creditChart" height="100"></canvas>
        </x-adminlte-card>
    </div>

    {{-- Alertes crédits --}}
    <div class="col-md-4">
        <x-adminlte-card title="🔔 Alertes : Crédits en retard" theme="danger" icon="fas fa-exclamation-triangle" collapsible>
            <ul class="list-group">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Kossi A. <span class="badge bg-danger">+10 jours</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Akouvi B. <span class="badge bg-warning">+5 jours</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    Mensah K. <span class="badge bg-danger">+12 jours</span>
                </li>
            </ul>
        </x-adminlte-card>
    </div>
</div>

{{-- Résumé statistique --}}
<div class="row mt-4">
    <div class="col-md-12">
        <x-adminlte-card title="📌 Résumé Statistique" theme="secondary" icon="fas fa-table" collapsible>
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Total Membres</th>
                            <th>Crédits en cours</th>
                            <th>Retards enregistrés</th>
                            <th>Encaissements du mois</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1 200</td>
                            <td>25 M FCFA</td>
                            <td>3 cas</td>
                            <td>7.2 M FCFA</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </x-adminlte-card>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('creditChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai'],
            datasets: [{
                label: 'Crédits (en M FCFA)',
                data: [5, 7, 3, 8, 6],
                backgroundColor: '#17a2b8',
                borderRadius: 5,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => value + ' M'
                    }
                }
            }
        }
    });
</script>
@endsection
