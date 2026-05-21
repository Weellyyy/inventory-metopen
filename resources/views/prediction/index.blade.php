<x-app-layout>
    <div>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Analisis Prediktif Stok</h1>
            <p class="text-gray-600 mt-2">Prediksi kapan harus melakukan restock berdasarkan data historis penjualan</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-red-600">CRITICAL</div>
                <div class="text-2xl font-bold text-red-700 mt-1">{{ collect($predictions)->where('urgency_level', 5)->count() }}</div>
                <div class="text-xs text-red-600 mt-1">Stok Habis</div>
            </div>
            
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-orange-600">URGENT</div>
                <div class="text-2xl font-bold text-orange-700 mt-1">{{ collect($predictions)->where('urgency_level', '>=', 3)->where('urgency_level', '<', 5)->count() }}</div>
                <div class="text-xs text-orange-600 mt-1">Perlu Segera Order</div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-yellow-600">ATTENTION</div>
                <div class="text-2xl font-bold text-yellow-700 mt-1">{{ collect($predictions)->where('urgency_level', 2)->count() }}</div>
                <div class="text-xs text-yellow-600 mt-1">Dalam Pengamatan</div>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-green-600">SAFE</div>
                <div class="text-2xl font-bold text-green-700 mt-1">{{ collect($predictions)->where('urgency_level', 1)->count() }}</div>
                <div class="text-xs text-green-600 mt-1">Stok Aman</div>
            </div>
        </div>

        <!-- Main Table -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Stok Saat Ini</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Rata-rata Penjualan/Hari</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Reorder Point</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Hari Tersisa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Lead Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Rekomendasi Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($predictions as $pred)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ $pred['nama_barang'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $pred['kode_barang'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <span class="text-gray-900">{{ number_format($pred['stok_saat_ini'], 0, ',', '.') }}</span>
                                    <div class="text-xs text-gray-500">Min: {{ $pred['stok_minimum'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ number_format($pred['average_daily_sales'], 2, ',', '.') }} unit/hari
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    <span class="font-semibold">{{ number_format($pred['reorder_point'], 0, ',', '.') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                        @if($pred['days_until_stockout'] <= 7)
                                            bg-red-100 text-red-700
                                        @elseif($pred['days_until_stockout'] <= 14)
                                            bg-orange-100 text-orange-700
                                        @elseif($pred['days_until_stockout'] <= 30)
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-green-100 text-green-700
                                        @endif
                                    ">
                                        {{ number_format($pred['days_until_stockout'], 1, ',', '.') }} hari
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                    {{ $pred['lead_time_days'] }} hari
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                        @if($pred['urgency_level'] == 5)
                                            bg-red-100 text-red-700
                                        @elseif($pred['urgency_level'] == 4)
                                            bg-red-100 text-red-700
                                        @elseif($pred['urgency_level'] == 3)
                                            bg-orange-100 text-orange-700
                                        @elseif($pred['urgency_level'] == 2)
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-green-100 text-green-700
                                        @endif
                                    ">
                                        {{ $pred['status'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($pred['should_order'])
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                                            {{ number_format($pred['recommended_quantity'], 0, ',', '.') }} unit
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('prediction.show', $pred['id']) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                                    <p>Belum ada data penjualan untuk prediksi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="font-semibold text-blue-900 mb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                Cara Kerja Rekomendasi Order
            </h3>
            <ul class="text-sm text-blue-800 space-y-1 ml-7">
                <li><strong>Reorder Point (ROP):</strong> (Rata-rata penjualan 90 hari × Lead time) + Safety stock</li>
                <li><strong>Rekomendasi Order:</strong> Trend terbaru 7 hari × 30 hari (berbasis tren penjualan terkini)</li>
                <li><strong>Status:</strong> Diperbarui setiap hari berdasarkan stok dan pola penjualan real-time</li>
            </ul>
        </div>
    </div>
</x-app-layout>
