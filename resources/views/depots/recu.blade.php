<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Dépôt</title>
    <style>
        @page {
            size: A5 landscape;
            margin: 8mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            margin: 0;
        }

        table.page {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            height: 100%;
        }

        td.recu {
            width: 50%;
            padding: 10px;
            vertical-align: top;
            border-right: 1px dashed #444;
        }

        td.recu:last-child {
            border-right: none;
        }

        .entete {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 5px;
        }

        .entete img.logo {
            width: 50px;
        }

        .structure {
            text-align: center;
            flex: 1;
            font-size: 13px;
            font-weight: bold;
        }

        .recu table.details {
            width: 100%;
            margin-top: 10px;
        }

        .recu table.details td {
            padding: 3px 0;
            vertical-align: top;
        }

        .signature-table {
            width: 100%;
            margin-top: 35px;
            text-align: center;
        }

        .signature-table td {
            padding-top: 15px;
        }

        .footer {
            margin-top: 10px;
            font-size: 9px;
            text-align: right;
            font-style: italic;
        }
    </style>
</head>
<body>

@php
    $structure = "MICROFINANCE LA FABIENE";
    $code = 'DEP-' . str_pad($depot->id, 6, '0', STR_PAD_LEFT);
    $date = \Carbon\Carbon::parse($depot->date_depot)->format('d/m/Y H:i');

    // Déterminer le titulaire du compte (physique ou moral)
    $titulaire = $depot->compte->membre 
        ? $depot->compte->membre->nom . ' ' . $depot->compte->membre->prenom 
        : ($depot->compte->membreMoral->raison_sociale ?? 'N/A');
@endphp

<table class="page">
    <tr>
        @for ($i = 0; $i < 2; $i++)
            <td class="recu">
                <div class="entete">
                    <img src="{{ public_path('storage/logos/logo.png') }}" alt="Logo" class="logo">
                    
                    <div class="structure">
                        {{ $structure }}<br>
                        <span>REÇU DE DÉPÔT ÉPARGNE</span>
                    </div>
                    
                    <div style="text-align: right; font-size: 10px;">
                        <strong>{{ $code }}</strong><br>
                        <small>{{ $date }}</small>
                    </div>
                </div>

                <table class="details">
                    <tr>
                        <td><strong>Titulaire du Compte :</strong></td>
                        <td>{{ $titulaire }}</td>
                    </tr>
                    <tr>
                        <td><strong>Numéro de Compte :</strong></td>
                        <td>{{ $depot->compte->numero_compte }}</td>
                    </tr>
                    <tr>
                        <td><strong>Montant Déposé :</strong></td>
                        <td><strong>{{ number_format($depot->montant, 0, ',', ' ') }} FCFA</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Motif :</strong></td>
                        <td>{{ $depot->motif ?? 'N/A' }}</td>
                    </tr>
                </table>

                <table class="signature-table">
                    <tr>
                        <td>
                            <strong>Signature Client</strong><br><br>
                            ________________________
                        </td>
                        <td>
                            <strong>Signature Caissier</strong><br><br>
                            ________________________
                        </td>
                    </tr>
                </table>

                <div class="footer">
                    Agent : {{ auth()->user()->name ?? '...' }}
                </div>
            </td>
        @endfor
    </tr>
</table>

</body>
</html>
