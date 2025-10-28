<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = [
        'category_id',
        'initials',
        'title',
        'title_en',
        'display',
    ];

    // ความสัมพันธ์กับ Category (type อยู่ใน category เดียว)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ความสัมพันธ์กับ Product (type มีได้หลาย product)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
