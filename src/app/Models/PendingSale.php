<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingSale extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'customer_id',
        'new_customer_name',
        'new_customer_phone',
        'new_customer_address',
        'items',
        'payment_data',
        'discount',
        'estimated_total',
        'status',
        'note',
    ];

    protected $casts = [
        'items' => 'array',
        'payment_data' => 'array',
        'discount' => 'decimal:2',
        'estimated_total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}