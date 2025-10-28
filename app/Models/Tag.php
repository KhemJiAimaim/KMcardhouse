<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'title_en',
        'display',
    ];


    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_tag');
    }
    
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_tag', 'tag_id', 'product_id');
    }

}