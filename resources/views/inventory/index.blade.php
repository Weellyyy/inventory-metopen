<x-app-layout>
    <div x-data="{ isModalOpen: false, isEditMode: false, isAddStockMode: false, showNotificationModal: false, currentItemId: null, form: { kode_barang: '', nama_barang: '', kategori: '', stok: '', safety_stock: '', harga: '' }, stockForm: { jumlah: '', catatan: '' } }">
        
        <!-- Header -->
        <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Kelola Barang</h1>
            <p class="text-gray-600 mt-1">Manajemen data barang dan stok inventory</p>
        </div>
        <div class="flex gap-3">
            <button @click="showNotificationModal = true" class="bg-red-500 hover:bg-red-600 transition-colors text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a.968.968 0 00-1.788 0l-7.848 12.986a.968.968 0 00.844 1.461h15.696c.82 0 1.023-.984.844-1.461L10.894 2.553z"></path></svg>
                Lihat Notifikasi ({{ $criticalCount }})
            </button>
            <button @click="isModalOpen = true; isEditMode = false; form = { kode_barang: '', nama_barang: '', kategori: '', stok: '', safety_stock: '', harga: '' }" class="bg-blue-600 hover:bg-blue-700 transition-colors text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Barang
            </button>
        </div>
    </div>

    <!-- Alert Box -->
    @if($criticalCount > 0)
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <div class="flex gap-3">
                <svg class="w-6 h-6 text-red-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <div>
                    <h3 class="font-bold text-red-900">Peringatan Stok Menipis!</h3>
                    <p class="text-red-800 text-sm">Terdapat <span class="font-bold">{{ $criticalCount }} barang</span> dengan stok yang perlu segera di-restock. Silakan cek tabel di bawah untuk detail barang yang menipis.</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex gap-4 items-end">
            <div class="flex-1">
                <form method="GET" action="{{ route('inventory.index') }}" class="flex gap-2">
                    <div class="relative flex-1">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input 
                            type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Cari berdasarkan nama atau kode barang..." 
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>
                    
                    <select name="kategori" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">Semua</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @if(request('kategori') == $category) selected @endif>{{ $category }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors font-medium">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Kode Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Nama Barang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($items as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $item->kode_barang }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $item->nama_barang }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $item->kategori }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->stok }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->stok <= $item->safety_stock)
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 flex items-center gap-1 w-fit">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                        Menipis
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 flex items-center gap-1 w-fit">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        Aman
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <button 
                                        @click="
                                            isAddStockMode = true;
                                            currentItemId = {{ $item->id }};
                                            stockForm.jumlah = '';
                                            stockForm.catatan = '';
                                            isModalOpen = true;
                                        "
                                        class="text-green-600 hover:text-green-900 p-2 hover:bg-green-50 rounded-lg transition-colors" title="Tambah Stok">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                    <button 
                                        @click="
                                            isEditMode = true;
                                            isAddStockMode = false;
                                            currentItemId = {{ $item->id }};
                                            fetch('/inventory/{{ $item->id }}/edit')
                                                .then(r => r.json())
                                                .then(data => {
                                                    form.kode_barang = data.kode_barang;
                                                    form.nama_barang = data.nama_barang;
                                                    form.kategori = data.kategori;
                                                    form.stok = data.stok;
                                                    form.safety_stock = data.safety_stock;
                                                    form.harga = data.harga;
                                                    isModalOpen = true;
                                                });
                                        "
                                        class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button 
                                        type="button" 
                                        @click="if (confirm('Apakah Anda yakin ingin menghapus barang ini?')) { document.getElementById('delete-form-{{ $item->id }}').submit(); }"
                                        class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>

                                <!-- Hidden Delete Form -->
                                <form id="delete-form-{{ $item->id }}" action="{{ route('inventory.destroy', $item->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <p>Tidak ada barang ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Backdrop & Container -->
    <div x-show="isModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-gray-500 bg-opacity-75 transition-opacity"
         @click.away="isModalOpen = false"></div>

    <!-- Modal Content -->
    <div x-show="isModalOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-0"
         @click.away="isModalOpen = false">
        <div class="relative bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all w-full sm:max-w-lg"
             @click.stop>
                
                <!-- Form Edit Barang -->
                <form x-show="!isAddStockMode" :action="isEditMode ? '/inventory/' + currentItemId : '{{ route('inventory.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEditMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>
                    
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4" id="modal-title">
                            <span x-show="!isEditMode">Tambah Barang Baru</span>
                            <span x-show="isEditMode">Edit Barang</span>
                        </h3>
                        
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Barang</label>
                                    <input type="text" name="kode_barang" x-model="form.kode_barang" required class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: CHT-001">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Barang</label>
                                    <input type="text" name="nama_barang" x-model="form.nama_barang" required class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Chitato Sapi">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                    <input type="text" name="kategori" x-model="form.kategori" required class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Snack">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                    <input type="number" name="harga" x-model="form.harga" required class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="12000">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 border-t pt-4 mt-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
                                    <input type="number" name="stok" x-model="form.stok" required class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="0">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-red-600 mb-1">Batas Minimum (Safety Stock)</label>
                                    <input type="number" name="safety_stock" x-model="form.safety_stock" required class="w-full rounded-lg border border-red-300 focus:border-red-500 focus:ring-red-500 bg-red-50" placeholder="Contoh: 20">
                                    <p class="text-[10px] text-gray-500 mt-1">Sistem akan memberi peringatan jika stok menyentuh angka ini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            <span x-show="!isEditMode">Tambah Barang</span>
                            <span x-show="isEditMode">Perbarui Barang</span>
                        </button>
                        <button type="button" @click="isModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>

                <!-- Form Tambah Stok (Barang Masuk) -->
                <form x-show="isAddStockMode" :action="'/inventory/' + currentItemId + '/add-stock'" method="POST">
                    @csrf
                    
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4">Tambah Stok Barang</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah yang Diterima</label>
                                <input type="number" name="jumlah" x-model="stockForm.jumlah" required min="1" class="w-full rounded-lg border border-green-300 focus:border-green-500 focus:ring-green-500 bg-green-50" placeholder="Contoh: 100">
                                <p class="text-[10px] text-gray-500 mt-1">Otomatis akan dicatat sebagai transaksi "Barang Masuk".</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                <input type="text" name="catatan" x-model="stockForm.catatan" class="w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Contoh: Dari supplier PT. ABC">
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Catat Barang Masuk
                        </button>
                        <button type="button" @click="isModalOpen = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Notifikasi Stok Menipis (Inventory Page) -->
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
                            @if($criticalCount > 0)
                                <p class="text-sm text-gray-600 mb-4">
                                    Terdapat <span class="font-bold text-red-600">{{ $criticalCount }} barang</span> dengan stok yang sudah mencapai atau melampaui batas minimum. Silakan segera lakukan restock untuk memastikan ketersediaan stok yang cukup.
                                </p>
                                
                                <div class="space-y-3 max-h-96 overflow-y-auto">
                                    @php
                                        $criticalItems = \App\Models\Item::whereColumn('stok', '<=', 'safety_stock')->get();
                                    @endphp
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>