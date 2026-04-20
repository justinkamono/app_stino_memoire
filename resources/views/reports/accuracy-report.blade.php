<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport de Précision - Optimine 243</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #06b6d4;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #1e293b;
            margin: 0;
        }
        .header p {
            color: #64748b;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }
        th {
            background-color: #06b6d4;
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
            background-color: #f0f9fa;
        }
        .accuracy-high {
            color: #059669;
            font-weight: bold;
        }
        .accuracy-medium {
            color: #d97706;
            font-weight: bold;
        }
        .accuracy-low {
            color: #dc2626;
            font-weight: bold;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        .summary-box {
            padding: 20px;
            background: linear-gradient(135deg, #cffafe 0%, #ecf0f1 100%);
            border-left: 4px solid #06b6d4;
            border-radius: 4px;
        }
        .summary-box h3 {
            margin: 0 0 10px 0;
            color: #0c4a6e;
            font-size: 12px;
            text-transform: uppercase;
        }
        .summary-box .value {
            font-size: 28px;
            font-weight: bold;
            color: #164e63;
        }
        .bar {
            display: inline-block;
            background: linear-gradient(90deg, #06b6d4, #0891b2);
            height: 6px;
            border-radius: 2px;
            vertical-align: middle;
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
        <h1>📊 Rapport de Précision IA</h1>
        <p>Analyse des Prédictions vs Réalité</p>
        <p>Généré le {{ $generated_at->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <h3>Nombre de Prédictions</h3>
            <div class="value">{{ $predictions->filter(fn($p) => $p['actual_demand'])->count() }}</div>
        </div>
        <div class="summary-box">
            <h3>Confiance Moyenne</h3>
            <div class="value">{{ number_format($predictions->avg('confidence_score'), 1) }}%</div>
        </div>
        <div class="summary-box">
            <h3>Écart Moyen</h3>
            <div class="value">
                @php
                    $diffs = $predictions->map(function($p) {
                        return $p['actual_demand'] > 0 
                            ? abs($p['actual_demand'] - $p['predicted_demand']) / $p['actual_demand'] * 100
                            : 0;
                    })->filter(fn($d) => $d > 0);
                @endphp
                {{ number_format($diffs->avg() ?? 0, 1) }}%
            </div>
        </div>
        <div class="summary-box">
            <h3>Prédictions Fiables</h3>
            <div class="value">{{ $predictions->where('confidence_score', '>=', 85)->count() }}/{{ $predictions->count() }}</div>
        </div>
    </div>

    <h2 style="color: #06b6d4; border-bottom: 2px solid #cffafe; padding-bottom: 10px; margin-top: 30px;">
        Détail des Prédictions
    </h2>

    <table>
        <thead>
            <tr>
                <th>Article</th>
                <th>Prédiction</th>
                <th>Réalité</th>
                <th>Écart</th>
                <th>Confiance</th>
                <th>Précision</th>
            </tr>
        </thead>
        <tbody>
            @foreach($predictions as $pred)
            @php
                $predicted = (int)$pred['predicted_demand'];
                $actual = (int)$pred['actual_demand'];
                $diff = $actual > 0 ? abs($actual - $predicted) / $actual * 100 : 0;
                $confidence = (int)$pred['confidence_score'];
            @endphp
            <tr>
                <td><strong>{{ $pred['article'] }}</strong></td>
                <td>{{ $predicted }} unités</td>
                <td>{{ $actual }} unités</td>
                <td>{{ number_format($diff, 1) }}%</td>
                <td>{{ $confidence }}%</td>
                <td>
                    @if($diff < 10 && $confidence >= 85)
                        <span class="accuracy-high">✓ Excellente</span>
                    @elseif($diff < 20 && $confidence >= 70)
                        <span class="accuracy-medium">◐ Bonne</span>
                    @else
                        <span class="accuracy-low">✗ À améliorer</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Optimine 243 - Analyse de Précision des Prédictions IA</p>
        <p>Les écarts sont calculés comme : |Réalité - Prédiction| / Réalité × 100</p>
    </div>
</body>
</html>
