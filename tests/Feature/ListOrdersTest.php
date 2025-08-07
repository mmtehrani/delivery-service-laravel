<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ListOrdersTest extends TestCase
{
    public function test_can_list_orders()
    {
        Order::factory()->count(5)->create([
            'status' => 'Registered'
        ]);

        $response = $this->getJson('/api/orders');

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => ['data']]);
    }

    public function test_can_filter_orders_by_status()
    {
        Order::factory()->create(['barcode' => '1111111111', 'status' => 'Registered']);
        Order::factory()->create(['barcode' => '2222222222', 'status' => 'Delivered']);

        $response = $this->getJson('/api/orders?status=Registered');

        $response->assertStatus(200);
        $response->assertJsonFragment(['barcode' => '1111111111']);
        $response->assertJsonMissing(['barcode' => '2222222222']);
    }
}
