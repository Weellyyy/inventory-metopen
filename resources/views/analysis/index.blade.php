<x-app-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Analisis Tren</h1>
        <p class="text-sm text-gray-500">Visualisasi data dan analisis performa inventory</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 text-white">
        <div class="bg-blue-600 rounded-xl p-6 shadow-sm relative overflow-hidden">
            <div class="absolute top-4 right-4 bg-blue-500/50 px-3 py-1 rounded-full text-xs font-medium">Bulan Ini</div>
            <svg class="w-8 h-8 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <h3 class="text-4xl font-bold mb-1">{{ $totalPenjualanBulanIni }}</h3>
            <p class="text-blue-100 text-sm">Total Penjualan</p>
        </div>

        <div class="bg-emerald-500 rounded-xl p-6 shadow-sm relative overflow-hidden">
            <div class="absolute top-4 right-4 bg-emerald-400/50 px-3 py-1 rounded-full text-xs font-medium">Trending</div>
            <svg class="w-8 h-8 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            <h3 class="text-4xl font-bold mb-1">245</h3> <p class="text-emerald-100 text-sm">Chitato Sapi Panggang<br>Barang paling laku</p>
        </div>

        <div class="bg-orange-500 rounded-xl p-6 shadow-sm relative overflow-hidden">
            <div class="absolute top-4 right-4 bg-orange-400/50 px-3 py-1 rounded-full text-xs font-medium">Perhatian</div>
            <svg class="w-8 h-8 mb-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
            <h3 class="text-4xl font-bold mb-1">55</h3> <p class="text-orange-100 text-sm">Puncak Barang Keluar<br>Minggu ke-4</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-2">Tren Penjualan & Pembelian Bulanan</h2>
        <p class="text-sm text-gray-500 mb-4">Perbandingan aktivitas barang masuk dan keluar per bulan</p>
        <div id="lineChart" class="h-80 w-full flex items-center justify-center bg-gray-50 text-gray-400 rounded">Area Line Chart (ApexCharts)</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Barang Paling Laku</h2>
            <div id="barChart" class="h-64 flex items-center justify-center bg-gray-50 text-gray-400 rounded">Area Horizontal Bar Chart</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Distribusi Kategori</h2>
            <div id="pieChart" class="h-64 flex items-center justify-center bg-gray-50 text-gray-400 rounded">Area Pie Chart</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
        <div class="bg-blue-50/50 p-6 border-b border-gray-200 flex items-start gap-4">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">Rekomendasi Pengadaan</h2>
                <p class="text-sm text-gray-500">Saran restock berdasarkan rata-rata penjualan dan stok saat ini</p>
            </div>
        </div>

        

        <div class="bg-blue-50 p-6 border-t border-blue-100 flex gap-4">
            <svg class="w-6 h-6 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <p class="font-bold text-gray-800 text-sm">Total rekomendasi pembelian: {{ $totalRekomendasiPembelian }} unit</p>
                <p class="text-blue-600 text-xs mt-1">Rekomendasi dihitung berdasarkan stok untuk 3 minggu kedepan (rata-rata terjual × 3)</p>
            </div>
        </div>
    </div>
</x-app-layout>