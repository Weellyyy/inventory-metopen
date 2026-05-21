<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'stok',
        'safety_stock',
        'harga',
    ];

    public function sales()
    {
        return $this->hasMany(ItemSale::class);
    }

    public function supplierLeadTime()
    {
        return $this->hasOne(SupplierLeadTime::class);
    }
}
