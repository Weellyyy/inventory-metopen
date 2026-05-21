<x-app-layout>
    <div>
        <!-- Header & Back Button -->
        <div class="mb-6 flex items-center gap-4">
            <a href="{{ route('prediction.index') }}" class="text-blue-600 hover:text-blue-900 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $item->nama_barang }}</h1>
                <p class="text-gray-600 mt-1">Kode: {{ $item->kode_barang }} | Kategori: {{ $item->kategori }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Prediction Card -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Analisis Prediktif</h2>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-2">Stok Saat Ini</p>
                            <p class="text-3xl font-bold text-gray-900">{{ number_format($prediction['stok_saat_ini'], 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">Min: {{ $prediction['stok_minimum'] }} unit</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-600 mb-2">Rata-rata Penjualan/Hari (Historis 90 Hari)</p>
                            <p class="text-3xl font-bold text-gray-900">{{ number_format($prediction['average_daily_sales'], 2, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">Total 3 bulan: {{ $prediction['total_sales_3months'] }} unit</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 mb-2">Trend Terbaru (7 Hari Terakhir)</p>
                            <p class="text-3xl font-bold text-blue-600">{{ number_format($prediction['recent_average_daily_sales'], 2, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">Total: {{ $prediction['total_sales_7days'] }} unit</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600 mb-2">Reorder Point (ROP)</p>
                            <p class="text-3xl font-bold text-orange-600">{{ number_format($prediction['reorder_point'], 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500 mt-1">Target minimum order</p>
                        </div>

                        <div class="col-span-2">
                            <p class="text-sm text-gray-600 mb-2">Hari Tersisa Sebelum Stockout</p>
                            <p class="text-3xl font-bold 
                                @if($prediction['days_until_stockout'] <= 7)
                                    text-red-600
                                @elseif($prediction['days_until_stockout'] <= 14)
                                    text-orange-600
                                @elseif($prediction['days_until_stockout'] <= 30)
                                    text-yellow-600
                                @else
                                    text-green-600
                                @endif
                            ">
                                {{ number_format($prediction['days_until_stockout'], 1, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">Estimasi hari berdasarkan rata-rata historis 90 hari</p>
                        </div>
                    </div>
                </div>

                <!-- Supplier Info -->
                <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Informasi Supplier</h2>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Nama Supplier</p>
                            <p class="font-semibold text-gray-900">{{ $prediction['supplier_name'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-1">Lead Time</p>
                            <p class="font-semibold text-gray-900">{{ $prediction['lead_time_days'] }} hari</p>
                        </div>
                    </div>
                </div>

                <!-- Recommendation Card -->
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg shadow-sm p-6 border-l-4 border-blue-600">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Rekomendasi</h2>
                    
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <p class="text-sm text-gray-600 mb-2">Status Saat Ini</p>
                        <p class="text-2xl font-bold 
                            @if($prediction['urgency_level'] == 5)
                                text-red-600
                            @elseif($prediction['urgency_level'] == 4)
                                text-red-600
                            @elseif($prediction['urgency_level'] == 3)
                                text-orange-600
                            @elseif($prediction['urgency_level'] == 2)
                                text-yellow-600
                            @else
                                text-green-600
                            @endif
                        ">
                            {{ $prediction['status'] }}
                        </p>
                    </div>

                    @if($prediction['should_order'])
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600 mb-2">Jumlah Order yang Direkomendasikan</p>
                            <p class="text-3xl font-bold text-blue-600">{{ number_format($prediction['recommended_quantity'], 0, ',', '.') }} unit</p>
                            <p class="text-sm text-gray-600 mt-3 p-3 bg-blue-50 rounded">
                                <strong>Dihitung dari:</strong> Trend terbaru ({{ number_format($prediction['recent_average_daily_sales'], 2, ',', '.') }} unit/hari) × 30 hari<br>
                                <span class="text-xs">Rekomendasi berbasis tren penjualan 7 hari terakhir untuk akurasi lebih baik</span>
                            </p>
                        </div>
                    @else
                        <div class="bg-white rounded-lg p-4">
                            <p class="text-sm text-gray-600">Stok masih aman. Tidak perlu order untuk saat ini.</p>
                        </div>
                    @endif
                </div>

                <!-- Sales History -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Riwayat Penjualan (3 Bulan Terakhir)</h2>
                    
                    @if($salesHistory->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 border-b">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-medium text-gray-700">Tanggal</th>
                                        <th class="px-4 py-3 text-right font-medium text-gray-700">Qty</th>
                                        <th class="px-4 py-3 text-right font-medium text-gray-700">Harga/Unit</th>
                                        <th class="px-4 py-3 text-right font-medium text-gray-700">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach($salesHistory as $sale)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3">{{ $sale->sale_date->format('d M Y') }}</td>
                                            <td class="px-4 py-3 text-right font-semibold">{{ $sale->quantity }}</td>
                                            <td class="px-4 py-3 text-right">Rp {{ number_format($sale->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format($sale->quantity * $sale->price, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">Belum ada data penjualan</p>
                    @endif
                </div>
            </div>

            <!-- Sidebar Info -->
            <div class="lg:col-span-1">
                <!-- Quick Stats -->
                <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                    <h3 class="text-lg font-bold text-gray-900">Ringkasan</h3>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Stok Minimum:</span>
                            <span class="font-semibold">{{ $prediction['stok_minimum'] }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">ROP:</span>
                            <span class="font-semibold">{{ number_format($prediction['reorder_point'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b">
                            <span class="text-gray-600">Gap:</span>
                            <span class="font-semibold">{{ number_format($prediction['stok_saat_ini'] - $prediction['reorder_point'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Urgency:</span>
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($prediction['urgency_level'] == 5)
                                    bg-red-100 text-red-700
                                @elseif($prediction['urgency_level'] == 4)
                                    bg-red-100 text-red-700
                                @elseif($prediction['urgency_level'] == 3)
                                    bg-orange-100 text-orange-700
                                @elseif($prediction['urgency_level'] == 2)
                                    bg-yellow-100 text-yellow-700
                                @else
                                    bg-green-100 text-green-700
                                @endif
                            ">
                                Level {{ $prediction['urgency_level'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Formula Explanation -->
                <div class="bg-gray-50 rounded-lg p-6 mt-6">
                    <h3 class="font-bold text-gray-900 mb-3">Rumus Perhitungan</h3>
                    <div class="space-y-3 text-xs text-gray-700">
                        <div>
                            <p class="font-semibold text-gray-900">ROP =</p>
                            <p>(Rata-rata Penjualan × Lead Time) + Safety Stock</p>
                        </div>
                        <div class="pt-3 border-t">
                            <p class="font-semibold text-gray-900">Hari Tersisa =</p>
                            <p>Stok ÷ Rata-rata Penjualan Harian</p>
                        </div>
                        <div class="pt-3 border-t">
                            <p class="font-semibold text-gray-900">Qty Order =</p>
                            <p>Rata-rata Penjualan × 30 hari</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
