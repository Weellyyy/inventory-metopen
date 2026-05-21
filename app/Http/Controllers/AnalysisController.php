<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalysisController extends Controller
{
    public function index()
{
    $items = Item::all();
    $recommendations = collect();

    foreach ($items as $item) {
        // 1. Hitung Kecepatan Penjualan Harian (Daily Sales Velocity) dari 30 hari terakhir
        $terjual30Hari = Order::where('item_id', $item->id)
                              ->where('jenis_transaksi', 'keluar')
                              ->where('tanggal', '>=', Carbon::now()->subDays(30))
                              ->sum('jumlah');

        // Jika tidak ada penjualan, kita asumsikan 0.1 agar tidak error division by zero
        $kecepatanHarian = $terjual30Hari > 0 ? ($terjual30Hari / 30) : 0.1;

        // 2. Hitung Reorder Point (Titik Pemesanan Ulang)
        // Kapan kita harus pesan? Saat stok menyentuh angka ROP ini.
        $reorderPoint = ceil(($kecepatanHarian * $item->lead_time) + $item->safety_stock);

        // 3. PREDIKSI KAPAN HARUS RESTOCK
        $sisaStokSebelumRop = $item->stok - $reorderPoint;
        $prediksiHariLagi = floor($sisaStokSebelumRop / $kecepatanHarian);

        // Menentukan Status & Tanggal Prediksi
        if ($item->stok <= $reorderPoint) {
            $status = 'URGENT PESAN SEKARANG';
            $tanggalRestock = 'Hari Ini';
            $classWarna = 'text-red-600 bg-red-100';
            
            // Rekomendasi jumlah beli (Kebutuhan untuk 30 hari ke depan)
            $rekomendasiBeli = ceil(($kecepatanHarian * 30) - $item->stok + $item->safety_stock);
        } else {
            $status = 'Aman';
            // Prediksi tanggal pasti kapan barang harus di-restock
            $tanggalRestock = Carbon::now()->addDays($prediksiHariLagi)->translatedFormat('d M Y');
            $classWarna = 'text-green-600 bg-green-100';
            $rekomendasiBeli = 0;
        }

        $recommendations->push((object)[
            'nama_barang' => $item->nama_barang,
            'stok_saat_ini' => $item->stok,
            'kecepatan_harian' => number_format($kecepatanHarian, 1), // 1 angka di belakang koma
            'lead_time' => $item->lead_time,
            'reorder_point' => $reorderPoint,
            'prediksi_tanggal' => $tanggalRestock,
            'rekomendasi_beli' => $rekomendasiBeli,
            'status' => $status,
            'class_warna' => $classWarna
        ]);
    }

    // Urutkan agar yang paling urgent tampil di atas
    $recommendations = $recommendations->sortByDesc('rekomendasi_beli');

    return view('analysis.index', compact('recommendations'));
}
}