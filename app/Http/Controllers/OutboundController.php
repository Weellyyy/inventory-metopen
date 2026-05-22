<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OutboundController extends Controller
{
    public function index()
    {
        // Ambil barang yang stoknya masih ada untuk pilihan dropdown
        $items = Item::where('stok', '>', 0)->get();
        
        // Ambil riwayat barang keluar terbaru
        // Pastikan model Order sudah memiliki relasi belongsTo ke model Item
        $transactions = Order::with('item')
            ->where('jenis_transaksi', 'keluar')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('outbound.index', compact('items', 'transactions'));
    }

    public function store(Request $request)
{
    $request->validate([
        'item_id' => 'required|exists:items,id',
        'jumlah'  => 'required|integer|min:1',
        'tanggal' => 'required|date',
        'tujuan'  => 'required|string',
        'catatan' => 'nullable|string'
    ]);

    try {
        DB::transaction(function () use ($request) {
            $item = Item::findOrFail($request->item_id);

            if ($item->stok < $request->jumlah) {
                throw new \Exception('Jumlah barang keluar melebihi stok yang tersedia (Stok: '.$item->stok.').');
            }

            // Generate Kode Transaksi
            $lastOrder = Order::where('jenis_transaksi', 'keluar')->latest('id')->first();
            $nextId = $lastOrder ? $lastOrder->id + 1 : 1;
            $kodeTransaksi = 'TRX-K-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

            // Kurangi stok barang
            $item->decrement('stok', $request->jumlah);

            // Simpan ke tabel orders (riwayat transaksi)
            Order::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id'        => Auth::id(),
                'item_id'        => $request->item_id,
                'jenis_transaksi'=> 'keluar',
                'jumlah'         => $request->jumlah,
                'tujuan'         => $request->tujuan,
                'tanggal'        => $request->tanggal,
                'catatan'        => $request->catatan,
            ]);

            // ✅ FIX: Simpan JUGA ke tabel item_sales untuk keperluan prediksi
            \App\Models\ItemSale::create([
                'item_id'   => $request->item_id,
                'quantity'  => $request->jumlah,
                'price'     => $item->harga ?? 0,
                'sale_date' => $request->tanggal,
                'notes'     => $request->catatan,
            ]);
        });

        return redirect()->route('outbound.index')->with('success', 'Data barang keluar berhasil dicatat!');
    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage())->withInput();
    }
}
}