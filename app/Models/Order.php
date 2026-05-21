<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    // 1. Mendaftarkan kolom yang diizinkan untuk diisi melalui form
    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'item_id',
        'jenis_transaksi',
        'jumlah',
        'tanggal',
        'tujuan',
        'catatan',
    ];

    // 2. Boot method untuk auto-generate kode_transaksi
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->kode_transaksi)) {
                $jenis = strtoupper(substr($order->jenis_transaksi, 0, 1)); // M for masuk, K for keluar
                $order->kode_transaksi = $jenis . '-' . strtoupper(Str::random(8));
            }
        });
    }

    // 3. Mendefinisikan relasi ke tabel Item (Transaksi ini untuk barang apa)
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    
    // 4. Mendefinisikan relasi ke tabel User (Admin siapa yang mencatat)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}