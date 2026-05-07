<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'shoe_product_id',
        'customer_name',
        'quantity',
        'total_cost',
        'status',
    ];

    public function shoeProduct(): BelongsTo
    {
        return $this->belongsTo(ShoeProduct::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
