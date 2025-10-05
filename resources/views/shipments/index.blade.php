@extends('layouts.app')

@section('styles')
<style>
    .filter-sidebar {
        position: fixed;
        left: -400px;
        top: 0;
        width: 380px;
        height: 100vh;
        background: white;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        transition: left 0.3s ease;
        z-index: 1000;
        overflow-y: auto;
        padding: 20px;
    }
    .filter-sidebar.open {
        left: 0;
    }
    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
        display: none;
    }
    .overlay.show {
        display: block;
    }
    .filter-toggle-btn {
        position: fixed;
        left: 20px;
        top: 100px;
        z-index: 1001;
    }
    .table-container {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }
    .sticky-header {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .search-info-btn {
        cursor: help;
    }
    .tooltip {
        position: relative;
        display: inline-block;
    }
    .tooltip .tooltiptext {
        visibility: hidden;
        width: 300px;
        background-color: #1f2937;
        color: white;
        text-align: left;
        border-radius: 6px;
        padding: 12px;
        position: absolute;
        z-index: 1002;
        bottom: 125%;
        left: 50%;
        margin-left: -150px;
        opacity: 0;
        transition: opacity 0.3s;
        font-size: 0.875rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }
    .tooltip:hover .tooltiptext {
        visibility: visible;
        opacity: 1;
    }
    .close-sidebar {
        position: absolute;
        top: 15px;
        right: 15px;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #6b7280;
    }
    .close-sidebar:hover {
        color: #374151;
    }
</style>
@endsection

@section('content')
<!-- Overlay -->
<div class="overlay" id="overlay"></div>

<!-- Filter Toggle Button -->
<button class="filter-toggle-btn bg-blue-600 text-white px-4 py-3 rounded-r-lg shadow-lg hover:bg-blue-700 transition" id="filterToggle">
    <i class="fas fa-filter mr-2"></i>Filter
    @if(request()->anyFilled(['search', 'status', 'reconciled', 'supplier', 'importir', 'payment', 'etd_from', 'etd_to', 'eta_from', 'eta_to']))
    <span class="bg-red-500 text-white rounded-full w-2 h-2 absolute -top-1 -right-1"></span>
    @endif
</button>

<!-- Filter Sidebar -->
<div class="filter-sidebar" id="filterSidebar">
    <button class="close-sidebar" id="closeSidebar">
        <i class="fas fa-times"></i>
    </button>

    <div class="mb-6">
        <h3 class="font-semibold text-xl text-gray-800 mb-4">
            <i class="fas fa-filter mr-2"></i>Filter & Pencarian
        </h3>
        
        <!-- Reset Filter Button -->
        <a href="{{ route('shipments.index') }}" 
            class="w-full bg-gray-500 text-white px-4 py-3 rounded-lg hover:bg-gray-600 transition font-medium text-center block mb-4">
            <i class="fas fa-redo mr-2"></i>Reset Semua Filter
        </a>
    </div>

    <form action="{{ route('shipments.index') }}" method="GET" class="space-y-6">
        <!-- Advanced Search -->
        <div class="filter-section">
            <div class="flex items-center mb-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mr-2">
                    <i class="fas fa-search mr-1"></i>Pencarian Advanced
                </label>
                <div class="tooltip search-info-btn">
                    <i class="fas fa-info-circle text-blue-500 hover:text-blue-700"></i>
                    <div class="tooltiptext">
                        <strong>Cara Penggunaan:</strong><br>
                        • <strong>Koma (,)</strong>: Mencari lebih dari satu keyword<br>
                        &nbsp;&nbsp;Contoh: <code>PT,PERSEROAN</code><br>
                        • <strong>NOT</strong>: Mengecualikan data<br>
                        &nbsp;&nbsp;Contoh: <code>NOT PT</code><br>
                        • <strong>Kombinasi</strong>: NOT dengan koma<br>
                        &nbsp;&nbsp;Contoh: <code>NOT PT,PERSEROAN</code>
                    </div>
                </div>
            </div>
            <input type="text" name="search" id="search" 
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                value="{{ request('search') }}" 
                placeholder="Contoh: PT,PERSEROAN atau NOT PT">
        </div>

        <!-- Quick Filters -->
        <div class="filter-section">
            <h4 class="font-medium text-gray-700 mb-3 text-sm border-b pb-2">Filter Cepat</h4>
            <div class="space-y-4">
                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-600 mb-2">Status</label>
                    <select name="status" id="status" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="on-delivery" {{ request('status') == 'on-delivery' ? 'selected' : '' }}>On Delivery</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>
                </div>

                <!-- Reconciled Filter -->
                <div>
                    <label for="reconciled" class="block text-sm font-medium text-gray-600 mb-2">Reconciled</label>
                    <select name="reconciled" id="reconciled" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                        <option value="">Semua</option>
                        <option value="1" {{ request('reconciled') == '1' ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ request('reconciled') == '0' ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <!-- Supplier Filter -->
                <div>
                    <label for="supplier" class="block text-sm font-medium text-gray-600 mb-2">Supplier</label>
                    <input type="text" name="supplier" id="supplier" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ request('supplier') }}" 
                        placeholder="Cari supplier...">
                </div>

                <!-- Importir Filter -->
                <div>
                    <label for="importir" class="block text-sm font-medium text-gray-600 mb-2">Importir</label>
                    <input type="text" name="importir" id="importir" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ request('importir') }}" 
                        placeholder="Cari importir...">
                </div>

                <!-- Payment Filter -->
                <div>
                    <label for="payment" class="block text-sm font-medium text-gray-600 mb-2">Payment</label>
                    <select name="payment" id="payment" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                        <option value="">Semua Payment</option>
                        <option value="LUNAS" {{ request('payment') == 'LUNAS' ? 'selected' : '' }}>LUNAS</option>
                        <option value="DP" {{ request('payment') == 'DP' ? 'selected' : '' }}>DP</option>
                        <option value="BELUM BAYAR" {{ request('payment') == 'BELUM BAYAR' ? 'selected' : '' }}>BELUM BAYAR</option>
                        <option value="CASH" {{ request('payment') == 'CASH' ? 'selected' : '' }}>CASH</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Date Range Filters -->
        <div class="filter-section">
            <h4 class="font-medium text-gray-700 mb-3 text-sm border-b pb-2">Filter Tanggal</h4>
            <div class="space-y-4">
                <!-- ETD Range -->
                <div>
                    <label for="etd_from" class="block text-sm font-medium text-gray-600 mb-2">ETD From</label>
                    <input type="date" name="etd_from" id="etd_from" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ request('etd_from') }}">
                </div>

                <div>
                    <label for="etd_to" class="block text-sm font-medium text-gray-600 mb-2">ETD To</label>
                    <input type="date" name="etd_to" id="etd_to" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ request('etd_to') }}">
                </div>

                <!-- ETA Range -->
                <div>
                    <label for="eta_from" class="block text-sm font-medium text-gray-600 mb-2">ETA From</label>
                    <input type="date" name="eta_from" id="eta_from" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ request('eta_from') }}">
                </div>

                <div>
                    <label for="eta_to" class="block text-sm font-medium text-gray-600 mb-2">ETA To</label>
                    <input type="date" name="eta_to" id="eta_to" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ request('eta_to') }}">
                </div>
            </div>
        </div>

        <!-- Sort Options -->
        <div class="filter-section">
            <h4 class="font-medium text-gray-700 mb-3 text-sm border-b pb-2">Pengurutan</h4>
            <div class="space-y-4">
                <div>
                    <label for="sort" class="block text-sm font-medium text-gray-600 mb-2">Urutkan Berdasarkan</label>
                    <select name="sort" id="sort" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                        <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Tanggal Buat</option>
                        <option value="surat_jalan_number" {{ request('sort') == 'surat_jalan_number' ? 'selected' : '' }}>No. Surat Jalan</option>
                        <option value="supplier" {{ request('sort') == 'supplier' ? 'selected' : '' }}>Supplier</option>
                        <option value="eta" {{ request('sort') == 'eta' ? 'selected' : '' }}>ETA</option>
                        <option value="etd" {{ request('sort') == 'etd' ? 'selected' : '' }}>ETD</option>
                        <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Status</option>
                    </select>
                </div>

                <div>
                    <label for="direction" class="block text-sm font-medium text-gray-600 mb-2">Arah Urutan</label>
                    <select name="direction" id="direction" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                        <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descending (Terbaru)</option>
                        <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascending (Terlama)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="filter-section">
            <button type="submit" 
                class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-filter mr-2"></i>Terapkan Filter
            </button>
        </div>
    </form>

    <!-- Active Filters Badges -->
    @php
        function getRemoveFilterUrl($key) {
            $query = request()->query();
            unset($query[$key]);
            return url()->current() . '?' . http_build_query($query);
        }
    @endphp

    @if(request()->anyFilled(['search', 'status', 'reconciled', 'supplier', 'importir', 'payment', 'etd_from', 'etd_to', 'eta_from', 'eta_to']))
    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
        <h4 class="font-semibold text-blue-800 mb-3 text-sm">Filter Aktif:</h4>
        <div class="flex flex-wrap gap-2">
            @if(request('search'))
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs flex items-center">
                Pencarian: "{{ request('search') }}"
                <a href="{{ getRemoveFilterUrl('search') }}" class="ml-2 text-blue-600 hover:text-blue-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            @if(request('status'))
            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs flex items-center">
                Status: {{ ucfirst(request('status')) }}
                <a href="{{ getRemoveFilterUrl('status') }}" class="ml-2 text-green-600 hover:text-green-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            @if(request('reconciled') !== '')
            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-xs flex items-center">
                Reconciled: {{ request('reconciled') ? 'Yes' : 'No' }}
                <a href="{{ getRemoveFilterUrl('reconciled') }}" class="ml-2 text-purple-600 hover:text-purple-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            @if(request('supplier'))
            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs flex items-center">
                Supplier: {{ request('supplier') }}
                <a href="{{ getRemoveFilterUrl('supplier') }}" class="ml-2 text-orange-600 hover:text-orange-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            @if(request('importir'))
            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs flex items-center">
                Importir: {{ request('importir') }}
                <a href="{{ getRemoveFilterUrl('importir') }}" class="ml-2 text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
            
            @if(request('payment'))
            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs flex items-center">
                Payment: {{ request('payment') }}
                <a href="{{ getRemoveFilterUrl('payment') }}" class="ml-2 text-indigo-600 hover:text-indigo-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- Main Content -->
