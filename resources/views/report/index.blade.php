<x-app-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Laporan</h1>
        <p class="text-sm text-gray-500">Generate dan export laporan inventory</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            Filter Laporan
        </h2>
        
        <form method="GET" action="{{ route('report.index') }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laporan</label>
                    <select class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="rekap_stok">Rekap Stok</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="w-full pl-10 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" onchange="this.form.submit()">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="w-full pl-10 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" onchange="this.form.submit()">
                    </div>
                </div>
            </div>
        </form>

        <div class="flex gap-3">
            <a href="{{ route('report.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export PDF
            </a>
            <a href="{{ route('report.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-blue-50/50 p-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800">Rekap Stok Barang</h2>
            <p class="text-sm text-gray-500">Periode: {{ \Carbon\Carbon::parse($startDate)->format('j/n/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('j/n/Y') }}</p>
        </div>
        
        <table class="w-full text-center">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 text-left">Kode</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 text-left">Nama Barang</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600">Kategori</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600">Stok Awal</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600">Masuk</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600">Keluar</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600">Stok Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($items as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-bold text-gray-800 text-left">{{ $item->kode_barang }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 text-left">{{ $item->nama_barang }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs">{{ $item->kategori }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $item->stok_awal }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">+{{ $item->masuk_periode }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-red-600">-{{ $item->keluar_periode }}</td>
                    <td class="px-6 py-4 text-sm font-bold">
                        <span class="{{ $item->stok_akhir <= $item->safety_stock ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }} px-3 py-1 rounded-full">
                            {{ $item->stok_akhir }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 font-bold border-t-2 border-gray-200">
                <tr>
                    <td colspan="3" class="px-6 py-4 text-left text-gray-800">Total</td>
                    <td class="px-6 py-4 text-gray-800">{{ $totals['stok_awal'] }}</td>
                    <td class="px-6 py-4 text-green-600">+{{ $totals['masuk'] }}</td>
                    <td class="px-6 py-4 text-red-600">-{{ $totals['keluar'] }}</td>
                    <td class="px-6 py-4 text-gray-800">{{ $totals['stok_akhir'] }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</x-app-layout>