<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Historique des cotisations</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2, h4 { text-align: center; margin: 5px 0; }
    </style>
</head>
<body>

    <h2>📜 Rapport des Cotisations Journalières</h2>

    <h4>
        Zone :
        {{ $zone ? $zone->code_zone . ' - ' . $zone->nom : 'Toutes les zones' }} <br>
        Dates :
        @if($date_debut && $date_fin)
            du {{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y') }}
        @elseif($date_debut)
            à partir du {{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y') }}
        @elseif($date_fin)
            jusqu'au {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y') }}
        @else
            Toutes les dates
        @endif
    </h4>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Membre</th>
                <th>Compte</th>
                <th>Montant</th>
                <th>Commission</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cotisations as $i => $c)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($c->date_cotisation)->format('d/m/Y') }}</td>
                    <td>{{ $c->souscription->membre->nom }} {{ $c->souscription->membre->prenom }}</td>
                    <td>{{ $c->souscription->compte->numero_compte }}</td>
                    <td>{{ number_format($c->montant, 0, ',', ' ') }} F</td>
                    <td>{{ number_format($c->commission, 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right">Total cotisé :</th>
                <th colspan="2">{{ number_format($total, 0, ',', ' ') }} FCFA</th>
            </tr>
        </tfoot>
    </table>

</body>
</html>
