<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
      protected $fillable = [
        'prefix',
        'category_id',
        'type_id',
        'tag_ids',
        'codeProduct',
        'theme',
        'thumbnail',
        'thumbnail_sub',
        'images',
        'description',
        'price',
        'display',
    ];

    // ถ้าใช้ JSON field ให้ Laravel แปลงเป็น array อัตโนมัติ
    protected $casts = [
        'images' => 'array',
        'display' => 'boolean',
        'price' => 'decimal:2',
    ];

    // ความสัมพันธ์กับ Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ความสัมพันธ์กับ Type
    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    // สามารถสร้าง accessor สำหรับ tag_ids ถ้าเก็บเป็น JSON string
    public function getTagIdsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setTagIdsAttribute($value)
    {
        $this->attributes['tag_ids'] = $value ? json_encode($value) : null;
    }

}
