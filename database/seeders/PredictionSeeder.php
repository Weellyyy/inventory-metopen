<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\ItemSale;
use App\Models\SupplierLeadTime;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PredictionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus data lama untuk memastikan data fresh
        ItemSale::truncate();
        SupplierLeadTime::truncate();
        Item::truncate();

        // Buat sample items jika belum ada
        $sampleItems = [
            [
                'kode_barang' => 'CHT-001',
                'nama_barang' => 'SAPU',
                'kategori' => 'Makanan',
                'stok' => 500,
                'safety_stock' => 100,
                'harga' => 15000,
            ],
            [
                'kode_barang' => 'CHT-002',
                'nama_barang' => 'PEL',
                'kategori' => 'Minuman',
                'stok' => 700,
                'safety_stock' => 100,
                'harga' => 25000,
            ],
            [
                'kode_barang' => 'SBT-001',
                'nama_barang' => 'CELANA',
                'kategori' => 'Snack',
                'stok' => 600,
                'safety_stock' => 150,
                'harga' => 18000,
            ],
            [
                'kode_barang' => 'SBT-002',
                'nama_barang' => 'BAJU',
                'kategori' => 'Cokelat',
                'stok' => 700,
                'safety_stock' => 150,
                'harga' => 20000,
            ],
            [
                'kode_barang' => 'PTH-001',
                'nama_barang' => 'AQUA',
                'kategori' => 'Minuman',
                'stok' => 130,
                'safety_stock' => 180,
                'harga' => 5000,
            ],
        ];

        foreach ($sampleItems as $itemData) {
            Item::create($itemData);
        }

        // Setup supplier lead time dan sales data untuk setiap barang
        $items = Item::all();

        foreach ($items as $item) {
            // Setiap barang punya supplier dengan lead time 3-7 hari
            SupplierLeadTime::create([
                'item_id' => $item->id,
                'supplier_name' => $this->getSupplierName($item->kategori),
                'lead_time_days' => rand(3, 7),
            ]);

            // Generate sales data untuk 90 hari terakhir
            $this->generateSalesData($item);
        }
    }

    private function generateSalesData(Item $item)
    {
        $startDate = Carbon::now()->subDays(90);
        $endDate = Carbon::now();
        $totalDays = $startDate->diffInDays($endDate);

        // Tentukan rata-rata penjualan per hari berdasarkan kategori
        // Sehingga stock akan habis dalam waktu yang reasonable
        $averageDailySales = $this->getAverageDailySalesByCategory($item->kategori);
        
        // Total penjualan untuk 90 hari
        $totalExpectedSales = $averageDailySales * $totalDays;

        // Buat entry penjualan untuk setiap hari dengan variasi
        $currentDate = $startDate->copy();
        $salesCreated = 0;

        while ($currentDate <= $endDate) {
            // Skip beberapa hari Minggu (50% chance)
            if ($currentDate->dayOfWeek == 0 && rand(0, 1)) {
                $currentDate->addDay();
                continue;
            }

            // Quantity dengan variasi ±20% dari rata-rata
            $variance = $averageDailySales * 0.2; // 20% variance
            $quantity = max(1, (int)($averageDailySales + rand(-$variance * 10, $variance * 10) / 10));

            ItemSale::create([
                'item_id' => $item->id,
                'quantity' => $quantity,
                'price' => $item->harga,
                'sale_date' => $currentDate->format('Y-m-d'),
                'notes' => 'Auto-generated sales data',
            ]);

            $salesCreated++;
            $currentDate->addDay();
        }
    }

    private function getAverageDailySalesByCategory($kategori): int
    {
        $sales = [
            'Makanan' => 15,
            'Minuman' => 12,
            'Snack' => 20,
            'Cokelat' => 10,
            'Biskuit' => 18,
        ];

        return $sales[$kategori] ?? 15;
    }

    private function getSupplierName($kategori): string
    {
        $suppliers = [
            'Snack' => 'PT. Makanan Nusantara',
            'Minuman' => 'CV. Distributor Minuman',
            'Cokelat' => 'PT. Cokelat Premium',
            'Biskuit' => 'CV. Pabrik Biskuit',
            'Makanan' => 'PT. Supplier Makanan',
        ];

        return $suppliers[$kategori] ?? 'PT. Supplier Umum';
    }
}
