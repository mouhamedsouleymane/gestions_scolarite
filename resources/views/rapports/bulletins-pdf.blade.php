<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des Bulletins</title>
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
        .bg-danger { background-color: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rapport des Bulletins</h1>
        <p>Généré le {{ date('d/m/Y à H:i') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <h3>{{ $stats['total'] }}</h3>
            <p>Total Bulletins</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['admis'] }}</h3>
            <p>Admis</p>
        </div>
        <div class="stat-box">
            <h3>{{ $stats['echecs'] }}</h3>
            <p>Échecs</p>
        </div>
        <div class="stat-box">
            <h3>{{ number_format($stats['moyenne_generale'], 2) }}</h3>
            <p>Moyenne Générale</p>
        </div>
    </div>

    @foreach($groupedBulletins as $filiere => $niveaux)
    <h3 style="margin-top: 30px; color: #007bff;">{{ $filiere }}</h3>
    
    @foreach($niveaux as $niveau => $bulletins)
    <h4 style="margin-top: 20px; color: #6c757d;">{{ $niveau }} ({{ $bulletins->count() }} bulletins)</h4>
    
    <table style="margin-bottom: 20px;">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom & Prénom</th>
                <th>Semestre</th>
                <th>Moyenne</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bulletins as $bulletin)
            <tr>
                <td>{{ $bulletin->matricule }}</td>
                <td>{{ $bulletin->nom }} {{ $bulletin->prenom }}</td>
                <td>{{ $bulletin->semestre }}</td>
                <td>{{ number_format($bulletin->moyenne, 2) }}</td>
                <td>
                    @if($bulletin->moyenne >= 10)
                        <span class="badge bg-success">Admis</span>
                    @else
                        <span class="badge bg-danger">Échec</span>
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