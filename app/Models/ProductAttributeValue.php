<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttributeValue extends Model
{
    use HasFactory;

    protected $table = 'product_attribute_values';
    protected $primaryKey = 'attribute_values_id';
    public $timestamps = false;

    // Relationship with ProductSelectedAttribute
    public function selectedAttributes()
    {
        return $this->hasMany(ProductSelectedAttribute::class, 'attribute_values_id', 'attribute_values_id');
    }
}
