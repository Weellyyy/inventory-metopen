<x-app-layout>
    <div>
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900">Analisis Prediktif Stok</h1>
            <p class="text-gray-600 mt-2">Prediksi kapan harus melakukan restock berdasarkan data historis penjualan</p>
        </div>

        <!-- Notification Section for Urgent Orders -->
        @php
            $urgentOrders = collect($predictions)->filter(fn($p) => $p['should_order']);
        @endphp
        
        <div id="urgent-orders-container" class="mb-6 space-y-3">
        @if($urgentOrders->isNotEmpty())
            @foreach($urgentOrders as $urgent)
            <div class="bg-gradient-to-r from-red-50 to-orange-50 border-2 border-red-300 rounded-lg p-4 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-red-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="font-bold text-red-700 text-lg">{{ $urgent['nama_barang'] }} ({{ $urgent['kode_barang'] }})</span>
                            <span class="ml-auto px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full">URGENT</span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Stok Sekarang:</span>
                                <p class="font-bold text-lg text-gray-900">{{ number_format($urgent['stok_saat_ini'], 0, ',', '.') }} unit</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Reorder Point:</span>
                                <p class="font-bold text-lg text-gray-900">{{ number_format($urgent['reorder_point'], 0, ',', '.') }} unit</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Pesan Sekarang:</span>
                                <p class="font-bold text-lg text-blue-600">{{ number_format($urgent['recommended_quantity'], 0, ',', '.') }} unit</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Kapan Tiba:</span>
                                <p class="font-bold text-lg text-gray-900">{{ $urgent['estimated_arrival_date'] }}</p>
                            </div>
                        </div>
                        <div class="mt-3 text-xs text-gray-700">
                            <strong>Kecepatan Penjualan:</strong> {{ number_format($urgent['recent_average_daily_sales'], 2, ',', '.') }} unit/hari | 
                            <strong>Lead Time:</strong> {{ $urgent['lead_time_days'] }} hari | 
                            <strong>Supplier:</strong> {{ $urgent['supplier_name'] }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-red-600">CRITICAL</div>
                <div class="text-2xl font-bold text-red-700 mt-1" data-card="critical">{{ collect($predictions)->where('urgency_level', 5)->count() }}</div>
                <div class="text-xs text-red-600 mt-1">Stok Habis</div>
            </div>
            
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-orange-600">URGENT</div>
                <div class="text-2xl font-bold text-orange-700 mt-1" data-card="urgent">{{ collect($predictions)->where('urgency_level', '>=', 3)->where('urgency_level', '<', 5)->count() }}</div>
                <div class="text-xs text-orange-600 mt-1">Perlu Segera Order</div>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-yellow-600">ATTENTION</div>
                <div class="text-2xl font-bold text-yellow-700 mt-1" data-card="attention">{{ collect($predictions)->where('urgency_level', 2)->count() }}</div>
                <div class="text-xs text-yellow-600 mt-1">Dalam Pengamatan</div>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="text-sm font-semibold text-green-600">SAFE</div>
                <div class="text-2xl font-bold text-green-700 mt-1" data-card="safe">{{ collect($predictions)->where('urgency_level', 1)->count() }}</div>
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kapan Harus Pesan</th>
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
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold 
                                            @if($pred['days_until_order'] <= 0)
                                                bg-red-100 text-red-700
                                            @elseif($pred['days_until_order'] <= 3)
                                                bg-orange-100 text-orange-700
                                            @elseif($pred['days_until_order'] <= 7)
                                                bg-yellow-100 text-yellow-700
                                            @else
                                                bg-blue-100 text-blue-700
                                            @endif
                                        ">
                                            @if($pred['days_until_order'] <= 0)
                                                {{ $pred['predicted_order_date_formatted']->translatedFormat('d M Y') }}
                                            @else
                                                {{ $pred['predicted_order_date'] }}
                                            @endif
                                        </span>
                                        <div class="text-xs text-gray-600 mt-1">Tiba: {{ $pred['estimated_arrival_date'] }}</div>
                                    </div>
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
                                        <div class="flex flex-col gap-1">
                                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold">
                                                {{ number_format($pred['recommended_quantity'], 0, ',', '.') }} unit
                                            </span>
                                            <span class="text-xs text-gray-500 text-center">(30 hari)</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-sm">-</span>
                                    @endif
                                </td>
                                {{-- FIX: Gunakan $pred['id'] langsung di Blade, bukan di JavaScript --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="/prediction/{{ $pred['id'] }}" class="text-blue-600 hover:text-blue-900 font-medium">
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
                Cara Kerja Sistem Prediktif
            </h3>
            <ul class="text-sm text-blue-800 space-y-2 ml-7">
                <li><strong>Reorder Point (ROP):</strong> (Rata-rata penjualan 90 hari × Lead time) + Safety stock</li>
                <li><strong>Kapan Harus Pesan:</strong> Tanggal prediksi ketika stok akan mencapai ROP (berdasarkan kecepatan penjualan real-time)</li>
                <li><strong>Rekomendasi Order:</strong> Jumlah untuk kebutuhan 30 hari (berbasis trend penjualan terkini 7 hari)</li>
                <li><strong>Estimasi Tiba:</strong> Tanggal barang diperkirakan tiba (Kapan Pesan + Lead Time)</li>
                <li><strong>Notifikasi Urgent:</strong> Muncul di atas ketika stok mendekati atau sudah di bawah ROP, dengan rekomendasi order langsung</li>
            </ul>
        </div>
    </div>

    {{-- Simpan base URL untuk dipakai di JavaScript --}}
    @push('scripts')
    <script>
        const BASE_URL = '{{ url("/prediction") }}';

        // Configuration for auto-refresh
        const REFRESH_INTERVAL = 30000; // 30 seconds
        let refreshTimer = null;

        // Function to format numbers with Indonesian locale
        function formatNumber(num, decimals = 0) {
            return new Intl.NumberFormat('id-ID', { 
                minimumFractionDigits: decimals, 
                maximumFractionDigits: decimals 
            }).format(num);
        }

        // Function to fetch predictions data from API
        async function fetchPredictionsData() {
            try {
                const response = await fetch('{{ route("api.predictions") }}');
                if (!response.ok) throw new Error('API Error');
                const data = await response.json();
                updateUI(data);
            } catch (error) {
                console.error('Error fetching predictions:', error);
            }
        }

        // Function to update UI with new data
        function updateUI(data) {
            updateSummaryCards(data);
            updateTable(data.predictions);
            updateUrgentOrders(data.predictions);
            
            const timestamp = document.getElementById('last-update-time');
            if (timestamp) {
                timestamp.textContent = data.timestamp;
            }
        }

        // Update summary cards
        function updateSummaryCards(data) {
            document.querySelector('[data-card="critical"]').textContent = data.critical_count;
            document.querySelector('[data-card="urgent"]').textContent = data.urgent_count;
            document.querySelector('[data-card="attention"]').textContent = data.attention_count;
            document.querySelector('[data-card="safe"]').textContent = data.safe_count;
        }

        // Update table rows
        function updateTable(predictions) {
            const tbody = document.querySelector('table tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            if (predictions.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                            <p>Belum ada data penjualan untuk prediksi</p>
                        </td>
                    </tr>
                `;
                return;
            }

            predictions.forEach(pred => {
                const daysColor = pred.days_until_stockout <= 7 ? 'bg-red-100 text-red-700' :
                                 pred.days_until_stockout <= 14 ? 'bg-orange-100 text-orange-700' :
                                 pred.days_until_stockout <= 30 ? 'bg-yellow-100 text-yellow-700' :
                                 'bg-green-100 text-green-700';

                const statusColor = pred.urgency_level === 5 ? 'bg-red-100 text-red-700' :
                                  pred.urgency_level === 4 ? 'bg-red-100 text-red-700' :
                                  pred.urgency_level === 3 ? 'bg-orange-100 text-orange-700' :
                                  pred.urgency_level === 2 ? 'bg-yellow-100 text-yellow-700' :
                                  'bg-green-100 text-green-700';

                const orderDaysColor = pred.days_until_order <= 0 ? 'bg-red-100 text-red-700' :
                                      pred.days_until_order <= 3 ? 'bg-orange-100 text-orange-700' :
                                      pred.days_until_order <= 7 ? 'bg-yellow-100 text-yellow-700' :
                                      'bg-blue-100 text-blue-700';

                const row = `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">${pred.nama_barang}</div>
                            <div class="text-xs text-gray-500">${pred.kode_barang}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <span class="text-gray-900">${formatNumber(pred.stok_saat_ini)}</span>
                            <div class="text-xs text-gray-500">Min: ${pred.stok_minimum}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            ${formatNumber(pred.average_daily_sales, 2)} unit/hari
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            <span class="font-semibold">${formatNumber(pred.reorder_point, 0)}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold ${daysColor}">
                                ${formatNumber(pred.days_until_stockout, 1)} hari
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-bold ${orderDaysColor}">
                                    ${pred.predicted_order_date}
                                </span>
                                <div class="text-xs text-gray-600 mt-1">Tiba: ${pred.estimated_arrival_date}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            ${pred.lead_time_days} hari
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold ${statusColor}">
                                ${pred.status}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            ${pred.should_order ? `
                                <div class="flex flex-col gap-1">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-bold">
                                        ${formatNumber(pred.recommended_quantity)} unit
                                    </span>
                                    <span class="text-xs text-gray-500 text-center">(30 hari)</span>
                                </div>
                            ` : '<span class="text-gray-400 text-sm">-</span>'}
                        </td>
                        {{-- FIX: Gunakan BASE_URL yang sudah didefinisikan di atas --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="${BASE_URL}/${pred.id}" class="text-blue-600 hover:text-blue-900 font-medium">
                                Detail
                            </a>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Update urgent orders section
        function updateUrgentOrders(predictions) {
            const urgentOrders = predictions.filter(p => p.should_order);
            const urgentContainer = document.getElementById('urgent-orders-container');
            
            if (!urgentContainer) return;

            if (urgentOrders.length === 0) {
                urgentContainer.innerHTML = '';
                return;
            }

            let html = '';
            urgentOrders.forEach(urgent => {
                html += `
                    <div class="bg-gradient-to-r from-red-50 to-orange-50 border-2 border-red-300 rounded-lg p-4 shadow-sm">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-red-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="font-bold text-red-700 text-lg">${urgent.nama_barang} (${urgent.kode_barang})</span>
                                    <span class="ml-auto px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full">URGENT</span>
                                </div>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">Stok Sekarang:</span>
                                        <p class="font-bold text-lg text-gray-900">${formatNumber(urgent.stok_saat_ini)} unit</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Reorder Point:</span>
                                        <p class="font-bold text-lg text-gray-900">${formatNumber(urgent.reorder_point)} unit</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Pesan Sekarang:</span>
                                        <p class="font-bold text-lg text-blue-600">${formatNumber(urgent.recommended_quantity)} unit</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Kapan Tiba:</span>
                                        <p class="font-bold text-lg text-gray-900">${urgent.estimated_arrival_date}</p>
                                    </div>
                                </div>
                                <div class="mt-3 text-xs text-gray-700">
                                    <strong>Kecepatan Penjualan:</strong> ${formatNumber(urgent.recent_average_daily_sales, 2)} unit/hari | 
                                    <strong>Lead Time:</strong> ${urgent.lead_time_days} hari | 
                                    <strong>Supplier:</strong> ${urgent.supplier_name}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            urgentContainer.innerHTML = html;
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            fetchPredictionsData();
            refreshTimer = setInterval(fetchPredictionsData, REFRESH_INTERVAL);
        });

        // Cleanup on page unload
        window.addEventListener('beforeunload', function() {
            if (refreshTimer) {
                clearInterval(refreshTimer);
            }
        });
    </script>
    @endpush
</x-app-layout>