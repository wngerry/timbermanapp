@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<style>
    #map { height: 400px; }
    .tracking-timeline { border-left: 2px solid #e5e7eb; margin-left: 16px; }
</style>
@endsection

@section('content')
<div class="max-w-6xl mx-auto bg-white shadow-md rounded-lg overflow-hidden">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold">Tracking Pengiriman</h1>
                <p class="text-blue-100 mt-1">No. Surat Jalan: {{ $shipment->surat_jalan_number }}</p>
            </div>
            <div class="text-right">
                <div class="text-lg font-semibold">{{ $shipment->origin }} → {{ $shipment->destination }}</div>
                <div class="text-blue-100 mt-1">Driver: {{ $shipment->driver_name }}</div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <!-- Status & QR Code -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-2">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-lg mb-3">Status Pengiriman</h3>
                    <div class="flex items-center justify-between">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div class="text-sm font-medium">Dibuat</div>
                        </div>
                        
                        <div class="flex-1 h-1 bg-gray-300 mx-2"></div>
                        
                        <div class="text-center">
                            <div class="w-12 h-12 {{ $shipment->status != 'pending' ? 'bg-blue-500' : 'bg-gray-300' }} rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-truck text-white"></i>
                            </div>
                            <div class="text-sm font-medium">Dalam Pengiriman</div>
                        </div>
                        
                        <div class="flex-1 h-1 bg-gray-300 mx-2"></div>
                        
                        <div class="text-center">
                            <div class="w-12 h-12 {{ $shipment->status == 'delivered' ? 'bg-green-500' : 'bg-gray-300' }} rounded-full flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <div class="text-sm font-medium">Terkirim</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg text-center">
                <h3 class="font-semibold text-lg mb-3">QR Code</h3>
                @if($shipment->qr_code)
                    <img src="{{ asset('storage/' . $shipment->qr_code) }}" 
                         alt="QR Code" class="w-48 h-48 mx-auto border rounded-lg">
                    <p class="text-sm text-gray-600 mt-2">Scan untuk update lokasi</p>
                @else
                    <div class="text-gray-500">QR Code tidak tersedia</div>
                @endif
            </div>
        </div>

        <!-- Map -->
        <div class="mb-6">
            <h3 class="font-semibold text-lg mb-3">Peta Lokasi</h3>
            <div id="map" class="rounded-lg border"></div>
        </div>

        <!-- Tracking History -->
        <div>
            <h3 class="font-semibold text-lg mb-3">Riwayat Perjalanan</h3>
            <div class="tracking-timeline pl-6">
                @foreach($trackingHistory as $history)
                <div class="mb-6 relative">
                    <div class="absolute -left-7 mt-1 w-4 h-4 bg-blue-500 rounded-full border-4 border-white"></div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold">{{ $history->location }}</h4>
                                <p class="text-gray-600 text-sm">{{ $history->notes }}</p>
                            </div>
                            <div class="text-right text-sm text-gray-500">
                                {{ $history->recorded_at->format('d M Y H:i') }}
                            </div>
                        </div>
                        @if($history->latitude && $history->longitude)
                        <div class="text-xs text-gray-500 mt-1">
                            Koordinat: {{ $history->latitude }}, {{ $history->longitude }}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
    // Initialize map
    var map = L.map('map').setView([-6.2, 106.8], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}/