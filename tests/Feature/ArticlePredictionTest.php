<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ArticlePredictionTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    public function test_predict_route_stores_prediction_when_ia_service_returns_success()
    {
        Http::fake([
            'http://127.0.0.1:5000/predict/*' => Http::response([
                'error' => false,
                'results' => [
                    'predicted_demand' => 42,
                    'reorder_point' => 15,
                    'suggested_eoq' => 25,
                    'confidence_score' => 0.85,
                ],
            ], 200),
        ]);

        $article = Article::create([
            'item_code' => 'PRED-001',
            'designation' => 'Article prédictible',
            'category' => 'B',
            'unit_price' => 120,
            'lead_time_days' => 7,
            'current_stock' => 10,
            'safety_stock' => 0,
            'is_critical' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->from(route('articles.show', $article))
            ->post(route('articles.predict', $article));

        $response->assertRedirect(route('articles.show', $article));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('predictions', [
            'article_id' => $article->id,
            'predicted_demand' => 42,
            'suggested_reorder_point' => 15,
            'suggested_eoq' => 25,
        ]);
    }

    public function test_predict_route_shows_error_if_ia_service_is_unavailable()
    {
        Http::fake([
            'http://127.0.0.1:5000/predict/*' => Http::response('Service unavailable', 503),
        ]);

        $article = Article::create([
            'item_code' => 'PRED-002',
            'designation' => 'Article IA indisponible',
            'category' => 'C',
            'unit_price' => 75,
            'lead_time_days' => 14,
            'current_stock' => 5,
            'safety_stock' => 0,
            'is_critical' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->from(route('articles.show', $article))
            ->post(route('articles.predict', $article));

        $response->assertRedirect(route('articles.show', $article));
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('predictions', [
            'article_id' => $article->id,
        ]);
    }
}
