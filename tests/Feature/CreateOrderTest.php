<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    // use RefreshDatabase;

    public function test_can_create_order_with_valid_data()
    {
        $payload = [
             "sender_name" => "Mohammad",
            "sender_mobile" => "09123456789",
            "sender_address" => "Tehranو,Azadi",
            "receiver_name" => "Mahdi",
            "receiver_mobile" => "09351234567",
            "receiver_address" => "Mashhad, falake Ab",
            "parcel_weight" => 1.5,
            "barcode" => "1234567895"
        ];

        $response = $this->postJson('/api/orders', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('orders', ['barcode' => '1234567895']);
    }

    public function test_invalid_barcode_is_rejected()
    {
        $payload = [
            "sender_name" => "Mohammad",
            "sender_mobile" => "09123456789",
            "sender_address" => "Tehranو,Azadi",
            "receiver_name" => "Mahdi",
            "receiver_mobile" => "09351234567",
            "receiver_address" => "Mashhad, falake Ab",
            "parcel_weight" => 1.5,
            "barcode" => "1234567899"
        ];

        $response = $this->postJson('/api/orders', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('barcode');
    }
}
