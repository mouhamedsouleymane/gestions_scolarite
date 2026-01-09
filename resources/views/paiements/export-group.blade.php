<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Paiements - {{ $filiereNiveau }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333; line-height: 1.6; }
        .container { padding: 30px; }
        
        /* En-tête */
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
        
        /* Statistiques rapides */
        .stats-grid {
            display: table;
            width: 100%;
            margin: 25px 0;
        }
        .stat-box {
            display: table-cell;
            width: 25%;
            padding: 15px;
            text-align: center;
            background: #f8f9fa;
            border-left: 3px solid #0d6efd;
            margin-right: 10px;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 10px;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        /* Tableau */
        .table-title {
            font-size: 14px;
            font-weight: bold;
            color: #0d6efd;
            margin: 20px 0 10px 0;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 5px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
            table-layout: fixed;
        }
        thead { 
            background: #0d6efd; 
            color: white;
        }
        th { 
            padding: 8px 4px; 
            text-align: left;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
            border: 1px solid #0d6efd;
        }
        td { 
            padding: 6px 4px; 
            border: 1px solid #dee2e6;
            font-size: 8px;
            overflow: hidden;
            word-wrap: break-word;
        }
        tbody tr:nth-child(even) { 
            background: #f8f9fa;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        /* Badge statut */
        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-danger { background: #f8d7da; color: #721c24; }
        
        /* Résumé financier */
        .summary { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px; 
            border-radius: 8px;
            color: white;
            margin-top: 25px;
        }
        .summary-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            padding-bottom: 8px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-row {
            display: table-row;
        }
        .summary-label {
            display: table-cell;
            padding: 6px 0;
            font-size: 11px;
            width: 60%;
        }
        .summary-value {
            display: table-cell;
            text-align: right;
            font-weight: bold;
            font-size: 11px;
            padding: 6px 0;
        }
        .summary-total {
            border-top: 2px solid rgba(255,255,255,0.5);
            padding-top: 10px;
            margin-top: 10px;
        }
        .summary-total .summary-label,
        .summary-total .summary-value {
            font-size: 13px;
            font-weight: bold;
        }
        
        /* Graphique de progression */
        .progress-section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .progress-title {
            font-size: 12px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }
        .progress-bar-container {
            width: 100%;
            height: 25px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
        }
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            text-align: center;
            line-height: 25px;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        
        /* Pied de page */
        .footer { 
            margin-top: 40px; 
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
        .footer-info {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- En-tête -->
        <div class="header">
            <div class="logo">ISET - Gestion Scolarité</div>
            <div class="subtitle">Institut Supérieur d'Enseignement Technique</div>
            <div class="doc-title">RAPPORT DES PAIEMENTS</div>
            <div class="doc-subtitle">{{ $filiereNiveau }}</div>
            <div class="doc-date">Généré le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}</div>
        </div>

        @php
            $totalAPayer = $paiements->sum('montant_a_payer');
            $totalPaye = $paiements->sum('montant_paye');
            $totalRestant = $paiements->sum('montant_restant');
            $tauxRecouvrement = $totalAPayer > 0 ? round(($totalPaye / $totalAPayer) * 100, 2) : 0;
            $nbComplet = $paiements->where('statut', 'complet')->count();
            $nbPartiel = $paiements->where('statut', 'partiel')->count();
            $nbEnAttente = $paiements->where('statut', 'en_attente')->count();
        @endphp

        <!-- Statistiques rapides -->
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-value">{{ $paiements->count() }}</div>
                <div class="stat-label">Étudiants</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ number_format($totalPaye, 0, ',', ' ') }}</div>
                <div class="stat-label">Total Payé (FCFA)</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ number_format($totalRestant, 0, ',', ' ') }}</div>
                <div class="stat-label">Reste à Payer (FCFA)</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $tauxRecouvrement }}%</div>
                <div class="stat-label">Taux Recouvrement</div>
            </div>
        </div>

        <!-- Barre de progression -->
        <div class="progress-section">
            <div class="progress-title">Progression du recouvrement</div>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: {{ $tauxRecouvrement }}%;">
                    {{ $tauxRecouvrement }}%
                </div>
            </div>
        </div>

        <!-- Tableau des paiements -->
        <div class="table-title">Détail des paiements par étudiant</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">#</th>
                    <th style="width: 11%; text-align: left;">Matricule</th>
                    <th style="width: 22%; text-align: left;">Nom Complet</th>
                    <th style="width: 12%; text-align: right;">À Payer</th>
                    <th style="width: 12%; text-align: right;">Payé</th>
                    <th style="width: 12%; text-align: right;">Reste</th>
                    <th style="width: 10%; text-align: center;">Date</th>
                    <th style="width: 8%; text-align: center;">Mode</th>
                    <th style="width: 8%; text-align: center;">Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($paiements as $index => $paiement)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="text-align: left;">{{ $paiement->inscription->matricule }}</td>
                    <td style="text-align: left;">{{ $paiement->inscription->prenom }} {{ $paiement->inscription->nom }}</td>
                    <td style="text-align: right;">{{ number_format($paiement->montant_a_payer, 0, ',', ' ') }}</td>
                    <td style="text-align: right;">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</td>
                    <td style="text-align: right;">{{ number_format($paiement->montant_restant, 0, ',', ' ') }}</td>
                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/y') }}</td>
                    <td style="text-align: center; font-size: 7px;">{{ substr(ucfirst($paiement->mode_paiement), 0, 6) }}</td>
                    <td style="text-align: center;">
                        @if($paiement->statut === 'complet')
                            <span class="badge badge-success">OK</span>
                        @elseif($paiement->statut === 'partiel')
                            <span class="badge badge-warning">Part</span>
                        @else
                            <span class="badge badge-danger">Att</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Résumé financier -->
        <div class="summary">
            <div class="summary-title">RÉSUMÉ FINANCIER</div>
            <div class="summary-grid">
                <div class="summary-row">
                    <div class="summary-label">Nombre total d'étudiants :</div>
                    <div class="summary-value">{{ $paiements->count() }}</div>
                </div>
                <div class="summary-row">
                    <div class="summary-label">Paiements complets :</div>
                    <div class="summary-value">{{ $nbComplet }} ({{ $paiements->count() > 0 ? round(($nbComplet / $paiements->count()) * 100) : 0 }}%)</div>
                </div>
                <div class="summary-row">
                    <div class="summary-label">Paiements partiels :</div>
                    <div class="summary-value">{{ $nbPartiel }} ({{ $paiements->count() > 0 ? round(($nbPartiel / $paiements->count()) * 100) : 0 }}%)</div>
                </div>
                <div class="summary-row">
                    <div class="summary-label">En attente :</div>
                    <div class="summary-value">{{ $nbEnAttente }} ({{ $paiements->count() > 0 ? round(($nbEnAttente / $paiements->count()) * 100) : 0 }}%)</div>
                </div>
                <div class="summary-row" style="height: 10px;"></div>
                <div class="summary-row">
                    <div class="summary-label">Montant total à payer :</div>
                    <div class="summary-value">{{ number_format($totalAPayer, 0, ',', ' ') }} FCFA</div>
                </div>
                <div class="summary-row">
                    <div class="summary-label">Montant total payé :</div>
                    <div class="summary-value">{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</div>
                </div>
                <div class="summary-row summary-total">
                    <div class="summary-label">Montant restant à recouvrer :</div>
                    <div class="summary-value">{{ number_format($totalRestant, 0, ',', ' ') }} FCFA</div>
                </div>
                <div class="summary-row">
                    <div class="summary-label">Taux de recouvrement :</div>
                    <div class="summary-value">{{ $tauxRecouvrement }}%</div>
                </div>
            </div>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <div class="footer-info">
                <strong>ISET</strong> - Institut Supérieur d'Enseignement Technique<br>
                Adresse : Dakar, Sénégal | Tél : +221 33 XXX XX XX | Email : contact@iset.sn
            </div>
        </div>
    </div>
</body>
</html>
