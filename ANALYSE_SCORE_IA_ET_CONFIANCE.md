# 📊 Analyse: Calcul du Score IA et de la Confiance

## 📍 Vue d'ensemble

Votre application utilise un **système d'ensemble de modèles (Ensemble Learning)** avec trois algorithmes puissants pour prédire la demande et calculer des scores de confiance. Le calcul se déploie sur deux niveaux:

1. **Niveau Python/Flask** (microservice: `/kamoa-copper-optimization/src/`)
2. **Niveau Laravel/PHP** (application principale: `app/Services/PythonIAService.php`)

---

## 🔬 Architecture du Modèle IA

### Algorithmes utilisés (Ensemble Model)

Votre système combine **3 modèles** pour améliorer la précision:

| Modèle | Configuration | Objectif |
|--------|-------------|----------|
| **Random Forest** | 300 estimators, max_depth=15 | Capture les relations non-linéaires complexes |
| **XGBoost** | 200 estimators, max_depth=7 | Améliore les prédictions via boosting |
| **Gradient Boosting** | 200 estimators, max_depth=5 | Réduit les erreurs itérativement |

**Agrégation:** Les 3 modèles votent pour prédire la demande finale ✅

---

##  Calcul du Score IA (Confidence Score)

###  Formule Principale

```
confidence_score = Model.score(X, y)
confidence_score = max(0.0, min(1.0, confidence_score))
```

**Détails:**
- Utilise le **coefficient R²** (R-squared) du modèle
- Plage: **0.0 à 1.0** (0% à 100% de confiance)
- Clampé entre 0 et 1 pour éviter les valeurs invalides

### Interprétation

| Score | Signification | Action |
|-------|---------------|--------|
| **0.90+** | 🟢 Confiance très élevée | Suivre les recommandations |
| **0.75-0.89** | 🟡 Bonne confiance | Valider avec le contexte |
| **0.50-0.74** | 🟠 Confiance modérée | Utiliser comme indicateur |
| **< 0.50** | 🔴 Confiance faible | Données insuffisantes |

### Conditions pour une Bonne Confiance

1. **Minimum 10 mouvements de stock** requis
2. **Qualité des données:** Pas trop de valeurs manquantes
3. **Cohérence temporelle:** Données bien distribuées dans le temps
4. **Stabilité:** Patterns prévisibles dans les données historiques

---

## Calcul de la Prédiction de Demande

### Processus Complet

```python
# 1️ EXTRACTION DES DONNÉES
SELECT m.quantity, m.transaction_date, m.production_tonnage, a.unit_price, a.lead_time_days
FROM movements m
JOIN articles a ON m.article_id = a.id
ORDER BY m.transaction_date ASC
```

### 2 **PRÉPARATION DES FEATURES**

#### Features Climatiques:
- `temperature` (°C)
- `humidity` (%)
- `rainfall` (mm)
- `wind_speed` (km/h)
- `pressure` (hPa)

#### Features Temporelles:
- `day_of_week` (0=lundi, 6=dimanche)
- `month` (1-12)
- `is_holiday` (0 ou 1)

#### Features Dérivées Créées:
```python
df['temp_squared'] = temperature² 
df['temp_humidity_interaction'] = temperature × humidity
df['has_rain'] = (rainfall > 0) ? 1 : 0
```

### 3️**VALIDATION CROISÉE (Cross-Validation)**

```python
cv_scores = cross_val_score(ensemble, X, y, cv=5, scoring='r2')
# 5-fold validation pour éviter l'overfitting
# R² moyen donné pour chaque fold
```

### 4️**ENTRAÎNEMENT DU MODÈLE**

```python
ensemble.fit(X, y)
# Combine les 3 modèles via VotingRegressor
# Moyenne des prédictions des 3 algorithmes
```

### 5️ **PRÉDICTION**

```python
prediction = ensemble.predict(X_pred)[0]
predicted_demand = round(prediction, 2)
```

---

## 📊 Indicateurs de Stock Calculés

En plus du score IA, votre système génère des métriques utiles:

