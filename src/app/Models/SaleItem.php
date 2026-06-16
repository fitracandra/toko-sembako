<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'product_unit_id',
        'quantity',
        'unit_name',
        'conversion_qty',
        'base_quantity',
        'selling_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'conversion_qty' => 'integer',
        'base_quantity' => 'integer',
        'selling_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productUnit()
    {
        return $this->belongsTo(ProductUnit::class);
    }
}