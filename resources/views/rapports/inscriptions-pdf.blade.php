<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des Inscriptions</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .stats { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .stat-box { text-align: center; padding: 10px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .badge { padding: 2px 6px; border-radius: 3px; color: white; }
        .bg-success { background-color: #28a745; }
        .bg-info { background-color: #17a2b8; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rapport des Inscriptions</h1>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <h3>{{ $stats['total'] }}</h3>
            <p>Total Inscriptions</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['boursiers'] }}</h3>
            <p>Boursiers</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['payants'] }}</h3>
            <p>Payants</p>
        </div>
    </div>

    @foreach($groupedInscriptions as $filiere => $niveaux)
    <h3 style="margin-top: 30px; color: #007bff;">{{ $filiere }}</h3>
    
    @foreach($niveaux as $niveau => $inscriptions)
    <h4 style="margin-top: 20px; color: #6c757d;">{{ $niveau }} ({{ $inscriptions->count() }} étudiants)</h4>
    
    <table style="margin-bottom: 20px;">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom & Prénom</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($inscriptions as $inscription)
            <tr>
                <td>{{ $inscription->matricule }}</td>
                <td>{{ $inscription->nom }} {{ $inscription->prenom }}</td>
                <td>
                    @if($inscription->boursier)
                        <span class="badge bg-success">Boursier</span>
                    @else
                        <span class="badge bg-info">Payant</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endforeach
    @endforeach
</body>
</html>