### A. Stock de Sécurité
```
safety_stock = predicted_demand × 0.20
# 20% de la consommation prévue pour les imprévus
```

### B. Point de Commande (Reorder Point)
```
daily_demand = predicted_demand / 30
reorder_point = (daily_demand × lead_time_days) + safety_stock
# Quand commander pour ne pas rupture de stock?
```

### C. Quantité Économique (EOQ - Economic Order Quantity)
```
EOQ = √((2 × annual_demand × ordering_cost) / holding_cost)
# Quantité idéale pour minimiser les coûts totaux
```

---

##  Recommandations Générées

Basées sur la **moyenne et l'écart-type** des demandes historiques:

```python
mean_demand = df['quantity'].mean()
std_demand = df['quantity'].std()
```

| Condition | Recommandation | Urgence |
|-----------|----------------|---------|
| `prediction > mean + std` | 🔴 AUGMENTER STOCK | HIGH |
| `mean < prediction < mean + std` | 🟡 AUGMENTER STOCK | MEDIUM |
| `prediction ≤ mean` | 🟢 STOCK NORMAL | LOW |

---

## 🔌 Flux de Calcul: Laravel → Python

### Diagramme du Flux Complet

```
REQUEST GET /predict/{id}
         ↓
LARAVEL Controller
  ↓ (call PythonIAService)
  ↓
PYTHON Microservice (Flask)
  ├─ 1. Charger/Entraîner modèle ensemble
  │   ├─ Random Forest (300 estimators)
  │   ├─ XGBoost (200 estimators)  
  │   └─ Gradient Boosting (200 estimators)
  ├─ 2. Préparer features (climatiques + temporelles + dérivées)
  ├─ 3. Prédire & Confiance (R² score)
  └─ 4. Calculer indicateurs (Safety Stock, Reorder Point, EOQ)
         ↓
RESPONSE JSON avec scores
         ↓
LARAVEL (PythonIAService.php)
  ├─ Récupère confidence_score de Python
  └─ Appelle deriveConfidenceScore() pour arrondir
         ↓
LARAVEL Predictions Model
  └─ Stocke en base de données
```

### Étape 1: Laravel appelle Flask (PythonIAService.php)

```php
$response = Http::timeout(30)
    ->get("{$this->baseUrl}/predict/{$articleId}");
```

**Endpoint Python:** `GET /api/prediction/predict/<article_id>`

### Étape 2: Flask retourne les résultats

```json
{
  "error": false,
  "results": {
    "article_id": 5,
    "predicted_demand_next_month": 1250.45,
    "confidence_score": 0.87,
    "safety_stock": 250,
    "reorder_point": 2100,
    "suggested_eoq": 1840,
    "model_confidence": 0.87,
    "factors_considered": {
      "temperature": 25.5,
      "humidity": 65.0,
      "rainfall": null,
      ...
    }
  }
}
```

### Étape 3: Laravel Dérive le Score de Confiance

**Logique en PHP (PythonIAService.php):**

```php
private function deriveConfidenceScore(int $articleId, array $results): float
{
    $confidence = $results['confidence_score'] ?? $results['model_confidence'] ?? null;
    
    $confidenceValue = $confidence !== null ? abs((float) $confidence) : 0.0;
    
    // 🔄 Si le score n'existe pas: calcul secondaire basé sur l'historique
    if ($confidenceValue === 0.0) {
        $article = Article::withCount('movements')->find($articleId);
        $count = $article?->movements_count ?? 0;
        
        if ($count >= 5) {
            // Formule: confiance croissante avec le nombre de mouvements
            $confidenceValue = min(1.0, 0.15 + 0.1 * ($count - 5));
        }
    }
    
    return (float) round(min(1.0, max(0.0, $confidenceValue)) * 100, 2);
}
```

**Interprétation du calcul secondaire:**
- **Minimum 5 mouvements** requis
- **Score de base:** 15% (0.15)
- **Bonus par mouvement:** +10% (0.1) pour chaque mouvement supplémentaire
- **Maximum:** 100% (1.0)

