<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_metrics()
    {
        Transaction::factory()->count(5)->create(['created_at' => now()]);

        $response = $this->getJson('/api/metrics/transactions?period=daily');
        $response->assertStatus(200)
                 ->assertJsonStructure([['period', 'count', 'volume']]);
    }

    public function test_trending_items()
    {
        Transaction::factory()->count(3)->create();
        $response = $this->getJson('/api/metrics/items/trending?limit=2');
        $response->assertStatus(200)
                 ->assertJsonCount(2);
    }

    public function test_user_activity_and_relations()
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $item = Item::factory()->create();

        Transaction::factory()->create([
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'item_id' => $item->id,
        ]);

        $response = $this->getJson("/api/metrics/users/{$buyer->id}/activity?role=buyer");
        $response->assertStatus(200)
                 ->assertJsonCount(1);

        $response = $this->getJson("/api/relations/buyer/{$buyer->id}/sellers");
        $response->assertStatus(200)
                 ->assertJsonStructure([['seller', 'transactions']]);

        $response = $this->getJson("/api/relations/seller/{$seller->id}/buyers");
        $response->assertStatus(200)
                 ->assertJsonStructure([['buyer', 'transactions']]);

        $response = $this->getJson("/api/relations/item/{$item->id}/participants");
        $response->assertStatus(200)
                 ->assertJsonStructure(['buyers', 'sellers']);
    }
}
