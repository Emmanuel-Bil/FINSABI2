<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Dépôt</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header, .footer { text-align: center; }
        .recu { border: 1px solid #000; padding: 15px; margin-top: 20px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; text-align: center; }
        .info-table td { padding: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ config('app.name', 'Institution de Microfinance') }}</h2>
        <p>{{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="recu">
        <div class="title">Reçu de Dépôt Épargne</div>

        <table class="info-table">
            <tr>
                <td><strong>Nom :</strong></td>
                <td>{{ $depot->compte->membre->nom }} {{ $depot->compte->membre->prenom }}</td>
            </tr>
            <tr>
                <td><strong>Numéro de Compte :</strong></td>
                <td>{{ $depot->compte->numero_compte }}</td>
            </tr>
            <tr>
                <td><strong>Date du dépôt :</strong></td>
                <td>{{ $depot->date_depot->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td><strong>Montant :</strong></td>
                <td><strong>{{ number_format($depot->montant, 0, ',', ' ') }} FCFA</strong></td>
            </tr>
            <tr>
                <td><strong>Motif :</strong></td>
                <td>{{ $depot->motif ?? 'N/A' }}</td>
            </tr>
        </table>

        <br><br>
        <p>Signature agent : _________________________</p>
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} - Reçu généré automatiquement</p>
    </div>
</body>
</html>
