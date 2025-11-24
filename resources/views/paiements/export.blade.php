<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Paiements</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h1>Paiements de l'étudiant</h1>
    <p><strong>Nom :</strong> {{ $inscription->nom }} {{ $inscription->prenom }}</p>
    <p><strong>Matricule :</strong> {{ $inscription->matricule }}</p>
    <p><strong>Filière :</strong> {{ $inscription->filiere->nom ?? 'N/A' }}</p>
    <p><strong>Niveau :</strong> {{ $inscription->niveau->nom ?? 'N/A' }}</p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Montant Payé</th>
                <th>Mode de Paiement</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($paiements as $paiement)
                <tr>
                    <td>{{ $paiement->date_paiement }}</td>
                    <td>{{ number_format($paiement->montant_paye, 2, ',', ' ') }} FCFA</td>
                    <td>{{ $paiement->mode_paiement }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
