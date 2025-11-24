<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport des Paiements</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #007bff;
        }

        .header h1 {
            font-size: 24px;
            color: #007bff;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .header h2 {
            font-size: 18px;
            color: #6c757d;
            margin-bottom: 10px;
            font-weight: normal;
        }

        .header p {
            font-size: 10px;
            color: #6c757d;
            font-style: italic;
        }

        .stats {
            display: table;
            width: 100%;
            margin-bottom: 25px;
            border-spacing: 10px;
        }

        .stat-box {
            display: table-cell;
            text-align: center;
            padding: 15px 10px;
            border: 2px solid #007bff;
            border-radius: 8px;
            background-color: #f8f9fa;
            width: 25%;
        }

        .stat-box h3 {
            font-size: 16px;
            color: #007bff;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .stat-box p {
            font-size: 10px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        thead th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 10px 8px;
            text-align: left;
            border: 1px solid #0056b3;
        }

        tbody td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
            background-color: white;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e9ecef;
        }

        tfoot td {
            border: 2px solid #007bff;
            padding: 10px 8px;
            font-weight: bold;
            background-color: #e7f3ff;
            color: #007bff;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .bg-success {
            background-color: #28a745;
        }

        .bg-warning {
            background-color: #ffc107;
            color: #000;
        }

        .group-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 12px 15px;
            margin: 30px 0 15px 0;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .group-header h3 {
            font-size: 14px;
            font-weight: bold;
            margin: 0;
        }

        .group-stats {
            display: table;
            width: 100%;
            margin: 15px 0;
            border-spacing: 8px;
        }

        .group-stat-box {
            display: table-cell;
            text-align: center;
            padding: 10px 8px;
            border: 1px solid #007bff;
            border-radius: 6px;
            background-color: #f8f9fa;
            width: 25%;
        }

        .group-stat-box h4 {
            font-size: 14px;
            color: #007bff;
            margin-bottom: 3px;
            font-weight: bold;
        }

        .group-stat-box p {
            font-size: 9px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .page-break {
            page-break-after: always;
        }

        @media print {
            body {
                padding: 10px;
            }
            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Rapport des Paiements</h1>
        @if (isset($filiere) && isset($niveau))
            <h2>{{ $filiere }} - {{ $niveau }}</h2>
        @endif
        <p>Généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>

    @if (!isset($filiere) || !isset($niveau))
        <div class="stats">
            <div class="stat-box">
                <h3>{{ $stats['total_paiements'] ?? 0 }}</h3>
                <p>Total Paiements</p>
            </div>
            <div class="stat-box">
                <h3>{{ number_format($stats['montant_total'] ?? 0, 0, ',', ' ') }} FCFA</h3>
                <p>Montant Payé</p>
            </div>
            <div class="stat-box">
                <h3>{{ number_format($stats['montant_attendu'] ?? 0, 0, ',', ' ') }} FCFA</h3>
                <p>Montant Attendu</p>
            </div>
            <div class="stat-box">
                <h3>{{ number_format($stats['montant_restant'] ?? 0, 0, ',', ' ') }} FCFA</h3>
                <p>Montant Restant</p>
            </div>
        </div>
    @endif

    @php
        $groupedPaiements = [];
        foreach ($paiements as $paiement) {
            $filiereNom = $paiement->inscription->filiere->nom;
            $niveauNom = $paiement->inscription->niveau->nom;
            $key = $filiereNom . '|' . $niveauNom;

            if (!isset($groupedPaiements[$key])) {
                $groupedPaiements[$key] = [
                    'filiere' => $filiereNom,
                    'niveau' => $niveauNom,
                    'paiements' => [],
                    'stats' => [
                        'total_paiements' => 0,
                        'montant_total' => 0,
                        'montant_attendu' => 0,
                        'montant_restant' => 0,
                    ],
                ];
            }

            $groupedPaiements[$key]['paiements'][] = $paiement;
            $groupedPaiements[$key]['stats']['total_paiements']++;
            $groupedPaiements[$key]['stats']['montant_total'] += $paiement->montant_paye;
            $groupedPaiements[$key]['stats']['montant_attendu'] += $paiement->montant_a_payer;
            $groupedPaiements[$key]['stats']['montant_restant'] += $paiement->montant_restant;
        }
    @endphp

    @if ($request->has('filiere') && $request->has('niveau'))
        @php
            $filiere = $request->filiere;
            $niveau = $request->niveau;
            $groupKey = $filiere . '|' . $niveau;
            $group = $groupedPaiements[$groupKey] ?? null;
        @endphp
        @if ($group)
            <div class="group-stats">
                <div class="group-stat-box">
                    <h4>{{ $group['stats']['total_paiements'] }}</h4>
                    <p>Paiements</p>
                </div>
                <div class="group-stat-box">
                    <h4>{{ number_format($group['stats']['montant_total'], 0, ',', ' ') }} FCFA</h4>
                    <p>Payé</p>
                </div>
                <div class="group-stat-box">
                    <h4>{{ number_format($group['stats']['montant_attendu'], 0, ',', ' ') }} FCFA</h4>
                    <p>Attendu</p>
                </div>
                <div class="group-stat-box">
                    <h4>{{ number_format($group['stats']['montant_restant'], 0, ',', ' ') }} FCFA</h4>
                    <p>Restant</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Matricule</th>
                        <th style="width: 25%;">Nom & Prénom</th>
                        <th class="text-right" style="width: 18%;">Montant à Payer</th>
                        <th class="text-right" style="width: 18%;">Montant Payé</th>
                        <th class="text-right" style="width: 18%;">Montant Restant</th>
                        <th class="text-center" style="width: 9%;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($group['paiements'] as $paiement)
                        <tr>
                            <td>{{ $paiement->inscription->matricule ?? 'N/A' }}</td>
                            <td>{{ Str::upper($paiement->inscription->nom ?? '') }} {{ Str::title($paiement->inscription->prenom ?? '') }}</td>
                            <td class="text-right">{{ number_format($paiement->montant_a_payer, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($paiement->montant_paye, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($paiement->montant_restant, 0, ',', ' ') }} FCFA</td>
                            <td class="text-center">
                                @if ($paiement->statut === 'complet')
                                    <span class="badge bg-success">Complet</span>
                                @else
                                    <span class="badge bg-warning">Partiel</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 20px; color: #6c757d;">Aucun paiement trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-right"><strong>TOTAL</strong></td>
                        <td class="text-right">{{ number_format($group['stats']['montant_attendu'], 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($group['stats']['montant_total'], 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($group['stats']['montant_restant'], 0, ',', ' ') }} FCFA</td>
                        <td class="text-center">{{ $group['stats']['total_paiements'] }}</td>
                    </tr>
                </tfoot>
            </table>
        @endif
    @else
        @foreach ($groupedPaiements as $key => $group)
            <div class="group-header">
                <h3>{{ $group['filiere'] }} - {{ $group['niveau'] }}</h3>
            </div>

            <div class="group-stats">
                <div class="group-stat-box">
                    <h4>{{ $group['stats']['total_paiements'] }}</h4>
                    <p>Paiements</p>
                </div>
                <div class="group-stat-box">
                    <h4>{{ number_format($group['stats']['montant_total'], 0, ',', ' ') }} FCFA</h4>
                    <p>Payé</p>
                </div>
                <div class="group-stat-box">
                    <h4>{{ number_format($group['stats']['montant_attendu'], 0, ',', ' ') }} FCFA</h4>
                    <p>Attendu</p>
                </div>
                <div class="group-stat-box">
                    <h4>{{ number_format($group['stats']['montant_restant'], 0, ',', ' ') }} FCFA</h4>
                    <p>Restant</p>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Matricule</th>
                        <th style="width: 25%;">Nom & Prénom</th>
                        <th class="text-right" style="width: 18%;">Montant à Payer</th>
                        <th class="text-right" style="width: 18%;">Montant Payé</th>
                        <th class="text-right" style="width: 18%;">Montant Restant</th>
                        <th class="text-center" style="width: 9%;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($group['paiements'] as $paiement)
                        <tr>
                            <td>{{ $paiement->inscription->matricule ?? 'N/A' }}</td>
                            <td>{{ Str::upper($paiement->inscription->nom ?? '') }} {{ Str::title($paiement->inscription->prenom ?? '') }}</td>
                            <td class="text-right">{{ number_format($paiement->montant_a_payer, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($paiement->montant_paye, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($paiement->montant_restant, 0, ',', ' ') }} FCFA</td>
                            <td class="text-center">
                                @if ($paiement->statut === 'complet')
                                    <span class="badge bg-success">Complet</span>
                                @else
                                    <span class="badge bg-warning">Partiel</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center" style="padding: 20px; color: #6c757d;">Aucun paiement trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-right"><strong>TOTAL</strong></td>
                        <td class="text-right">{{ number_format($group['stats']['montant_attendu'], 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($group['stats']['montant_total'], 0, ',', ' ') }} FCFA</td>
                        <td class="text-right">{{ number_format($group['stats']['montant_restant'], 0, ',', ' ') }} FCFA</td>
                        <td class="text-center">{{ $group['stats']['total_paiements'] }}</td>
                    </tr>
                </tfoot>
            </table>
        @endforeach
    @endif
</body>

</html>
