<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Echéancier Crédit</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 10px; }
        .header { width: 100%; margin-bottom: 20px; }
        .header td { vertical-align: top; }
        .entreprise { font-size: 13px; font-weight: bold; }
        .infos { margin-top: 10px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { 
            border: 1px solid #000; 
            padding: 4px;  /* réduit la hauteur des lignes */
            text-align: center; 
            line-height: 1.2; /* compact */
        }
        th { background: #f0f0f0; }
        tfoot td { font-weight: bold; background: #e8e8e8; }
        .footer { margin-top: 50px; width: 100%; }
        .footer td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <!-- En-tête Entreprise -->
    <table class="header">
        <tr>
            <td style="width: 20%;">
                <!-- Si tu as un logo -->
                <img src="{{ public_path('images/logo.png') }}" alt="Logo" height="60">
            </td>
            <td style="width: 80%;" class="BIL INFORMATIQUE">
                {{ config('app.name') }} <br>
                Adresse : Lomé - Togo <br>
                Tél : +228 XX XX XX XX <br>
                Email : contact@entreprise.tg
            </td>
        </tr>
    </table>

    <h2>Tableau d'Amortissement</h2>

    <!-- Infos Membre & Crédit -->
<table style="width:100%; margin-bottom: 15px; border-collapse: collapse; font-size: 12px;">
    <tr>
        <td><strong>Membre :</strong> {{ $credit->membre->nom }} {{ $credit->membre->prenom }}</td>
        <td><strong>Compte :</strong> {{ $credit->compte->numero_compte ?? 'N/A' }}</td>
        <td><strong>Dossier :</strong> {{ $credit->numero_dossier }}</td>
    </tr>
    <tr>
        <td><strong>Montant :</strong> {{ number_format($credit->montant_demande, 0, ',', ' ') }} F</td>
        <td><strong>Durée :</strong> {{ $credit->duree }} mois</td>
        <td><strong>Taux :</strong> {{ $credit->taux_interet }} % / 
            <strong>Déblocage :</strong> {{ \Carbon\Carbon::parse($credit->date_deblocage)->format('d/m/Y') }}
        </td>
    </tr>
</table>




    <!-- Tableau Echéancier -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date Échéance</th>
                <th>Capital</th>
                <th>Intérêt</th>
                <th>Mensualité</th>
                <th>Capital Restant</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalCapital = 0;
                $totalInteret = 0;
                $totalMensualite = 0;
            @endphp

            @foreach($echeances as $e)
                @php
                    $totalCapital += $e->capital;
                    $totalInteret += $e->interet;
                    $totalMensualite += $e->montant_echeance;
                @endphp
                <tr>
                    <td>{{ $e->numero }}</td>
                    <td>{{ \Carbon\Carbon::parse($e->date_echeance)->format('d/m/Y') }}</td>
                    <td>{{ number_format($e->capital, 2, ',', ' ') }}</td>
                    <td>{{ number_format($e->interet, 2, ',', ' ') }}</td>
                    <td>{{ number_format($e->montant_echeance, 2, ',', ' ') }}</td>
                    <td>{{ number_format($e->montant_restant, 2, ',', ' ') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Totaux</td>
                <td>{{ number_format($totalCapital, 2, ',', ' ') }}</td>
                <td>{{ number_format($totalInteret, 2, ',', ' ') }}</td>
                <td>{{ number_format($totalMensualite, 2, ',', ' ') }}</td>
                <td>-</td>
            </tr>
        </tfoot>
    </table>

    <!-- Pied de page avec signatures -->
    <table class="footer">
        <tr>
            <td>
                <strong>Visa de l’agent</strong><br><br><br>
                ______________________
            </td>
            <td>
                <strong>Signature du membre</strong><br><br><br>
                ______________________
            </td>
        </tr>
    </table>
</body>
</html>
