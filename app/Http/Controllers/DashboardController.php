<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil data barang menipis untuk tabel peringatan
        $criticalItems = Item::whereColumn('stok', '<=', 'safety_stock')->get();
        $jumlahMenipis = $criticalItems->count();

        // 2. Data untuk Summary Cards
        $totalBarang = Item::count();
        $barangMasukMingguIni = Order::where('jenis_transaksi', 'masuk')
                                     ->where('tanggal', '>=', Carbon::now()->subDays(7))
                                     ->sum('jumlah');
        $barangKeluarMingguIni = Order::where('jenis_transaksi', 'keluar')
                                      ->where('tanggal', '>=', Carbon::now()->subDays(7))
                                      ->sum('jumlah');

        // 3. Menyiapkan Array untuk Grafik (7 Hari Terakhir)
        $labels = [];
        $barang_masuk = [];
        $barang_keluar = [];
        
        // Loop dari 6 hari yang lalu sampai hari ini (Total 7 hari)
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            // Format hari (Contoh: "Sen", "Sel")
            $labels[] = $date->translatedFormat('D'); 

            // Query total masuk pada hari tersebut
            $masuk = Order::where('jenis_transaksi', 'masuk')
                          ->whereDate('tanggal', $date->format('Y-m-d'))
                          ->sum('jumlah');
            
            // Query total keluar pada hari tersebut
            $keluar = Order::where('jenis_transaksi', 'keluar')
                           ->whereDate('tanggal', $date->format('Y-m-d'))
                           ->sum('jumlah');

            $barang_masuk[] = $masuk;
            $barang_keluar[] = $keluar;
        }

        // 4. Kalkulasi Mundur untuk Tren Stok Mingguan
        $tempStok = [];
        $currentTotalStock = Item::sum('stok'); // Total semua stok hari ini
        $tempStockValue = $currentTotalStock;

        // Loop mundur dari hari ini ke 6 hari ke belakang
        for ($i = 0; $i <= 6; $i++) {
            if ($i == 0) {
                // Hari ini = Stok Asli
                $tempStok[] = $tempStockValue;
            } else {
                // Untuk mencari stok kemarin: Stok Hari Ini - Masuk(Hari Ini) + Keluar(Hari Ini)
                $dateTomorrow = Carbon::now()->subDays($i - 1);
                
                $masukBesoknya = Order::where('jenis_transaksi', 'masuk')
                                      ->whereDate('tanggal', $dateTomorrow->format('Y-m-d'))
                                      ->sum('jumlah');
                
                $keluarBesoknya = Order::where('jenis_transaksi', 'keluar')
                                       ->whereDate('tanggal', $dateTomorrow->format('Y-m-d'))
                                       ->sum('jumlah');

                $tempStockValue = $tempStockValue - $masukBesoknya + $keluarBesoknya;
                $tempStok[] = $tempStockValue;
            }
        }
        
        // Balik array agar urutannya dari 6 hari lalu ke hari ini
        $stok_harian = array_reverse($tempStok);

        // 5. Bungkus semua data grafik
        $chartData = [
            'labels' => $labels,
            'barang_masuk' => $barang_masuk,
            'barang_keluar' => $barang_keluar,
            'stok_harian' => $stok_harian
        ];

        return view('dashboard', compact(
            'criticalItems', 
            'totalBarang', 
            'barangMasukMingguIni', 
            'barangKeluarMingguIni', 
            'jumlahMenipis',
            'chartData'
        ));
    }

    public function getChartData()
    {
        // 1. Data untuk Summary Cards
        $totalBarang = Item::count();
        $jumlahMenipis = Item::whereColumn('stok', '<=', 'safety_stock')->count();

        // 2. Menyiapkan Array untuk Grafik (7 Hari Terakhir)
        $labels = [];
        $barang_masuk = [];
        $barang_keluar = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->translatedFormat('D');

            $masuk = Order::where('jenis_transaksi', 'masuk')
                          ->whereDate('tanggal', $date->format('Y-m-d'))
                          ->sum('jumlah');
            
            $keluar = Order::where('jenis_transaksi', 'keluar')
                           ->whereDate('tanggal', $date->format('Y-m-d'))
                           ->sum('jumlah');

            $barang_masuk[] = $masuk;
            $barang_keluar[] = $keluar;
        }

        // 3. Kalkulasi Mundur untuk Tren Stok Mingguan
        $tempStok = [];
        $currentTotalStock = Item::sum('stok');
        $tempStockValue = $currentTotalStock;

        for ($i = 0; $i <= 6; $i++) {
            if ($i == 0) {
                $tempStok[] = $tempStockValue;
            } else {
                $dateTomorrow = Carbon::now()->subDays($i - 1);
                
                $masukBesoknya = Order::where('jenis_transaksi', 'masuk')
                                      ->whereDate('tanggal', $dateTomorrow->format('Y-m-d'))
                                      ->sum('jumlah');
                
                $keluarBesoknya = Order::where('jenis_transaksi', 'keluar')
                                       ->whereDate('tanggal', $dateTomorrow->format('Y-m-d'))
                                       ->sum('jumlah');

                $tempStockValue = $tempStockValue - $masukBesoknya + $keluarBesoknya;
                $tempStok[] = $tempStockValue;
            }
        }
        
        $stok_harian = array_reverse($tempStok);

        return response()->json([
            'labels' => $labels,
            'barang_masuk' => $barang_masuk,
            'barang_keluar' => $barang_keluar,
            'stok_harian' => $stok_harian,
            'totalBarang' => $totalBarang,
            'jumlahMenipis' => $jumlahMenipis
        ]);
    }
}