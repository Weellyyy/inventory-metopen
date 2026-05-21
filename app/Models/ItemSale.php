<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemSale extends Model
{
    protected $fillable = [
        'item_id',
        'quantity',
        'price',
        'sale_date',
        'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
