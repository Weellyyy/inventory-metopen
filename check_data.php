<?php

require 'bootstrap/app.php';

use App\Models\Item;
use App\Models\ItemSale;
use App\Models\SupplierLeadTime;

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Items:\n";
$items = Item::all();
foreach ($items as $item) {
    $salesCount = ItemSale::where('item_id', $item->id)->count();
    $supplierCount = SupplierLeadTime::where('item_id', $item->id)->count();
    echo "  - ID {$item->id}: {$item->nama_barang} ({$item->kode_barang}) - Sales: {$salesCount}, Supplier: {$supplierCount}\n";
}

echo "\nTotal ItemSale: " . ItemSale::count() . "\n";
echo "Total SupplierLeadTime: " . SupplierLeadTime::count() . "\n";
