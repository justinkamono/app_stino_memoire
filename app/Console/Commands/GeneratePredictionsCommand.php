<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\PythonIAService;
use Illuminate\Console\Command;

class GeneratePredictionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'predict:generate {--articles=all}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Génère des prédictions IA pour les articles avec 5+ mouvements';

    /**
     * Execute the console command.
     */
    public function handle(PythonIAService $iaService)
    {
        // Récupère les articles avec au moins 5 mouvements
        $query = Article::whereHas('movements', function ($q) {
            $q->selectRaw('article_id')
                ->groupBy('article_id')
                ->havingRaw('count(*) >= 5');
        });

        if ($this->option('articles') !== 'all') {
            $query->limit((int)$this->option('articles'));
        }

        $articles = $query->get();
        $this->info("🔍 {$articles->count()} articles à traiter\n");

        if ($articles->count() === 0) {
            $this->warn('Aucun article trouvé avec 5+ mouvements');
            return 0;
        }

        $successCount = 0;
        $errorCount = 0;

        $bar = $this->output->createProgressBar($articles->count());
        $bar->setFormat(' %current%/%max% [%bar%] %message%');
        $bar->start();

        foreach ($articles as $article) {
            try {
                $result = $iaService->predictStock($article->id);

                if (!isset($result['error']) || !$result['error']) {
                    $successCount++;
                    $bar->setMessage("✓ {$article->item_code}");
                } else {
                    $errorCount++;
                    $bar->setMessage("✗ {$article->item_code}");
                }
            } catch (\Exception $e) {
                $errorCount++;
                $bar->setMessage("✗ {$article->item_code} - Exception");
            }

            $bar->advance();
        }

        $bar->finish();

        $this->line("\n");
        $this->info("=== RÉSULTATS ===");
        $this->line("✓ Succès: {$successCount}");
        $this->line("✗ Erreurs: {$errorCount}");
        $this->line("📊 Taux de succès: " . ($articles->count() > 0 ? round($successCount / $articles->count() * 100) : 0) . "%");

        return 0;
    }
}
