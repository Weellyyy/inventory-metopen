<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <div x-data="{ showNotificationModal: false }" class="w-full">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-sm text-gray-500">Ringkasan inventory dan aktivitas toko Anda</p>
            </div>
            <button @click="showNotificationModal = true" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 shadow-sm">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a.968.968 0 00-1.788 0l-7.848 12.986a.968.968 0 00.844 1.461h15.696c.82 0 1.023-.984.844-1.461L10.894 2.553z"></path></svg>
                <span>Lihat Notifikasi ({{ $jumlahMenipis }})</span>
            </button>
        </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500 font-medium">Total Barang</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1" data-total-barang>{{ $totalBarang }}</h3>
        </div>

        <div class="bg-white rounded-xl shadow-sm border {{ $jumlahMenipis > 0 ? 'border-red-200' : 'border-gray-200' }} p-5">
            <p class="text-sm text-gray-500 font-medium">Barang Menipis</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-1" data-jumlah-menipis>{{ $jumlahMenipis }}</h3>
            @if($jumlahMenipis > 0)
                <p class="text-sm text-red-500 mt-2">↓ Perlu restock segera</p>
            @endif
        </div>  
        
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-800 mb-4">Tren Stok Mingguan</h3>
                <div class="relative h-80">
                    <canvas id="trenStokChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-red-100 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="text-red-500">⚠</span> Peringatan Stok Menipis
                </h3>
                
                <div class="space-y-4">
                    @forelse($criticalItems as $item)
                        <div class="border border-red-100 rounded-lg p-4 bg-red-50/30">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="font-bold text-gray-800">{{ $item->nama_barang }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->kode_barang }} • {{ $item->kategori }}</p>
                                </div>
                                <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full uppercase">Menipis</span>
                            </div>
                            
                            <div class="flex items-center gap-3 text-sm mt-4">
                                <span class="font-bold text-red-600">Stok: {{ $item->stok }}</span>
                                <span class="text-gray-500 text-xs">Min: {{ $item->safety_stock }}</span>
                                
                                @php 
                                    // Hitung rasio untuk lebar progress bar (maksimal 100%)
                                    $percent = $item->safety_stock > 0 ? ($item->stok / $item->safety_stock) * 100 : 0; 
                                    $percent = $percent > 100 ? 100 : $percent;
                                @endphp
                                
                                <div class="flex-1 h-2 bg-red-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-red-500" style="width: {{ $percent }}%;"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-gray-500 text-sm">
                            Semua stok barang dalam kondisi aman.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
             <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="font-bold text-gray-800 mb-4">Aktivitas Transaksi (7 Hari Terakhir)</h3>
                <div class="relative h-80">
                    <canvas id="aktivitasTransaksiChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Data dari controller
        const chartData = @json($chartData);
        let trenStokChart = null;
        let aktivitasTransaksiChart = null;

        // Function untuk initialize charts
        function initCharts() {
            // Chart 1: Tren Stok Mingguan
            const ctxStok = document.getElementById('trenStokChart').getContext('2d');
            trenStokChart = new Chart(ctxStok, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Total Stok',
                        data: chartData.stok_harian,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                font: { size: 12, weight: 'bold' }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { font: { size: 11 } },
                            grid: { drawBorder: false }
                        },
                        x: {
                            ticks: { font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });

            // Chart 2: Aktivitas Transaksi
            const ctxTransaksi = document.getElementById('aktivitasTransaksiChart').getContext('2d');
            aktivitasTransaksiChart = new Chart(ctxTransaksi, {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: chartData.barang_masuk,
                            backgroundColor: '#10b981',
                            borderRadius: 4
                        },
                        {
                            label: 'Barang Keluar',
                            data: chartData.barang_keluar,
                            backgroundColor: '#ef4444',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                font: { size: 12, weight: 'bold' }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { font: { size: 11 } },
                            grid: { drawBorder: false }
                        },
                        x: {
                            ticks: { font: { size: 11 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Function untuk update chart data dari API
        async function updateChartData() {
            try {
                const response = await fetch('{{ route("dashboard.chart-data") }}');
                const newData = await response.json();

                // Update chart data
                trenStokChart.data.labels = newData.labels;
                trenStokChart.data.datasets[0].data = newData.stok_harian;
                trenStokChart.update();

                aktivitasTransaksiChart.data.labels = newData.labels;
                aktivitasTransaksiChart.data.datasets[0].data = newData.barang_masuk;
                aktivitasTransaksiChart.data.datasets[1].data = newData.barang_keluar;
                aktivitasTransaksiChart.update();

                // Update summary cards
                document.querySelectorAll('[data-total-barang]')[0].innerText = newData.totalBarang;
                document.querySelectorAll('[data-jumlah-menipis]')[0].innerText = newData.jumlahMenipis;

                // Update notification button
                document.querySelector('button span').innerText = `Lihat Notifikasi (${newData.jumlahMenipis})`;

            } catch (error) {
                console.error('Error updating chart:', error);
            }
        }

        // Initialize charts on page load
        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
            
            // Update chart setiap 30 detik
            setInterval(updateChartData, 30000);
        });
    </script>

        <!-- Modal Notifikasi Stok Menipis -->
        <div x-show="showNotificationModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background -->
                <div x-show="showNotificationModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showNotificationModal = false"></div>

                <!-- Modal Card -->
                <div x-show="showNotificationModal" class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:w-full sm:max-w-2xl">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg leading-6 font-bold text-gray-900">
                                    Peringatan Stok Menipis
                                </h3>
                            </div>
                            <button @click="showNotificationModal = false" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Content -->
                        <div class="mt-4">
                            @if($jumlahMenipis > 0)
                                <p class="text-sm text-gray-600 mb-4">
                                    Terdapat <span class="font-bold text-red-600">{{ $jumlahMenipis }} barang</span> dengan stok yang sudah mencapai atau melampaui batas minimum. Silakan segera lakukan restock untuk memastikan ketersediaan stok yang cukup.
                                </p>
                                
                                <div class="space-y-3 max-h-96 overflow-y-auto">
                                    @foreach($criticalItems as $item)
                                        <div class="border border-red-200 rounded-lg p-4 bg-red-50/50 hover:bg-red-50 transition-colors">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex-1">
                                                    <p class="font-bold text-gray-800">{{ $item->nama_barang }}</p>
                                                    <div class="flex gap-3 mt-1">
                                                        <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">Kode: {{ $item->kode_barang }}</span>
                                                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">{{ $item->kategori }}</span>
                                                    </div>
                                                </div>
                                                <span class="bg-red-600 text-white text-[10px] font-bold px-3 py-1 rounded-full whitespace-nowrap ml-2">KRITIS</span>
                                            </div>
                                            
                                            <div class="grid grid-cols-3 gap-3 mt-3">
                                                <div class="bg-white p-2 rounded">
                                                    <p class="text-[10px] text-gray-500 font-medium">Stok Saat Ini</p>
                                                    <p class="text-lg font-bold text-red-600">{{ $item->stok }}</p>
                                                </div>
                                                <div class="bg-white p-2 rounded">
                                                    <p class="text-[10px] text-gray-500 font-medium">Minimum Stok</p>
                                                    <p class="text-lg font-bold text-gray-800">{{ $item->safety_stock }}</p>
                                                </div>
                                                <div class="bg-white p-2 rounded">
                                                    <p class="text-[10px] text-gray-500 font-medium">Harga Unit</p>
                                                    <p class="text-lg font-bold text-gray-800">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                                                </div>
                                            </div>

                                            <!-- Progress Bar -->
                                            @php 
                                                $percent = $item->safety_stock > 0 ? ($item->stok / $item->safety_stock) * 100 : 0; 
                                                $percent = $percent > 100 ? 100 : $percent;
                                            @endphp
                                            <div class="mt-3">
                                                <div class="flex justify-between mb-1">
                                                    <span class="text-[10px] text-gray-600">Progress Stok</span>
                                                    <span class="text-[10px] font-bold text-red-600">{{ round($percent) }}%</span>
                                                </div>
                                                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full bg-red-600" style="width: {{ $percent }}%;"></div>
                                                </div>
                                            </div>

                                            <div class="mt-3">
                                                <a href="{{ route('inventory.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">→ Lihat detail barang</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="flex-shrink-0 flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mx-auto mb-4">
                                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-600 font-medium">Semua stok barang dalam kondisi aman</p>
                                    <p class="text-sm text-gray-500 mt-1">Tidak ada barang yang perlu di-restock saat ini.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button @click="showNotificationModal = false" class="w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Tutup
                        </button>
                        <a href="{{ route('inventory.index') }}" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors mt-3 sm:mt-0">
                            Kelola Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>