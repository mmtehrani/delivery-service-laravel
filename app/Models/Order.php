<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'sender_name',
        'sender_mobile',
        'sender_address',
        'sender_postal_code',
        'receiver_name',
        'receiver_mobile',
        'receiver_address',
        'receiver_postal_code',
        'parcel_weight',
        'barcode',
        'status'
    ];
    
    protected $casts = [
        'parcel_weight' => 'float',
    ];
}
