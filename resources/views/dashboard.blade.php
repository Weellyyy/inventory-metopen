<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-sm text-gray-500">Ringkasan inventory dan aktivitas toko Anda</p>
        </div>
        <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 shadow-sm">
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
</x-app-layout>