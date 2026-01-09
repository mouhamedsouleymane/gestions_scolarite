<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Matières - {{ $filiereNiveau }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { padding: 30px; }
        
        .header { 
            border-bottom: 4px solid #0d6efd; 
            padding-bottom: 20px; 
            margin-bottom: 30px;
        }
        .logo { 
            font-size: 24px; 
            font-weight: bold; 
            color: #0d6efd;
            margin-bottom: 5px;
        }
        .subtitle { 
            font-size: 11px; 
            color: #666;
            font-style: italic;
        }
        .doc-title { 
            font-size: 18px; 
            font-weight: bold;
            color: #333;
            margin-top: 15px;
            text-align: center;
        }
        .doc-subtitle { 
            font-size: 14px; 
            color: #0d6efd;
            text-align: center;
            margin-top: 5px;
            font-weight: 600;
        }
        .doc-date { 
            font-size: 10px; 
            color: #999;
            text-align: center;
            margin-top: 5px;
            font-style: italic;
        }
        
        .stats-box {
            background: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #0d6efd;
            margin: 20px 0;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #0d6efd;
        }
        .stat-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #0d6efd;
            margin: 25px 0 10px 0;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 5px;
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
            table-layout: fixed;
        }
        thead { 
            background: #0d6efd; 
            color: white;
        }
        th { 
            padding: 10px 8px; 
            text-align: left;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #0d6efd;
        }
        td { 
            padding: 8px; 
            border: 1px solid #dee2e6;
            font-size: 10px;
        }
        tbody tr:nth-child(even) { 
            background: #f8f9fa;
        }
        .text-center { text-align: center; }
        
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-secondary { background: #e2e3e5; color: #383d41; }
        
        .footer { 
            margin-top: 40px; 
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">ISET - Gestion Scolarité</div>
            <div class="subtitle">Institut Supérieur d'Enseignement Technique</div>
            <div class="doc-title">LISTE DES MATIÈRES</div>
            <div class="doc-subtitle">{{ $filiereNiveau }}</div>
            <div class="doc-date">Généré le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</div>
        </div>

        <div class="stats-box">
            <div class="stat-value">{{ $matieres->count() }}</div>
            <div class="stat-label">Matières au total</div>
        </div>

        @php
            $matieresParSemestre = $matieres->groupBy('semestre.nom');
        @endphp

        @foreach($matieresParSemestre as $semestre => $matieresSemestre)
            <div class="section-title">{{ $semestre }} ({{ $matieresSemestre->count() }} matières)</div>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%;">#</th>
                        <th style="width: 35%;">Matière</th>
                        <th style="width: 12%; text-align: center;">Coefficient</th>
                        <th style="width: 35%;">Enseignant</th>
                        <th style="width: 13%; text-align: center;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matieresSemestre as $index => $matiere)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $matiere->nom }}</td>
                        <td style="text-align: center;">
                            <strong>{{ $matiere->coefficient }}</strong>
                        </td>
                        <td>
                            @if($matiere->enseignant)
                                {{ $matiere->enseignant->prenom }} {{ $matiere->enseignant->nom }}
                            @else
                                <em style="color: #999;">Non assigné</em>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($matiere->enseignant)
                                <span class="badge badge-success">Assignée</span>
                            @else
                                <span class="badge badge-secondary">Libre</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <div class="footer">
            <strong>ISET</strong> - Institut Supérieur d'Enseignement Technique<br>
            Adresse : Dakar, Sénégal | Tél : +221 33 XXX XX XX | Email : contact@iset.sn
        </div>
    </div>
</body>
</html>