**Exemple:**
- 5 mouvements → 15%
- 6 mouvements → 25%
- 10 mouvements → 65%
- 15+ mouvements → 100% (plafond)

### Étape 4: Laravel stocke en base de données

Les résultats sont sauvegardés dans la table **Predictions**:

```php
Prediction::create([
    'article_id' => $articleId,
    'prediction_date' => now(),
    'target_period' => now()->addMonth()->startOfMonth(),
    'predicted_demand' => (int) round($predictedDemand),
    'suggested_reorder_point' => $results['reorder_point'] ?? 0,
    'predicted_safety_stock' => $results['safety_stock'] ?? 0,
    'suggested_eoq' => $results['suggested_eoq'] ?? 0,
    'confidence_score' => $this->deriveConfidenceScore($articleId, $results),
]);
```

---

## Facteurs Affectant la Confiance

###  Augmentent la Confiance
- ✓ Plus de 100 mouvements historiques
- ✓ Données régulièrement distribuées
- ✓ Patterns stables et répétitifs
- ✓ Peu de valeurs aberrantes (outliers)
- ✓ Facteurs climatiques bien corrélés

### Diminuent la Confiance
- ✗ Moins de 10 mouvements
- ✗ Données manquantes (gaps temporels)
- ✗ Changements soudains de patterns
- ✗ Valeurs aberrantes non expliquées
- ✗ Nouvel article sans historique

---

##  Validation des Paramètres d'Entrée

### Plages Acceptées

| Paramètre | Min | Max | Unité |
|-----------|-----|-----|-------|
| temperature | -50 | 60 | °C |
| humidity | 0 | 100 | % |
| rainfall | 0 | ∞ | mm |
| wind_speed | 0 | ∞ | km/h |
| pressure | 800 | 1100 | hPa |
| day_of_week | 0 | 6 | (lundi-dimanche) |
| month | 1 | 12 | (janvier-décembre) |
| is_holiday | 0 | 1 | (booléen) |

---

## 🔍 Diagnostic: Pourquoi Faible Confiance?

### Checklist

```
1. Article a-t-il au moins 10 mouvements? ➜ Vérifier dans table movements
2. Les dates sont-elles bien formées? ➜ SELECT COUNT(DISTINCT DATE(transaction_date))
3. Y a-t-il des patterns temporels? ➜ Analyser la variance par mois
4. Les features climatiques sont-elles remplies? ➜ SELECT COUNT(*) WHERE temperature IS NULL
5. Le lead_time_days est-il réaliste? ➜ Vérifier table articles
```

### Requête SQL de Diagnostic

```sql
SELECT 
  a.id,
  a.name,
  COUNT(m.id) as movement_count,
  MIN(m.transaction_date) as oldest_date,
  MAX(m.transaction_date) as newest_date,
  DATEDIFF(MAX(m.transaction_date), MIN(m.transaction_date)) as days_span,
  AVG(m.quantity) as avg_quantity,
  STDDEV(m.quantity) as quantity_std
FROM articles a
LEFT JOIN movements m ON a.id = m.article_id
WHERE a.id = ?
GROUP BY a.id;
```

---

## 🎓 Points Clés à Retenir

1. **Confiance = R² Score:** Indique la qualité prédictive du modèle
2. **Ensemble de 3 modèles:** Réduit le risque d'erreur via le vote
3. **Features multi-domaines:** Climat + Temps + Historique = Prédiction solide
4. **Besoin de 10+ mouvements:** Minimum pour une fiabilité acceptable
5. **Stockage en base:** Permet de tracker l'historique des prédictions

---

##  Pour Améliorer la Confiance

1. **Collecter plus de données** historiques (min 100+ mouvements)
2. **Enrichir les features climatiques** (capteurs précis)
3. **Ajouter des événements externes** (campagnes marketing, changements tarifaires)
4. **Réentraîner régulièrement** le modèle (mensuellement)
5. **Valider les outliers** - corriger ou exclure les données aberrantes

---

**Dernière mise à jour:** 15 mai 2026 | **Version:** 2.0.0
