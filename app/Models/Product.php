<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    //protections des colonnes
    protected $fillable = ['name', 'description', 'photo', 'miniature', 'price', 'discount', 'stock_quantity', 'category_id'];

    public function categories():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
