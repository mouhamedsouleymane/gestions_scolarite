<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Emploi du Temps - {{ $filiere->nom }} {{ $niveau->nom }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        .info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
            vertical-align: top;
        }
        th {
            background-color: #343a40;
            color: white;
            font-weight: bold;
        }
        .horaire {
            background-color: #f8f9fa;
            font-weight: bold;
            width: 80px;
        }
        .creneau {
            background-color: #e9ecef;
            padding: 5px;
            margin: 2px 0;
            border-radius: 3px;
            font-size: 10px;
        }
        .matiere {
            font-weight: bold;
            color: #495057;
        }
        .enseignant {
            color: #6c757d;
            font-style: italic;
        }
        .salle {
            color: #007bff;
            font-size: 9px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #6c757d;
        }
        .avis {
            margin: 20px 0;
            page-break-inside: avoid;
        }
        .avis h3 {
            font-size: 14px;
            margin: 0;
        }
        .avis p {
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>EMPLOI DU TEMPS</h1>

        <strong><h3 style="color: #060606; margin-bottom: 10px;">
             AVIS AUX ÉTUDIANTS DE {{ $filiere->nom }} - {{ $niveau->nom }}
        </h3></strong>
        <p style="background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin-bottom: 20px; color: #856404;">
            {{ $message }}
        </p>
         <strong>Année Académique :</strong> {{ now()->year }}-{{ now()->year + 1 }} |
        <strong>Fait le :</strong> {{ now()->format('d/m/Y') }}

    </div>



    <table>
        <thead>
            <tr>
                <th class="horaire">Horaire</th>
                <th>Lundi</th>
                <th>Mardi</th>
                <th>Mercredi</th>
                <th>Jeudi</th>
                <th>Vendredi</th>
                <th>Samedi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($horaires as $horaire => $creneauxHoraire)
            <tr>
                <td class="horaire">{{ $horaire }}</td>
                @foreach(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'] as $jour)
                    @php
                        $creneau = $creneauxHoraire->where('jour_semaine', $jour)->first();
                    @endphp
                    <td>
                        @if($creneau)
                            <div class="creneau">
                                <div class="matiere">{{ $creneau->matiere->nom }}</div>
                                <div class="enseignant">{{ $creneau->enseignant->nom }} {{ $creneau->enseignant->prenom }}</div>
                                @if($creneau->salle)
                                    <div class="salle">{{ $creneau->salle }}</div>
                                @endif
                            </div>
                        @endif
                    </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Document généré automatiquement par le système de gestion scolaire</p>
    </div>
</body>
</html>
