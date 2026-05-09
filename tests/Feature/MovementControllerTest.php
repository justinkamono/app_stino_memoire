<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Movement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovementControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_store_creates_movement_and_updates_article_stock()
    {
        $article = Article::create([
            'item_code' => 'TEST-001',
            'designation' => 'Article test',
            'category' => 'C',
            'unit_price' => 100,
            'lead_time_days' => 10,
            'current_stock' => 0,
            'safety_stock' => 0,
            'is_critical' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('movements.store'), [
                'article_id' => $article->id,
                'quantity' => 15,
                'movement_type' => 'entree',
                'transaction_date' => now()->format('Y-m-d H:i:s'),
                'production_tonnage' => 2.5,
                'reference_jde' => 'JDE-TEST-001',
            ]);

        $response->assertRedirect(route('movements.index'));
        
        $this->assertDatabaseHas('movements', [
            'article_id' => $article->id,
            'quantity' => 15,
            'movement_type' => 'entree',
            'reference_jde' => 'JDE-TEST-001',
        ]);

        $this->assertEquals(15, $article->fresh()->current_stock);
        
        $this->assertDatabaseHas('movement_histories', [
            'article_id' => $article->id,
            'action' => 'created',
            'quantity' => 15,
            'movement_type' => 'entree',
            'stock_before' => 0,
            'stock_after' => 15,
        ]);
    }

    public function test_update_adjusts_article_stock()
    {
        $article = Article::create([
            'item_code' => 'TEST-002',
            'designation' => 'Update test',
            'category' => 'A',
            'unit_price' => 50,
            'lead_time_days' => 5,
            'current_stock' => 5,  // Start with 5
            'safety_stock' => 0,
            'is_critical' => false,
        ]);

        $movement = Movement::create([
            'article_id' => $article->id,
            'quantity' => 5,
            'movement_type' => 'entree',
            'transaction_date' => now()->subDay(),
            'production_tonnage' => 1.5,
            'reference_jde' => 'JDE-UPD-001',
        ]);

        // When we update to sortie 8: 5 - 5 (reverse old) = 0, then 0 - 8 = -8 is wrong
        // Let's simulate it with more stock: if stock is 10 and we remove 5 we get 5, then remove 8 we'd go negative
        // Better test: start with 15 so 15 - 5 = 10, then 10 - 8 = 2
        $article->update(['current_stock' => 15]);

        $response = $this->actingAs($this->user)
            ->patch(route('movements.update', $movement), [
                'article_id' => $article->id,
                'quantity' => 8,
                'movement_type' => 'sortie',
                'transaction_date' => now()->format('Y-m-d H:i:s'),
                'production_tonnage' => 2.0,
                'reference_jde' => 'JDE-UPD-002',
            ]);

        $response->assertRedirect(route('movements.index'));
        
        $article->refresh();
        $this->assertEquals(2, $article->current_stock);
        
        $this->assertDatabaseHas('movement_histories', [
            'movement_id' => $movement->id,
            'action' => 'updated',
            'quantity' => 8,
            'movement_type' => 'sortie',
        ]);
    }

    public function test_destroy_restores_article_stock()
    {
        $article = Article::create([
            'item_code' => 'REST-001',
            'designation' => 'Delete test',
            'category' => 'B',
            'unit_price' => 75,
            'lead_time_days' => 7,
            'current_stock' => 20,
            'safety_stock' => 0,
            'is_critical' => false,
        ]);

        $movement = Movement::create([
            'article_id' => $article->id,
            'quantity' => 10,
            'movement_type' => 'entree',
            'transaction_date' => now()->subHour(),
            'production_tonnage' => 0.0,
            'reference_jde' => 'JDE-REST-001',
        ]);

        $response = $this->actingAs($this->user)
            ->delete(route('movements.destroy', $movement));

        $response->assertRedirect(route('movements.index'));
        
        $this->assertDatabaseMissing('movements', ['id' => $movement->id]);
        $this->assertEquals(10, $article->fresh()->current_stock);
        
        // Check that history was recorded with article_id at least (movement_id will be null due to FK constraint)
        $this->assertDatabaseHas('movement_histories', [
            'article_id' => $article->id,
            'action' => 'deleted',
            'quantity' => 10,
        ]);
    }

    public function test_validation_rejects_invalid_movement_type()
    {
        $article = Article::create([
            'item_code' => 'VALID-001',
            'designation' => 'Validation test',
            'category' => 'C',
            'unit_price' => 100,
            'lead_time_days' => 10,
            'current_stock' => 0,
            'safety_stock' => 0,
            'is_critical' => false,
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('movements.store'), [
                'article_id' => $article->id,
                'quantity' => 15,
                'movement_type' => 'invalid',
                'transaction_date' => now()->format('Y-m-d H:i:s'),
            ]);

        $response->assertSessionHasErrors('movement_type');
        $this->assertDatabaseMissing('movements', [
            'article_id' => $article->id,
        ]);
    }

    public function test_validation_requires_article_id()
    {
        $response = $this->actingAs($this->user)
            ->post(route('movements.store'), [
                'quantity' => 15,
                'movement_type' => 'entree',
                'transaction_date' => now()->format('Y-m-d H:i:s'),
            ]);

        $response->assertSessionHasErrors('article_id');
        $this->assertEquals(0, Movement::count());
    }
}