<div class="max-w-full mx-auto bg-white shadow-md rounded-lg overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200 sticky-header">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Daftar Surat Jalan Pengiriman</h1>
                <p class="text-gray-600">Kelola semua surat jalan pengiriman</p>
            </div>
            <div class="text-sm text-gray-500">
                Total: <span class="font-semibold">{{ $shipments->total() }}</span> data
            </div>
        </div>
    </div>

    <div class="p-6">
        <!-- Action Buttons -->
        <div class="mb-6 flex justify-between items-center">
            <div class="flex space-x-2">
                <a href="{{ route('shipments.create') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-plus mr-2"></i>Buat Surat Jalan Baru
                </a>
                
                <a href="{{ route('shipments.scan') }}" 
                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-qrcode mr-2"></i>Scan QR Code
                </a>
            </div>
            
            <div class="text-sm text-gray-500">
                Halaman {{ $shipments->currentPage() }} dari {{ $shipments->lastPage() }}
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="min-w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Number</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Supplier</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Log</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Importir</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">ETD</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">ETA</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Payment</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Receive in PLB</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Receive in Warehouse</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Reconciled</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">AOBM</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">ODBM</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                        <th class="border border-gray-300 px-4 py-2 text-left text-sm font-medium text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments as $shipment)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="font-mono text-sm">{{ $shipment->surat_jalan_number }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $shipment->created_at->format('d M Y') }}
                            </div>
                            @if($shipment->qr_code)
                            <img src="{{ asset('storage/' . $shipment->qr_code) }}" 
                                 alt="QR Code" class="w-8 h-8 mt-1 object-contain">
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="max-w-xs truncate" title="{{ $shipment->supplier }}">
                                {{ $shipment->supplier ?? '-' }}
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="max-w-xs truncate" title="{{ $shipment->log }}">
                                {{ $shipment->log ?? '-' }}
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="max-w-xs truncate" title="{{ $shipment->importir }}">
                                {{ $shipment->importir ?? '-' }}
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            @if($shipment->etd)
                                <div class="text-sm">{{ $shipment->etd->format('d M Y') }}</div>
                            @else
                                <div class="text-gray-400">-</div>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            @if($shipment->eta)
                                <div class="text-sm">{{ $shipment->eta->format('d M Y') }}</div>
                            @else
                                <div class="text-gray-400">-</div>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="max-w-xs truncate" title="{{ $shipment->payment }}">
                                {{ $shipment->payment ?? '-' }}
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            @if($shipment->receive_in_plb)
                                <div class="text-sm">{{ $shipment->receive_in_plb->format('d M Y') }}</div>
                            @else
                                <div class="text-gray-400">-</div>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            @if($shipment->receive_in_warehouse)
                                <div class="text-sm">{{ $shipment->receive_in_warehouse->format('d M Y') }}</div>
                            @else
                                <div class="text-gray-400">-</div>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                {{ $shipment->reconciled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $shipment->reconciled_status }}
                            </span>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="max-w-xs truncate" title="{{ $shipment->aobm }}">
                                {{ $shipment->aobm ?? '-' }}
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="max-w-xs truncate" title="{{ $shipment->odbm }}">
                                {{ $shipment->odbm ?? '-' }}
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                @if($shipment->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($shipment->status == 'on-delivery') bg-blue-100 text-blue-800
                                @elseif($shipment->status == 'delivered') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($shipment->status) }}
                            </span>
                        </td>
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="flex flex-wrap gap-1">
                                <a href="{{ route('shipments.show', $shipment) }}" 
                                   class="bg-blue-500 text-white px-2 py-1 rounded text-xs hover:bg-blue-600 flex items-center"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('shipments.track', $shipment->surat_jalan_number) }}" 
                                   class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600 flex items-center"
                                   title="Tracking">
                                    <i class="fas fa-map-marker-alt"></i>
                                </a>
                                @if($shipment->status != 'delivered')
                                <a href="{{ route('shipments.deliver-form', $shipment) }}" 
                                   class="bg-orange-500 text-white px-2 py-1 rounded text-xs hover:bg-orange-600 flex items-center"
                                   title="Konfirmasi Serah Terima">
                                    <i class="fas fa-box"></i>
                                </a>
                                @endif
                                <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" 
                                      onsubmit="return confirm('Hapus surat jalan?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 text-white px-2 py-1 rounded text-xs hover:bg-red-600 flex items-center"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="14" class="border border-gray-300 px-4 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <div class="text-lg mb-2">Tidak ada data ditemukan</div>
                            <div class="text-sm">Coba ubah filter atau buat surat jalan baru</div>
                            @if(request()->anyFilled(['search', 'status', 'reconciled', 'supplier', 'importir']))
                            <a href="{{ route('shipments.index') }}" 
                               class="inline-block mt-2 bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                Tampilkan Semua Data
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $shipments->firstItem() }} - {{ $shipments->lastItem() }} dari {{ $shipments->total() }} data
            </div>
            <div class="flex space-x-1">
                {{ $shipments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Toggle filter sidebar
    const filterToggle = document.getElementById('filterToggle');
    const filterSidebar = document.getElementById('filterSidebar');
    const closeSidebar = document.getElementById('closeSidebar');
    const overlay = document.getElementById('overlay');

    function openSidebar() {
        filterSidebar.classList.add('open');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebarFunc() {
        filterSidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.style.overflow = 'auto';
    }

    filterToggle.addEventListener('click', openSidebar);
    closeSidebar.addEventListener('click', closeSidebarFunc);
    overlay.addEventListener('click', closeSidebarFunc);

    // Close sidebar with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebarFunc();
        }
    });

    // Auto submit form when some filters change
    const autoSubmitFilters = ['status', 'reconciled', 'payment', 'sort', 'direction'];
    autoSubmitFilters.forEach(filterId => {
        const element = document.getElementById(filterId);
        if (element) {
            element.addEventListener('change', function() {
                this.form.submit();
                closeSidebarFunc(); // Close sidebar after applying filter
            });
        }
    });

    // Add example text to search input on focus
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('focus', function() {
            if (!this.value) {
                this.placeholder = 'Contoh: PT,PERSEROAN (OR search) atau NOT PT (exclude)';
            }
        });
        
        searchInput.addEventListener('blur', function() {
            this.placeholder = 'Contoh: PT,PERSEROAN atau NOT PT atau NOT PT,PERSEROAN';
        });
    }

    // Initialize filters based on URL parameters
    document.addEventListener('DOMContentLoaded', function() {
        // Scroll to top of table when paginating
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(() => {
                    document.querySelector('.table-container').scrollTo(0, 0);
                }, 100);
            });
        });

        // Open sidebar if there are active filters on page load
        @if(request()->anyFilled(['search', 'status', 'reconciled', 'supplier', 'importir', 'payment', 'etd_from', 'etd_to', 'eta_from', 'eta_to']))
        setTimeout(() => {
            openSidebar();
        }, 500);
        @endif
    });
</script>
@endsection