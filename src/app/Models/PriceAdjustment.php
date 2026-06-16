<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceAdjustment extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'old_selling_price',
        'new_selling_price',
        'reason',
        'adjusted_at',
    ];

    protected $casts = [
        'old_selling_price' => 'decimal:2',
        'new_selling_price' => 'decimal:2',
        'adjusted_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}