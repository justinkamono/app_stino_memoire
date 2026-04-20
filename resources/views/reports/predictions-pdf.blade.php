<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des Prédictions IA</title>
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
        }
        .header p {
            color: #64748b;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f97316;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        .stat-box {
            flex: 1;
            padding: 15px;
            background-color: #f8fafc;
            border-left: 4px solid #f97316;
            border-radius: 4px;
        }
        .stat-box h3 {
            margin: 0 0 10px 0;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
        }
        .stat-box .value {
            font-size: 24px;
            font-weight: bold;
            color: #1e293b;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 Rapport des Prédictions IA</h1>
        <p>Optimine 243 - Gestion Intelligente de Stocks</p>
        <p>Généré le {{ $generated_at->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <h3>Total des Prédictions</h3>
            <div class="value">{{ $predictions->count() }}</div>
        </div>
        <div class="stat-box">
            <h3>Confiance Moyenne</h3>
            <div class="value">{{ number_format($predictions->avg('confidence_score'), 1) }}%</div>
        </div>
        <div class="stat-box">
            <h3>Demande Totale Prédite</h3>
            <div class="value">{{ number_format($predictions->sum('predicted_demand'), 0) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Article</th>
                <th>Demande Prédite</th>
                <th>Point de Réapprov</th>
                <th>EOQ Suggéré</th>
                <th>Confiance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($predictions as $prediction)
            <tr>
                <td>{{ $prediction->prediction_date->format('d/m/Y') }}</td>
                <td><strong>{{ $prediction->article->name }}</strong></td>
                <td>{{ $prediction->predicted_demand }} unités</td>
                <td>{{ $prediction->suggested_reorder_point }} unités</td>
                <td>{{ $prediction->suggested_eoq }} unités</td>
                <td>
                    <strong>{{ number_format($prediction->confidence_score, 1) }}%</strong>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Ce rapport a été généré automatiquement par Optimine 243</p>
        <p>Données confidentielles - Usage interne uniquement</p>
    </div>
</body>
</html>
