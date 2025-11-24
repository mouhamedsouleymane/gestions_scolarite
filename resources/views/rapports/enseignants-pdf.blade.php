<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des Enseignants</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .stats { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .stat-box { text-align: center; padding: 10px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .badge { padding: 2px 6px; border-radius: 3px; color: white; background-color: #007bff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rapport des Enseignants</h1>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <h3>{{ $stats['total'] }}</h3>
            <p>Total Enseignants</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['avec_matieres'] }}</h3>
            <p>Avec Matières</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['sans_matieres'] }}</h3>
            <p>Sans Matières</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['matieres_total'] }}</h3>
            <p>Total Matières</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nom & Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Matières Assignées</th>
                <th>Nombre de Matières</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enseignants as $enseignant)
            <tr>
                <td>{{ $enseignant->nom }} {{ $enseignant->prenom }}</td>
                <td>{{ $enseignant->email }}</td>
                <td>{{ $enseignant->telephone }}</td>
                <td>
                    @if($enseignant->matiere)
                        {{ $enseignant->matiere->nom }}
                    @else
                        Aucune matière
                    @endif
                </td>
                <td>{{ $enseignant->matiere ? 1 : 0 }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>