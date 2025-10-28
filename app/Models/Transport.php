<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transport extends Model
{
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
