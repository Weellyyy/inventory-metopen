<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    // 1. Menampilkan Halaman & Filter Data
    public function index(Request $request)
    {
        $query = Item::query();

        // Logika Search Bar
        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_barang', 'like', '%' . $request->search . '%');
        }

        // Logika Dropdown Filter Kategori
        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $items = $query->latest()->get();
        $criticalCount = Item::whereColumn('stok', '<=', 'safety_stock')->count();

        // Mengambil daftar kategori unik untuk dropdown
        $categories = Item::select('kategori')->distinct()->pluck('kategori');

        return view('inventory.index', compact('items', 'criticalCount', 'categories'));
    }

    // 2. Memproses Form Tambah Barang
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:items,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'stok'        => 'required|integer|min:0',
            'safety_stock'=> 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        // Simpan item ke database
        $item = Item::create($validated);

        // Catat stok awal sebagai transaksi masuk
        if ($validated['stok'] > 0) {
            Order::create([
                'user_id' => Auth::id(),
                'item_id' => $item->id,
                'jenis_transaksi' => 'masuk',
                'jumlah' => $validated['stok'],
                'tanggal' => now(),
                'tujuan' => '-', // Default value
                'catatan' => 'Stok awal barang',
            ]);
        }

        // Kembali ke halaman kelola barang dengan pesan sukses
        return redirect()->route('inventory.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    // 3. Menampilkan Form Edit Barang
    public function edit(Item $inventory)
    {
        return response()->json($inventory);
    }

    // 4. Memproses Update Barang
    public function update(Request $request, Item $inventory)
    {
        // Validasi input
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:items,kode_barang,' . $inventory->id,
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:100',
            'stok'        => 'required|integer|min:0',
            'safety_stock'=> 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        // Update ke database
        $inventory->update($validated);

        // Kembali ke halaman kelola barang dengan pesan sukses
        return redirect()->route('inventory.index')->with('success', 'Barang berhasil diperbarui!');
    }

    // 5. Menghapus Barang
    public function destroy(Item $inventory)
    {
        $inventory->delete();

        // Kembali ke halaman kelola barang dengan pesan sukses
        return redirect()->route('inventory.index')->with('success', 'Barang berhasil dihapus!');
    }

    // 6. Mencatat Penambahan Stok (Barang Masuk)
    public function addStock(Request $request, Item $inventory)
    {
        // Validasi input
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:255',
        ]);

        // Update stok item
        $inventory->increment('stok', $validated['jumlah']);

        // Catat sebagai transaksi masuk
        Order::create([
            'user_id' => Auth::id(),
            'item_id' => $inventory->id,
            'jenis_transaksi' => 'masuk',
            'jumlah' => $validated['jumlah'],
            'tanggal' => now(),
            'tujuan' => '-', // Default value
            'catatan' => $validated['catatan'] ?? 'Penambahan stok',
        ]);

        // Kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Stok berhasil ditambahkan dan tercatat sebagai barang masuk!');
    }
}