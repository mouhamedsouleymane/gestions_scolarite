<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            padding: 30px;
        }

        /* En-tête */
        .header {
            border-bottom: 4px solid #0d6efd;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: table;
            width: 100%;
        }

        .header-left {
            display: table-cell;
            width: 70%;
            vertical-align: top;
        }

        .header-right {
            display: table-cell;
            width: 30%;
            text-align: right;
            vertical-align: top;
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
            font-size: 14px;
            font-weight: bold;
            color: #0d6efd;
            margin-top: 10px;
        }

        .doc-number {
            font-size: 11px;
            color: #666;
        }

        /* Informations étudiant */
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .info-title {
            font-size: 14px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 12px;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 5px;
        }

        .info-grid {
            display: table;
            width: 100%;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            font-weight: 600;
            color: #555;
            padding: 5px 10px 5px 0;
            width: 35%;
        }

        .info-value {
            display: table-cell;
            color: #333;
            padding: 5px 0;
        }

        /* Tableau des paiements */
        .table-title {
            font-size: 14px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background: #0d6efd;
            color: white;
        }

        th {
            padding: 12px 8px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #dee2e6;
            font-size: 11px;
        }

        tbody tr:hover {
            background: #f8f9fa;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* Badge statut */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        /* Résumé financier */
        .summary {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #0d6efd;
            margin-top: 20px;
        }

        .summary-row {
            display: table;
            width: 100%;
            margin-bottom: 8px;
        }

        .summary-label {
            display: table-cell;
            font-weight: 600;
            color: #555;
            width: 70%;
        }

        .summary-value {
            display: table-cell;
            text-align: right;
            font-weight: bold;
            color: #333;
        }

        .summary-total {
            border-top: 2px solid #0d6efd;
            padding-top: 10px;
            margin-top: 10px;
        }

        .summary-total .summary-label,
        .summary-total .summary-value {
            font-size: 14px;
            color: #0d6efd;
        }

        /* Pied de page */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            font-size: 10px;
            color: #666;
            text-align: center;
        }

        .footer-info {
            margin-bottom: 5px;
        }

        .footer-date {
            font-style: italic;
            color: #999;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- En-tête -->
        <div class="header">
            <div class="header-left">
                <div class="logo">ISET - Gestion Scolarité</div>
                <div class="subtitle">Institut Supérieur d'Enseignement Technique</div>
            </div>
            <div class="header-right">
                <div class="doc-title">REÇU DE PAIEMENT</div>
                <div class="doc-number">N° {{ str_pad($paiements->first()->id ?? 0, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- Informations étudiant -->
        <div class="info-section">
            <div class="info-title">Informations de l'étudiant</div>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Nom complet :</div>
                    <div class="info-value">{{ $inscription->prenom }} {{ $inscription->nom }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Matricule :</div>
                    <div class="info-value">{{ $inscription->matricule }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Filière :</div>
                    <div class="info-value">{{ $inscription->filiere->nom ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Niveau :</div>
                    <div class="info-value">{{ $inscription->niveau->nom ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Statut :</div>
                    <div class="info-value">
                        @if ($inscription->boursier)
                            <span class="badge badge-success">Boursier</span>
                        @else
                            <span class="badge badge-warning">Payant</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des paiements -->
        <div class="table-title">Détail des paiements</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">#</th>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 20%;">Montant à payer</th>
                    <th style="width: 20%;">Montant payé</th>
                    <th style="width: 17%;">Reste</th>
                    <th style="width: 12%;">Statut</th>
                    <th style="width: 8%;">Mode</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($paiements as $index => $paiement)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</td>
                        <td class="text-right">{{ number_format($paiement->montant_a_payer, 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($paiement->montant_paye, 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($paiement->montant_restant, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center">
                            @if ($paiement->statut === 'complet')
                                <span class="badge badge-success">Complet</span>
                            @elseif($paiement->statut === 'partiel')
                                <span class="badge badge-warning">Partiel</span>
                            @else
                                <span class="badge badge-danger">En attente</span>
                            @endif
                        </td>
                        <td class="text-center">{{ ucfirst($paiement->mode_paiement) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Résumé financier -->
        <div class="summary">
            <div class="summary-row">
                <div class="summary-label">Total à payer :</div>
                <div class="summary-value">{{ number_format($paiements->sum('montant_a_payer'), 0, ',', ' ') }} FCFA
                </div>
            </div>
            <div class="summary-row">
                <div class="summary-label">Total payé :</div>
                <div class="summary-value">{{ number_format($paiements->sum('montant_paye'), 0, ',', ' ') }} FCFA</div>
            </div>
            <div class="summary-row summary-total">
                <div class="summary-label">Reste à payer :</div>
                <div class="summary-value">{{ number_format($paiements->sum('montant_restant'), 0, ',', ' ') }} FCFA
                </div>
            </div>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <div class="footer-info">
                <strong>ISET</strong> - Institut Supérieur d'Enseignement Technique<br>
                Adresse : Niamey, Niger | Tél : +227 98 81 22 55 | Email : contact@iset.sn
            </div>
            <div class="footer-date">
                Document généré le {{ \Carbon\Carbon::now()->format('d/m/Y à H:i') }}
            </div>
        </div>
    </div>
</body>

</html>
