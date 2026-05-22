<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemSale;
use App\Models\SupplierLeadTime;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PredictionController extends Controller
{
    public function index()
    {
        $items = Item::with(['sales' => function($query) {
            $query->where('sale_date', '>=', Carbon::now()->subMonths(3));
        }, 'supplierLeadTime'])->get();

        $predictions = [];

        foreach ($items as $item) {
            $predictions[] = $this->calculatePrediction($item);
        }

        // Sort berdasarkan urgency
        usort($predictions, function($a, $b) {
            return $a['days_until_stockout'] <=> $b['days_until_stockout'];
        });

        return view('prediction.index', compact('predictions'));
    }

    public function calculatePrediction(Item $item)
    {
        // 1. Hitung rata-rata penjualan harian (3 bulan terakhir) - untuk ROP dan days until stockout
        $threeMonthsAgo = Carbon::now()->subDays(90);
        
        $salesData = ItemSale::where('item_id', $item->id)
            ->where('sale_date', '>=', $threeMonthsAgo->format('Y-m-d'))
            ->select('quantity', 'sale_date')
            ->get();

        $totalSales = $salesData->sum('quantity');
        $totalDays = 90; // Fixed 90 hari
        
        // Average daily sales berdasarkan total penjualan dibagi total hari
        $averageDailySales = $totalDays > 0 ? $totalSales / $totalDays : 0;

        // 1b. Hitung rata-rata penjualan terbaru (7 hari terakhir) - untuk rekomendasi order
        $sevenDaysAgo = Carbon::now()->subDays(7);
        $recentSalesData = ItemSale::where('item_id', $item->id)
            ->where('sale_date', '>=', $sevenDaysAgo->format('Y-m-d'))
            ->select('quantity', 'sale_date')
            ->get();

        $recentTotalSales = $recentSalesData->sum('quantity');
        $recentDays = 7; // Fixed 7 hari
        $recentAverageDailySales = $recentDays > 0 ? $recentTotalSales / $recentDays : $averageDailySales;

        // 2. Ambil lead time dari supplier
        $supplierLeadTime = $item->supplierLeadTime;
        $leadTimeDays = $supplierLeadTime ? $supplierLeadTime->lead_time_days : 7;
        $supplierName = $supplierLeadTime ? $supplierLeadTime->supplier_name : 'N/A';

        // 3. Hitung Reorder Point (ROP) = (Average Daily Sales × Lead Time) + Safety Stock
        $rop = ($averageDailySales * $leadTimeDays) + $item->safety_stock;

        // 4. Hitung berapa hari stok akan habis (berdasarkan historical average)
        $daysUntilStockout = $averageDailySales > 0 
            ? $item->stok / $averageDailySales 
            : 999;

        // 5. Recommended Order Quantity = Recent Average Daily Sales × 30 hari (trend terbaru)
        $recommendedOrder = $recentAverageDailySales * 30;

        // 6. Tentukan status
        $status = $this->determineStatus($item->stok, $rop, $daysUntilStockout);

        // 7. Rekomendasi order - Muncul ketika:
        // - Stock sudah dibawah ROP (sudah harus order)
        // - OR stock mendekati safety_stock (1.5x safety_stock) - proaktif
        $approachingMinimum = $item->stok <= ($item->safety_stock * 1.5);
        $shouldOrder = $item->stok <= $rop || $approachingMinimum;
        $orderQuantity = $shouldOrder ? $recommendedOrder : 0;

        // 8. Hitung prediksi kapan harus order berdasarkan lead time
        // Hari sampai stok mencapai ROP (kapan harus pesan sesuai lead time)
        $sisaStokSebelumRop = $item->stok - $rop;
        $daysUntilNeedToOrder = $averageDailySales > 0 
            ? floor($sisaStokSebelumRop / $averageDailySales)
            : 999;

        // Prediksi tanggal pesanan harus dilakukan
        if ($daysUntilNeedToOrder <= 0) {
            $predictedOrderDate = 'Hari Ini';
            $predictedOrderDateFormatted = Carbon::now();
            // Jika harus order hari ini, barang akan tiba di hari ini + lead time
            $estimatedArrivalDate = Carbon::now()->addDays($leadTimeDays)->translatedFormat('d M Y');
        } else {
            $predictedOrderDateFormatted = Carbon::now()->addDays($daysUntilNeedToOrder);
            $predictedOrderDate = $predictedOrderDateFormatted->translatedFormat('d M Y');
            // Barang akan tiba di: tanggal order + lead time
            $estimatedArrivalDate = $predictedOrderDateFormatted->addDays($leadTimeDays)->translatedFormat('d M Y');
        }

        return [
            'id' => $item->id,
            'kode_barang' => $item->kode_barang,
            'nama_barang' => $item->nama_barang,
            'kategori' => $item->kategori,
            'stok_saat_ini' => $item->stok,
            'stok_minimum' => $item->safety_stock,
            'reorder_point' => round($rop, 2),
            'average_daily_sales' => round($averageDailySales, 2),
            'recent_average_daily_sales' => round($recentAverageDailySales, 2),
            'lead_time_days' => $leadTimeDays,
            'supplier_name' => $supplierName,
            'days_until_stockout' => round($daysUntilStockout, 1),
            'days_until_order' => $daysUntilNeedToOrder,
            'predicted_order_date' => $predictedOrderDate,
            'predicted_order_date_formatted' => $predictedOrderDateFormatted,
            'estimated_arrival_date' => $estimatedArrivalDate,
            'status' => $status,
            'should_order' => $shouldOrder,
            'recommended_quantity' => round($orderQuantity, 0),
            'urgency_level' => $this->calculateUrgencyLevel($item->stok, $rop, $daysUntilStockout),
            'total_sales_3months' => $totalSales,
            'total_sales_7days' => $recentTotalSales,
        ];
    }

    private function determineStatus($currentStock, $rop, $daysUntilStockout)
    {
        if ($currentStock <= 0) {
            return 'HABIS';
        } elseif ($currentStock <= $rop * 0.5) {
            return 'SANGAT MENIPIS';
        } elseif ($currentStock <= $rop) {
            return 'MENIPIS - SEGERA ORDER';
        } elseif ($daysUntilStockout < 30) {
            return 'PERHATIAN';
        } else {
            return 'AMAN';
        }
    }

    private function calculateUrgencyLevel($currentStock, $rop, $daysUntilStockout)
    {
        if ($currentStock <= 0) {
            return 5; // Critical
        } elseif ($currentStock <= $rop * 0.5) {
            return 4; // Very High
        } elseif ($currentStock <= $rop) {
            return 3; // High
        } elseif ($daysUntilStockout < 30) {
            return 2; // Medium
        } else {
            return 1; // Low
        }
    }

    public function getPredictionsApi()
    {
        $items = Item::with(['sales' => function($query) {
            $query->where('sale_date', '>=', Carbon::now()->subMonths(3));
        }, 'supplierLeadTime'])->get();

        $predictions = [];

        foreach ($items as $item) {
            $predictions[] = $this->calculatePrediction($item);
        }

        // Sort berdasarkan urgency
        usort($predictions, function($a, $b) {
            return $a['days_until_stockout'] <=> $b['days_until_stockout'];
        });

        // Count berdasarkan urgency level
        $criticalCount = collect($predictions)->where('urgency_level', 5)->count();
        $urgentCount = collect($predictions)->where('urgency_level', '>=', 3)->where('urgency_level', '<', 5)->count();
        $attentionCount = collect($predictions)->where('urgency_level', 2)->count();
        $safeCount = collect($predictions)->where('urgency_level', 1)->count();

        return response()->json([
            'predictions' => $predictions,
            'critical_count' => $criticalCount,
            'urgent_count' => $urgentCount,
            'attention_count' => $attentionCount,
            'safe_count' => $safeCount,
            'timestamp' => now()->format('H:i:s')
        ]);
    }

    public function show($id)
    {
        $item = Item::findOrFail($id);
        $prediction = $this->calculatePrediction($item);
        
        // Ambil riwayat penjualan 3 bulan
        $salesHistory = ItemSale::where('item_id', $item->id)
            ->where('sale_date', '>=', Carbon::now()->subMonths(3))
            ->orderBy('sale_date', 'desc')
            ->get();

        return view('prediction.show', compact('prediction', 'item', 'salesHistory'));
    }
}
