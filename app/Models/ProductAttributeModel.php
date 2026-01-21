<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttributeModel extends Model
{
    use HasFactory;

    protected $table = 'product_attribute';
    protected $primaryKey = 'attribute_id';
    public $timestamps = false;

    // Relationship with ProductSelectedAttribute
    public function selectedAttributes()
    {
        return $this->hasMany(ProductSelectedAttribute::class, 'attribute_id', 'attribute_id');
    }
}
