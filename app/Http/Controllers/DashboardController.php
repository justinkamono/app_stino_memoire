<?php

namespace App\Http\Controllers;

use App\Services\PythonIAService;
use App\Models\Article;
use App\Models\Movement;
use App\Models\Prediction;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $pythonIAService;

    public function __construct(PythonIAService $pythonIAService)
    {
        $this->pythonIAService = $pythonIAService;
    }

    /**
     * Affiche le dashboard avec l'état du service Python
     */
    public function index(): View
    {
        $pythonServiceStatus = $this->pythonIAService->checkServiceStatus();

        // Statistiques générales sur le Catalogue JDE (table stocks)
        $totalArticles = \App\Models\Stock::count();
        $activeArticles = \App\Models\Stock::where('stock_on_hand', '>', 0)->count();
        $totalStockValue = \App\Models\Stock::sum('inventory_value');
        $criticalArticles = \App\Models\Stock::whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')->count();
        $lowStockArticles = \App\Models\Stock::where('stock_on_hand', '<=', 10)->count();
        $rupturesCount = \App\Models\Stock::where('stock_on_hand', 0)->count();

        // ══════════════════════════════════════════════════════════
        // DONNÉES POUR LE RAPPORT EXÉCUTIF IA
        // ══════════════════════════════════════════════════════════
        $totalAnalyzed = \App\Models\Stock::count();
        
        $urgentRuptures = \App\Models\Stock::where('stock_on_hand', '<=', 0)
                                           ->where(function ($query) {
                                               // Si l'IA a prédit une demande > 0
                                               $query->where('ai_predicted_demand', '>', 0)
                                                     // Ou si le point de commande est > 0
                                                     ->orWhere('calculated_reorder_point', '>', 0)
                                                     // Ou si l'IA n'est pas encore passée, on se fie à l'historique
                                                     ->orWhere(function($q) {
                                                         $q->whereNull('ai_predicted_demand')
                                                           ->where('avg_monthly_consumption', '>', 0);
                                                     });
                                           })
                                           ->count();

        // Inactifs: stock <= 0 et aucune demande/ROP
        $inactiveCount = \App\Models\Stock::where('stock_on_hand', '<=', 0)
                                          ->where(function($query) {
                                              $query->where(function($q) {
                                                  $q->whereNotNull('ai_predicted_demand')
                                                    ->where('ai_predicted_demand', '<=', 0)
                                                    ->where('calculated_reorder_point', '<=', 0);
                                              })->orWhere(function($q) {
                                                  $q->whereNull('ai_predicted_demand')
                                                    ->where(function($sub) {
                                                        $sub->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                                                    })
                                                    ->where(function($sub) {
                                                        $sub->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                                                    });
                                              });
                                          })->count();

        $underRop = \App\Models\Stock::where('stock_on_hand', '>', 0)
                                     ->whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')
                                     ->count();

        $deadStockCount = \App\Models\Stock::where('stock_on_hand', '>', 0)
                                           ->where(function($query) {
                                               $query->where(function($q) {
                                                   $q->whereNotNull('ai_predicted_demand')
                                                     ->where('ai_predicted_demand', '<=', 0)
                                                     ->where('calculated_reorder_point', '<=', 0);
                                               })->orWhere(function($q) {
                                                   $q->whereNull('ai_predicted_demand')
                                                     ->where(function($sub) {
                                                         $sub->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                                                     })
                                                     ->where(function($sub) {
                                                         $sub->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                                                     });
                                               });
                                           })->count();
                                           
        // Sains: stock > 0, au-dessus du ROP, et avec une certaine demande/consommation
        $activeHealthy = max(0, \App\Models\Stock::where('stock_on_hand', '>', 0)->count() - $underRop - $deadStockCount);
                                           
        $totalEOQToOrder = \App\Models\Stock::whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')
                                            ->sum('calculated_eoq');
                                           
        $topUrgentArticles = \App\Models\Stock::where('stock_on_hand', '<=', 0)
                                           ->where(function ($query) {
                                               $query->where('ai_predicted_demand', '>', 0)
                                                     ->orWhere('calculated_reorder_point', '>', 0)
                                                     ->orWhere(function($q) {
                                                         $q->whereNull('ai_predicted_demand')
                                                           ->where('avg_monthly_consumption', '>', 0);
                                                     });
                                           })
                                           ->orderByDesc('calculated_reorder_point')
                                           ->limit(5)
                                           ->get();

        $topUnderRop = \App\Models\Stock::where('stock_on_hand', '>', 0)
                                        ->whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')
                                        ->orderBy('stock_on_hand', 'asc')
                                        ->limit(5)
                                        ->get();

        $topInactive = \App\Models\Stock::where('stock_on_hand', '<=', 0)
                                        ->where(function($query) {
                                            $query->where(function($q) {
                                                $q->whereNotNull('ai_predicted_demand')
                                                  ->where('ai_predicted_demand', '<=', 0)
                                                  ->where('calculated_reorder_point', '<=', 0);
                                            })->orWhere(function($q) {
                                                $q->whereNull('ai_predicted_demand')
                                                  ->where(function($sub) {
                                                      $sub->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                                                  })
                                                  ->where(function($sub) {
                                                      $sub->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                                                  });
                                            });
                                        })
                                        ->orderBy('article_code', 'asc')
                                        ->limit(5)
                                        ->get();

        $topDead = \App\Models\Stock::where('stock_on_hand', '>', 0)
                                    ->where(function($query) {
                                        $query->where(function($q) {
                                            $q->whereNotNull('ai_predicted_demand')
                                              ->where('ai_predicted_demand', '<=', 0)
                                              ->where('calculated_reorder_point', '<=', 0);
                                        })->orWhere(function($q) {
                                            $q->whereNull('ai_predicted_demand')
                                              ->where(function($sub) {
                                                  $sub->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                                              })
                                              ->where(function($sub) {
                                                  $sub->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                                              });
                                        });
                                    })
                                    ->orderByDesc('stock_on_hand')
                                    ->limit(5)
                                    ->get();

        // Derniers imports (historique)
        $recentImports = \App\Models\ImportHistory::orderBy('created_at', 'desc')->limit(5)->get();

        // Mouvements récents (5 derniers)
        $recentMovements = \App\Models\Movement::with('article')
            ->orderBy('transaction_date', 'desc')
            ->limit(5)
            ->get();

        // Articles en rupture imminente
        $criticalAlerts = \App\Models\Stock::whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')
            ->orderBy('stock_on_hand', 'asc')
            ->limit(5)
            ->get();

        // Prédictions actives
        $activePredictions = \App\Models\Prediction::where('target_period', '>', now())
            ->orderBy('target_period', 'asc')
            ->limit(3)
            ->get();

        // Dernière prédiction
        $latestPrediction = \App\Models\Prediction::orderBy('prediction_date', 'desc')->first();

        // Données pour le graphique de tendance (derniers mouvements sur 30 jours)
        $chartData = \App\Models\Movement::selectRaw('DATE(transaction_date) as date, SUM(quantity) as total_quantity')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->pluck('total_quantity', 'date')
            ->toArray();

        // Calcul de la précision IA
        $aiAccuracyPercentage = floatval(config('services.python_ia.model_accuracy', 91.17));

        // ══════════════════════════════════════════════════════════
        // DONNÉES POUR LE DASHBOARD PREMIUM (MASTERPIECE)
        // ══════════════════════════════════════════════════════════
        // Estimation de l'économie (15% de la valeur d'inventaire totale pour la démo)
        $potentialSavings = $totalStockValue * 0.15;

        // Mock data pour le graphique "Projection de Santé du Stock" (Sur 6 mois par exemple)
        $masterpieceChartData = [
            'labels' => ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
            'historical' => [120, 150, 110, 180, 140, 160, null, null, null, null, null, null],
            'predicted' => [null, null, null, null, null, 160, 175, 130, 190, 165, 185, 150],
            'rop' => array_fill(0, 12, 100), // Ligne pointillée à 100
            'safety_stock' => array_fill(0, 12, 50), // Zone grisée à 50
        ];

        // ══════════════════════════════════════════════════════════
        // DONNÉES PAR MAGASIN POUR L'ADMIN
        // ══════════════════════════════════════════════════════════
        $warehousesStats = [];
        if (auth()->check() && auth()->user()->role === 'admin') {
            $warehouses = \App\Models\Stock::select('warehouse')->whereNotNull('warehouse')->distinct()->pluck('warehouse');

            foreach ($warehouses as $warehouse) {
                $wUrgent = \App\Models\Stock::where('warehouse', $warehouse)
                                            ->where('stock_on_hand', '<=', 0)
                                            ->where(function ($query) {
                                                $query->where('ai_predicted_demand', '>', 0)
                                                      ->orWhere('calculated_reorder_point', '>', 0)
                                                      ->orWhere(function($q) {
                                                          $q->whereNull('ai_predicted_demand')
                                                            ->where('avg_monthly_consumption', '>', 0);
                                                      });
                                            })->count();
                                            
                $wUnderRop = \App\Models\Stock::where('warehouse', $warehouse)
                                              ->where('stock_on_hand', '>', 0)
                                              ->whereColumn('stock_on_hand', '<=', 'calculated_reorder_point')
                                              ->count();
                                              
                $wDead = \App\Models\Stock::where('warehouse', $warehouse)
                                          ->where('stock_on_hand', '>', 0)
                                          ->where(function($query) {
                                              $query->where(function($q) {
                                                  $q->whereNotNull('ai_predicted_demand')
                                                    ->where('ai_predicted_demand', '<=', 0)
                                                    ->where('calculated_reorder_point', '<=', 0);
                                              })->orWhere(function($q) {
                                                  $q->whereNull('ai_predicted_demand')
                                                    ->where(function($sub) {
                                                        $sub->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                                                    })
                                                    ->where(function($sub) {
                                                        $sub->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                                                    });
                                              });
                                          })->count();
                                          
                $wInactiveTotal = \App\Models\Stock::where('warehouse', $warehouse)
                                                   ->where('stock_on_hand', '<=', 0)
                                                   ->where(function($query) {
                                                       $query->where(function($q) {
                                                           $q->whereNotNull('ai_predicted_demand')
                                                             ->where('ai_predicted_demand', '<=', 0)
                                                             ->where('calculated_reorder_point', '<=', 0);
                                                       })->orWhere(function($q) {
                                                           $q->whereNull('ai_predicted_demand')
                                                             ->where(function($sub) {
                                                                 $sub->whereNull('calculated_reorder_point')->orWhere('calculated_reorder_point', '<=', 0);
                                                             })
                                                             ->where(function($sub) {
                                                                 $sub->whereNull('avg_monthly_consumption')->orWhere('avg_monthly_consumption', '<=', 0);
                                                             });
                                                       });
                                                   })->count();
                $wInactive = $wInactiveTotal;

                $wTotalStockGtZero = \App\Models\Stock::where('warehouse', $warehouse)
                                                      ->where('stock_on_hand', '>', 0)->count();
                $wHealthy = max(0, $wTotalStockGtZero - $wUnderRop - $wDead);

                $totalArticlesW = $wHealthy + $wUnderRop + $wUrgent + $wInactive + $wDead;
                if ($totalArticlesW > 0) {
                    $warehousesStats[$warehouse] = [
                        'healthy' => $wHealthy,
                        'under_rop' => $wUnderRop,
                        'urgent' => $wUrgent,
                        'inactive' => $wInactive,
                        'dead' => $wDead,
                        'total' => $totalArticlesW
                    ];
                }
            }
        }

        return view('dashboard', [
            'warehousesStats' => $warehousesStats ?? null,
            'pythonServiceStatus' => $pythonServiceStatus,
            'totalArticles' => $totalArticles,
            'activeArticles' => $activeArticles,
            'criticalArticles' => $criticalArticles,
            'rupturesCount' => $rupturesCount,
            'totalStockValue' => $totalStockValue,
            'potentialSavings' => $potentialSavings,
            'masterpieceChartData' => $masterpieceChartData,
            
            // Pour le rapport exécutif
            'totalAnalyzed' => $totalAnalyzed,
            'inactiveCount' => $inactiveCount,
            'urgentRuptures' => $urgentRuptures,
            'underRop' => $underRop,
            'activeHealthy' => $activeHealthy,
            'totalEOQToOrder' => $totalEOQToOrder,
            'deadStockCount' => $deadStockCount,
            
            // Top lists
            'topUrgentArticles' => $topUrgentArticles,
            'topUnderRop' => $topUnderRop,
            'topInactive' => $topInactive,
            'topDead' => $topDead,

            'recentImports' => $recentImports,
            'recentMovements' => $recentMovements,
            'criticalAlerts' => $criticalAlerts,
            'aiAccuracyPercentage' => $aiAccuracyPercentage,
            'activePredictions' => $activePredictions,
            'latestPrediction' => $latestPrediction,
            'chartData' => $chartData,
        ]);
    }

    /**
     * Exporte les prédictions des stocks en Excel
     */
    public function exportStocksPredictions()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\StocksPredictionsExport, 'rapport_stocks_predictions_' . date('Y-m-d_H-i-s') . '.xlsx');
    }
}
