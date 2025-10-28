<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatus extends Model
{
    protected $table = 'status_order';
    
    protected $fillable = [
        'title',
        'display',
    ];

    protected $casts = [
        'display' => 'boolean',
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
