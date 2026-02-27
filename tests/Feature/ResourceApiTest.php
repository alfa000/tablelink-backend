<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_crud()
    {
        $payload = ['name' => 'Jane Doe', 'email' => 'jane@example.com', 'password' => 'secret'];
        $res = $this->postJson('/api/users', $payload);
        $res->assertStatus(201)->assertJsonFragment(['email' => 'jane@example.com']);

        $id = $res->json('id');
        $this->getJson("/api/users/{$id}")->assertStatus(200);
        $this->patchJson("/api/users/{$id}", ['name' => 'Jane D'])->assertStatus(200);
        $this->deleteJson("/api/users/{$id}")->assertStatus(204);
    }

    public function test_item_crud()
    {
        $payload = ['item_code'=>'XYZ1','item_name'=>'Test','minimum_price'=>10,'maximum_price'=>20];
        $res = $this->postJson('/api/items', $payload);
        $res->assertStatus(201)->assertJsonFragment(['item_code'=>'XYZ1']);

        $id = $res->json('id');
        $this->getJson("/api/items/{$id}")->assertStatus(200);
        $this->patchJson("/api/items/{$id}", ['item_name'=>'New'])->assertStatus(200);
        $this->deleteJson("/api/items/{$id}")->assertStatus(204);
    }
}
