<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'thumbnail',
        'description',
        'content_article',
        'category_id',
        'tag_id',
        'author_id',
        'status',
        'display',
        'published_at',
    ];

    protected $casts = [
        'tag_id' => 'array', // ทำให้ JSON กลายเป็น array อัตโนมัติ
        'published_at' => 'datetime',
    ];
}
