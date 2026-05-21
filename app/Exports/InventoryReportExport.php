<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

// Menggunakan FromView agar kita bisa me-render Excel dari file HTML (Blade)
class InventoryReportExport implements FromView, ShouldAutoSize
{
    protected $items;
    protected $totals;
    protected $startDate;
    protected $endDate;

    public function __construct($items, $totals, $startDate, $endDate)
    {
        $this->items = $items;
        $this->totals = $totals;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function view(): View
    {
        return view('report.export_template', [
            'items' => $this->items,
            'totals' => $this->totals,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'type' => 'excel'
        ]);
    }
}