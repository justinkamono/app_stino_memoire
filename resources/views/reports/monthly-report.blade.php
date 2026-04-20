<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport Mensuel - Optimine 243</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #f97316;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #1e293b;
            margin: 0;
            font-size: 28px;
        }
        .period {
            color: #64748b;
            font-size: 16px;
            margin-top: 5px;
        }
        .section {
            margin-top: 30px;
            page-break-inside: avoid;
        }
        .section h2 {
            color: #f97316;
            border-bottom: 2px solid #fed7aa;
            padding-bottom: 10px;
            margin: 0 0 15px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #f97316;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .metrics {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 20px 0;
        }
        .metric {
            flex: 1;
            min-width: 200px;
            padding: 15px;
            background: linear-gradient(135deg, #fed7aa 0%, #ffedd5 100%);
            border-radius: 8px;
            border-left: 4px solid #f97316;
        }
        .metric h3 {
            margin: 0 0 8px 0;
            color: #7c2d12;
            font-size: 12px;
            text-transform: uppercase;
        }
        .metric .value {
            font-size: 24px;
            font-weight: bold;
            color: #1e293b;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📈 Rapport Mensuel</h1>
        <div class="period">{{ 'janvier|février|mars|avril|mai|juin|juillet|août|septembre|octobre|novembre|décembre'->split('|')[$month - 1] }} {{ $year }}</div>
        <p style="color: #94a3b8; margin: 5px 0 0 0;">Généré le {{ $generated_at->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="metrics">
        <div class="metric">
            <h3>Articles Actifs</h3>
            <div class="value">{{ $articles->count() }}</div>
        </div>
        <div class="metric">
            <h3>Mouvements ce mois</h3>
            <div class="value">{{ $movements->count() }}</div>
        </div>
        <div class="metric">
            <h3>Prédictions créées</h3>
            <div class="value">{{ $predictions->count() }}</div>
        </div>
        <div class="metric">
            <h3>Quantité Totale Bougée</h3>
            <div class="value">{{ number_format($movements->sum('quantity'), 0) }}</div>
        </div>
    </div>

    <!-- Prédictions -->
    <div class="section">
        <h2>🤖 Prédictions IA</h2>
        @if($predictions->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Article</th>
                        <th>Demande Prédite</th>
                        <th>Conf.</th>
                        <th>Point Réapprov</th>
                        <th>EOQ</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($predictions as $pred)
                    <tr>
                        <td><strong>{{ $pred->article->name }}</strong></td>
                        <td>{{ $pred->predicted_demand }}</td>
                        <td>{{ number_format($pred->confidence_score, 0) }}%</td>
                        <td>{{ $pred->suggested_reorder_point }}</td>
                        <td>{{ $pred->suggested_eoq }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #94a3b8; font-style: italic;">Aucune prédiction ce mois-ci</p>
        @endif
    </div>

    <!-- Mouvements -->
    <div class="section">
        <h2>📦 Mouvements de Stock</h2>
        @if($movements->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Article</th>
                        <th>Type</th>
                        <th>Quantité</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($movements->take(30) as $movement)
                    <tr>
                        <td>{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->article->name }}</td>
                        <td>{{ $movement->movement_type }}</td>
                        <td>{{ $movement->quantity }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($movements->count() > 30)
                <p style="text-align: center; color: #94a3b8; font-size: 12px; margin-top: 10px;">
                    ... et {{ $movements->count() - 30 }} autres mouvements
                </p>
            @endif
        @else
            <p style="color: #94a3b8; font-style: italic;">Aucun mouvement ce mois-ci</p>
        @endif
    </div>

    <div class="footer">
        <p>Optimine 243 - Système Intelligent de Gestion de Stocks Miniers</p>
        <p>Document confidentiel - Usage interne uniquement</p>
    </div>
</body>
</html>
