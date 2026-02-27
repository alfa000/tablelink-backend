<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_list()
    {
        Transaction::factory()->count(30)->create();

        $response = $this->getJson('/api/transactions');
        $response->assertStatus(200)
                 ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_filter_by_buyer_seller_item_and_period()
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $item = Item::factory()->create();

        // create a transaction that matches
        Transaction::factory()->create([
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'item_id' => $item->id,
            'created_at' => now(),
        ]);

        $response = $this->getJson("/api/transactions?buyer={$buyer->id}&seller={$seller->id}&item={$item->id}&period=daily");
        $response->assertStatus(200)
                 ->assertJsonFragment(['buyer_id' => $buyer->id]);
    }

    public function test_show_transaction()
    {
        $transaction = Transaction::factory()->create();

        $response = $this->getJson("/api/transactions/{$transaction->id}");
        $response->assertStatus(200)
                 ->assertJson(['id' => $transaction->id]);
    }

    public function test_create_update_and_delete_transaction()
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();
        $item = Item::factory()->create();

        $payload = [
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'item_id' => $item->id,
            'quantity' => 5,
            'price' => 100,
        ];

        $response = $this->postJson('/api/transactions', $payload);
        $response->assertStatus(201)
                 ->assertJsonFragment(['quantity' => 5]);

        $id = $response->json('id');

        $update = ['quantity' => 10];
        $response = $this->patchJson("/api/transactions/{$id}", $update);
        $response->assertStatus(200)
                 ->assertJsonFragment(['quantity' => 10]);

        $this->deleteJson("/api/transactions/{$id}")->assertStatus(204);
    }
}
