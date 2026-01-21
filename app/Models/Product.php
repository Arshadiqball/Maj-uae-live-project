<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Relationship with ProductSelectedAttribute
    public function selectedAttributes()
    {
        return $this->hasMany(ProductSelectedAttribute::class, 'product_id', 'id');
    }
    public function categories()
    {
        return $this->belongsToMany(ProductCategory::class, 'product_category', 'product_id', 'category_id');
    }
}
