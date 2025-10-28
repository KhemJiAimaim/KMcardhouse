<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'number_order',
        'tracking_number',
        'transport_id',
        'product_id',
        'status_id',
        'price',
        'discount_percent',
        'special_discount',
        'quantity',
        'total_all',
        'discount_all',
        'detail',
        'thumbnail_slip',
        'customer',
    ];

    protected $casts = [
        'customer' => 'array',
    ];

    // ความสัมพันธ์กับ Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
