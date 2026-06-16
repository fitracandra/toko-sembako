<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'conversion_qty',
        'selling_price',
        'profit_margin',
        'discount_amount',
        'profit_after_discount',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'conversion_qty' => 'integer',
        'selling_price' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'profit_after_discount' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}