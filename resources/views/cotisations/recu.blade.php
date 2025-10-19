<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reçu de Cotisation</title>
    <style>
        body { font-family: sans-serif; }
        h2 { text-align: center; }
        .section { margin: 20px 0; }
    </style>
</head>
<body>
    <h2>📄 Reçu de Cotisation</h2>

    <div class="section">
        <strong>Membre :</strong> {{ $cotisation->souscription->membre->nom }} {{ $cotisation->souscription->membre->prenom }}<br>
        <strong>Compte :</strong> {{ $cotisation->souscription->compte->numero_compte }}<br>
        <strong>Zone :</strong> {{ $cotisation->souscription->tontine->zone->nom ?? 'NC' }}<br>
        <strong>Date :</strong> {{ \Carbon\Carbon::parse($cotisation->date_cotisation)->format('d/m/Y') }}
    </div>

    <div class="section">
        <strong>Montant Cotisé :</strong> {{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA<br>
        <strong>Commission :</strong> {{ number_format($cotisation->commission, 0, ',', ' ') }} FCFA
    </div>

    <hr>
    <p style="text-align:center;">Merci pour votre cotisation !</p>
</body>
</html>
