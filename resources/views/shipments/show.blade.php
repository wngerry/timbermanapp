@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto bg-white shadow-md rounded-lg overflow-hidden">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold">Detail Surat Jalan</h1>
                <p class="text-blue-100 mt-1">No. Surat Jalan: {{ $shipment->surat_jalan_number }}</p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 rounded-full text-sm font-medium 
                    @if($shipment->status == 'pending') bg-yellow-400 text-yellow-800
                    @elseif($shipment->status == 'on-delivery') bg-blue-400 text-blue-800
                    @elseif($shipment->status == 'delivered') bg-green-400 text-green-800
                    @else bg-gray-400 text-gray-800 @endif">
                    {{ ucfirst($shipment->status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Shipment Details -->
            <div class="lg:col-span-2">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-lg mb-3">Informasi Pengiriman</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="font-medium text-gray-700">Asal:</label>
                            <p class="mt-1">{{ $shipment->origin }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Tujuan:</label>
                            <p class="mt-1">{{ $shipment->destination }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Driver:</label>
                            <p class="mt-1">{{ $shipment->driver_name }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Kendaraan:</label>
                            <p class="mt-1">{{ $shipment->vehicle_number }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="font-medium text-gray-700">Barang:</label>
                            <p class="mt-1">{{ $shipment->formatted_items }}</p>
                        </div>
                        @if($shipment->current_location)
                        <div class="md:col-span-2">
                            <label class="font-medium text-gray-700">Lokasi Terkini:</label>
                            <p class="mt-1">{{ $shipment->current_location }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Informasi Bisnis -->
                <div class="bg-gray-50 p-4 rounded-lg mt-4">
                    <h3 class="font-semibold text-lg mb-3">Informasi Bisnis</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="font-medium text-gray-700">Supplier:</label>
                            <p class="mt-1">{{ $shipment->supplier ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Importir:</label>
                            <p class="mt-1">{{ $shipment->importir ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Payment:</label>
                            <p class="mt-1">{{ $shipment->payment ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">ETD:</label>
                            <p class="mt-1">{{ $shipment->etd ? $shipment->etd->format('d M Y') : '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">ETA:</label>
                            <p class="mt-1">{{ $shipment->eta ? $shipment->eta->format('d M Y') : '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Receive in PLB:</label>
                            <p class="mt-1">{{ $shipment->receive_in_plb ? $shipment->receive_in_plb->format('d M Y') : '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Receive in Warehouse:</label>
                            <p class="mt-1">{{ $shipment->receive_in_warehouse ? $shipment->receive_in_warehouse->format('d M Y') : '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">Reconciled:</label>
                            <p class="mt-1">
                                <span class="px-2 py-1 rounded text-xs font-medium 
                                    {{ $shipment->reconciled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $shipment->reconciled_status }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">AOBM:</label>
                            <p class="mt-1">{{ $shipment->aobm ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="font-medium text-gray-700">ODBM:</label>
                            <p class="mt-1">{{ $shipment->odbm ?? '-' }}</p>
                        </div>
                        @if($shipment->log)
                        <div class="md:col-span-3">
                            <label class="font-medium text-gray-700">Log:</label>
                            <p class="mt-1">{{ $shipment->log }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- QR Code -->
            <div class="bg-gray-50 p-4 rounded-lg text-center">
                <h3 class="font-semibold text-lg mb-3">QR Code</h3>
                @if($shipment->qr_code)
                    <img src="{{ asset('storage/' . $shipment->qr_code) }}" 
                         alt="QR Code" class="w-48 h-48 mx-auto border rounded-lg">
                    <p class="text-sm text-gray-600 mt-2">Scan untuk update lokasi</p>
                    <a href="{{ route('shipments.track', $shipment->surat_jalan_number) }}" 
                       class="inline-block mt-2 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                        <i class="fas fa-external-link-alt mr-1"></i>Track Pengiriman
                    </a>
                @else
                    <div class="text-gray-500">QR Code tidak tersedia</div>
                @endif
            </div>
        </div>

        <!-- Delivery Confirmation Section -->
        @if($shipment->status != 'delivered')
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <h4 class="font-semibold text-green-800 mb-2">
                <i class="fas fa-box mr-2"></i>Konfirmasi Serah Terima
            </h4>
            <p class="text-green-700 text-sm mb-3">
                Jika barang sudah sampai di tujuan dan diterima oleh customer, klik tombol berikut untuk mengkonfirmasi serah terima.
            </p>
            <a href="{{ route('shipments.deliver-form', $shipment) }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Serah Terima Barang
            </a>
        </div>
        @else
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h4 class="font-semibold text-blue-800 mb-2">
                <i class="fas fa-check-circle mr-2"></i>Pengiriman Selesai
            </h4>
            <p class="text-blue-700 text-sm">
                Barang sudah diterima oleh <strong>{{ $shipment->recipient_name }}</strong> 
                pada {{ $shipment->received_at->format('d M Y H:i') }}
            </p>
            @if($shipment->proof_image)
            <div class="mt-3">
                <p class="text-blue-700 text-sm mb-2">Bukti Serah Terima:</p>
                <img src="{{ asset('storage/' . $shipment->proof_image) }}" 
                     alt="Bukti Serah Terima" class="w-48 h-36 object-cover rounded border">
            </div>
            @endif
        </div>
        @endif

        <!-- Tracking History -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-3">Riwayat Tracking</h3>
            @if($trackingHistory->count() > 0)
            <div class="space-y-4">
                @foreach($trackingHistory as $history)
                <div class="bg-gray-50 p-4 rounded-lg border-l-4 
                    @if($history->status == 'pending') border-yellow-500
                    @elseif($history->status == 'on-delivery') border-blue-500
                    @elseif($history->status == 'delivered') border-green-500
                    @else border-gray-500 @endif">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-semibold">{{ $history->location }}</h4>
                            <p class="text-gray-600 text-sm mt-1">{{ $history->notes }}</p>
                            @if($history->latitude && $history->longitude)
                            <p class="text-xs text-gray-500 mt-1">
                                Koordinat: {{ $history->latitude }}, {{ $history->longitude }}
                            </p>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 rounded text-xs font-medium 
                                @if($history->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($history->status == 'on-delivery') bg-blue-100 text-blue-800
                                @elseif($history->status == 'delivered') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($history->status) }}
                            </span>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $history->recorded_at->format('d M Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-gray-50 p-4 rounded-lg text-center text-gray-500">
                <i class="fas fa-history text-2xl mb-2"></i>
                <p>Belum ada riwayat tracking</p>
            </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3 pt-6 border-t">
            <a href="{{ route('shipments.edit', $shipment) }}" 
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <a href="{{ route('shipments.track', $shipment->surat_jalan_number) }}" 
               class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                <i class="fas fa-map-marker-alt mr-2"></i>Lihat Tracking
            </a>
            <a href="{{ route('shipments.index') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
            </a>
            
            @if($shipment->status != 'delivered')
            <a href="{{ route('shipments.scan') }}" 
               class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                <i class="fas fa-qrcode mr-2"></i>Update Lokasi via Scan
            </a>
            @endif
            
            <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" 
                  onsubmit="return confirm('Hapus surat jalan ini?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection