<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Retrait</title>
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

        .details {
            width: 100%;
            margin-top: 10px;
        }

        .details td {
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
    $structure = "MICROFINANCE XYZ";
    $code = 'RET-' . str_pad($retrait->id, 6, '0', STR_PAD_LEFT);
    $date = \Carbon\Carbon::parse($retrait->date_retrait)->format('d/m/Y H:i');

    // Gestion membre physique OU moral
    $membrePhysique = $retrait->compte->membre;
    $membreMoral = $retrait->compte->membreMoral;

    if ($membrePhysique) {
        $nomAffiche = $membrePhysique->nom . ' ' . $membrePhysique->prenom;
    } elseif ($membreMoral) {
        $nomAffiche = $membreMoral->nom;
    } else {
        $nomAffiche = 'N/A';
    }
@endphp

<table class="page">
    <tr>
        @for ($i = 0; $i < 2; $i++)
            <td class="recu">
                <div class="entete">
                    <img src="{{ public_path('storage/logos/logo.png') }}" alt="Logo" class="logo">

                    <div class="structure">
                        {{ $structure }}<br>
                        <span>REÇU DE RETRAIT</span>
                    </div>

                    <div style="text-align: right; font-size: 10px;">
                        <strong>{{ $code }}</strong><br>
                        <small>{{ $date }}</small>
                    </div>
                </div>

                <table class="details">
                    <tr>
                        <td><strong>Nom / Raison sociale :</strong></td>
                        <td>{{ $nomAffiche }}</td>
                    </tr>
                    <tr>
                        <td><strong>Numéro de Compte :</strong></td>
                        <td>{{ $retrait->compte->numero_compte }}</td>
                    </tr>
                    <tr>
                        <td><strong>Montant Retiré :</strong></td>
                        <td><strong>{{ number_format($retrait->montant, 0, ',', ' ') }} FCFA</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Motif :</strong></td>
                        <td>{{ $retrait->motif ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Solde restant :</strong></td>
                        <td>{{ number_format($retrait->compte->solde, 0, ',', ' ') }} FCFA</td>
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
