<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSelectedAttribute extends Model
{
    use HasFactory;

    protected $table = 'product_selected_attributes';
    protected $primaryKey = 'product_selected_attributes_id';
    public $timestamps = false;

    // Relationship with ProductAttribute
    public function attribute()
    {
        return $this->belongsTo(ProductAttributeModel::class, 'attribute_id', 'attribute_id');
    }

    // Relationship with ProductAttributeValue
    public function attributeValue()
    {
        return $this->belongsTo(ProductAttributeValue::class, 'attribute_values_id', 'attribute_values_id');
    }

    // Relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
