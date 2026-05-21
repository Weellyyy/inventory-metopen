<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InventoryReportExport; // Kita akan buat file ini di langkah selanjutnya

class ReportController extends Controller
{
    // Private method agar logika data tidak ditulis berulang-ulang
    private function getReportData($startDate, $endDate)
    {
        $items = Item::all()->map(function ($item) use ($startDate, $endDate) {
            $masuk = Order::where('item_id', $item->id)
                ->where('jenis_transaksi', 'masuk')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('jumlah');

            $keluar = Order::where('item_id', $item->id)
                ->where('jenis_transaksi', 'keluar')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('jumlah');

            $stokAwal = $item->stok - $masuk + $keluar;

            $item->stok_awal = $stokAwal;
            $item->masuk_periode = $masuk;
            $item->keluar_periode = $keluar;
            $item->stok_akhir = $stokAwal + $masuk - $keluar;

            return $item;
        });

        $totals = [
            'stok_awal'  => $items->sum('stok_awal'),
            'masuk'      => $items->sum('masuk_periode'),
            'keluar'     => $items->sum('keluar_periode'),
            'stok_akhir' => $items->sum('stok_akhir'),
        ];

        return ['items' => $items, 'totals' => $totals];
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = $this->getReportData($startDate, $endDate);

        return view('report.index', [
            'items' => $data['items'],
            'totals' => $data['totals'],
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = $this->getReportData($startDate, $endDate);

        // Render data ke view khusus PDF
        $pdf = Pdf::loadView('report.export_template', [
            'items' => $data['items'],
            'totals' => $data['totals'],
            'startDate' => $startDate,
            'endDate' => $endDate,
            'type' => 'pdf'
        ]);

        return $pdf->download('Laporan_Stok_'.$startDate.'_sd_'.$endDate.'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = $this->getReportData($startDate, $endDate);

        // Download Excel menggunakan class Export
        return Excel::download(
            new InventoryReportExport($data['items'], $data['totals'], $startDate, $endDate), 
            'Laporan_Stok_'.$startDate.'_sd_'.$endDate.'.xlsx'
        );
    }
}