<?php

namespace Tests\Unit;

use App\Http\Requests\CreateOrderRequest;
use PHPUnit\Framework\TestCase;

class BarcodeValidationTest extends TestCase
{
    public function test_valid_barcode_is_accepted()
    {
        $this->assertTrue(CreateOrderRequest::isValidBarcode('1234567895'));
    }

    public function test_invalid_barcode_is_rejected()
    {
        $this->assertFalse(CreateOrderRequest::isValidBarcode('1234567894'));
    }
}
