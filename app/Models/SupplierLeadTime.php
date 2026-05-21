<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierLeadTime extends Model
{
    protected $fillable = [
        'item_id',
        'supplier_name',
        'lead_time_days',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
