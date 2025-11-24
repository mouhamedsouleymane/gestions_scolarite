<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bulletin de Notes - {{ $inscription->matricule }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }

        .table th {
            background-color: #343a40;
            color: white;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .signature {
            margin-top: 50px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #333;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2 style="margin: 0; font-size: 16px;">RÉPUBLIQUE DU NIGER</h2>
        <h3 style="margin: 5px 0; font-size: 14px;">ÉTABLISSEMENT SECONDAIRE</h3>
        <h4 style="margin: 5px 0; font-size: 13px;">BULLETIN DE NOTES - {{ $semestre->nom }}</h4>
        <p style="margin: 0; font-size: 11px;">Année académique: {{ $inscription->anneeAcademique->annee }}</p>
    </div>

    <!-- Blocs côte à côte -->
    <table width="100%" style="margin-bottom: 20px;">
        <tr>
            <!-- Colonne gauche - Informations étudiant -->
            <td width="50%" style="vertical-align: top; padding-right: 10px;">
                <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; border: 1px solid #ddd;">
                    <p style="margin: 2px 0;"><strong>Matricule:</strong> {{ $inscription->matricule }}</p>
                    <p style="margin: 2px 0;"><strong>Nom:</strong> {{ $inscription->nom }}</p>
                    <p style="margin: 2px 0;"><strong>Prénom:</strong> {{ $inscription->prenom }}</p>
                    <p style="margin: 2px 0;"><strong>Date de naissance:</strong>
                        {{ $inscription->date_naissance->format('d/m/Y') }}</p>
                    <p style="margin: 2px 0;"><strong>Filière:</strong> {{ $inscription->filiere->nom }}</p>
                    <p style="margin: 2px 0;"><strong>Niveau:</strong> {{ $inscription->niveau->nom }}</p>
                </div>
            </td>

            <!-- Colonne droite - Résumé -->
            <td width="50%" style="vertical-align: top; padding-left: 10px;">
                <div style="background: #e9ecef; padding: 15px; border-radius: 5px; border: 1px solid #ddd;">
                    <p style="margin: 5px 0; text-align: center;"><strong>RÉSUMÉ</strong></p>
                    <p style="margin: 3px 0;">Nombre de matières: {{ count($notes) }}</p>
                    <p style="margin: 3px 0;">Total des coefficients: {{ $totalCoefficients }}</p>
                    <p style="margin: 3px 0;">Total des points: {{ number_format($totalPoints, 2) }}</p>
                    <p style="margin: 3px 0;"><strong>Moyenne générale: {{ number_format($moyenne, 2) }}/20</strong>
                    </p>
                    <p style="margin: 3px 0;"><strong>Appréciation: {{ $appreciation }}</strong></p>
                </div>
            </td>
        </tr>
    </table>

    <table class="table">
        <thead>
            <tr>
                <th class="text-left">Matière</th>
                <th width="15%">Coefficient</th>
                <th width="15%">Note</th>
                <th width="15%">Points</th>
                <th width="25%">Appréciation</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalCoefficient = 0;
                $totalPointsCalculated = 0;
            @endphp
            @foreach ($notes as $note)
                @php
                    $totalCoefficient += $note['coefficient'];
                    $totalPointsCalculated += $note['points'];
                @endphp
                <tr>
                    <td class="text-left">{{ $note['matiere'] }}</td>
                    <td>{{ $note['coefficient'] }}</td>
                    <td>{{ number_format($note['note'], 2) }}/20</td>
                    <td>{{ number_format($note['points'], 2) }}</td>
                    <td class="text-left" style="font-style: italic;">{{ $note['appreciation'] }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td colspan="2" class="text-right">Totaux:</td>
                <td>Moyenne: {{ number_format($moyenne, 2) }}/20</td>
                <td>{{ number_format($totalPoints, 2) }}</td>
                <td>{{ $appreciation }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <table width="100%">
            <tr>
                <td width="33%" class="text-center">
                    <p style="margin: 5px 0;">Le Chef d'Établissement</p>
                    <p style="margin: 20px 0 5px 0;">Signature</p>
                    <p style="margin: 0; border-top: 1px solid #333; width: 80%; margin: 0 auto;"></p>
                </td>
                <td width="34%" class="text-center">
                    <p style="margin: 5px 0;">Le Directeur des Études</p>
                    <p style="margin: 20px 0 5px 0;">Signature</p>
                    <p style="margin: 0; border-top: 1px solid #333; width: 80%; margin: 0 auto;"></p>
                </td>
                <td width="33%" class="text-center">
                    <p style="margin: 5px 0;">Fait à Niamey, le</p>
                    <p style="margin: 20px 0 5px 0;">{{ date('d/m/Y') }}</p>
                    <p style="margin: 0;">Cachet de l'établissement</p>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
