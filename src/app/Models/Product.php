<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function activeUnits()
    {
        return $this->hasMany(ProductUnit::class)->where('is_active', true);
    }

    public function defaultUnit()
    {
        return $this->hasOne(ProductUnit::class)->where('is_default', true);
    }
}