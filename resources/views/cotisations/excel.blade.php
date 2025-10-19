<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rapport des Cotisations</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }

        h2, h4 {
            text-align: center;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #d9d9d9;
            border: 1px solid #666;
            padding: 8px;
            text-align: center;
            font-weight: bold;
        }

        td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tfoot th {
            background-color: #e8ffe8;
            border-top: 2px solid #333;
            font-weight: bold;
            text-align: right;
            padding: 8px;
        }

        .total-montant {
            text-align: left;
            font-size: 13px;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
            font-style: italic;
        }
    </style>
</head>
<body>

    <h2>📊 Rapport des Cotisations Journalières</h2>
    <h4>
        Zone : {{ $zone ? $zone->nom : 'Toutes les zones' }}<br>
        @if($date_debut || $date_fin)
            Période :
            {{ $date_debut ? \Carbon\Carbon::parse($date_debut)->format('d/m/Y') : '...' }}
            -
            {{ $date_fin ? \Carbon\Carbon::parse($date_fin)->format('d/m/Y') : '...' }}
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
                    <td style="text-align:center">{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($c->date_cotisation)->format('d/m/Y') }}</td>
                    <td>{{ $c->souscription->membre->nom }} {{ $c->souscription->membre->prenom }}</td>
                    <td>{{ $c->souscription->compte->numero_compte }}</td>
                    <td style="text-align:right">{{ number_format($c->montant, 0, ',', ' ') }} F</td>
                    <td style="text-align:right">{{ number_format($c->commission, 0, ',', ' ') }} F</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="total-montant">💰 Total cotisé :</th>
                <th colspan="2" style="text-align:right">{{ number_format($total, 0, ',', ' ') }} FCFA</th>
            </tr>
        </tfoot>
    </table>

    @if(isset($commercial))
        <p class="signature">
            Rapport généré par : <strong>{{ $commercial->name }}</strong>
        </p>
    @endif

</body>
</html>
