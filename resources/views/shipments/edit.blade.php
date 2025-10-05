@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-edit mr-2"></i>Edit Surat Jalan
    </h1>

    <form action="{{ route('shipments.update', $shipment) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Informasi Dasar Pengiriman -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="origin" class="block text-gray-700 font-medium mb-2">Asal Pengiriman *</label>
                <input type="text" name="origin" id="origin" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('origin', $shipment->origin) }}" required>
            </div>

            <div>
                <label for="destination" class="block text-gray-700 font-medium mb-2">Tujuan Pengiriman *</label>
                <input type="text" name="destination" id="destination" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('destination', $shipment->destination) }}" required>
            </div>
        </div>

        <div>
            <label for="items" class="block text-gray-700 font-medium mb-2">Barang yang Dikirim *</label>
            <textarea name="items" id="items" rows="3"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                required>{{ old('items', $shipment->formatted_items) }}</textarea>
            <p class="text-sm text-gray-500 mt-1">Pisahkan setiap barang dengan koma</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="driver_name" class="block text-gray-700 font-medium mb-2">Nama Driver *</label>
                <input type="text" name="driver_name" id="driver_name" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('driver_name', $shipment->driver_name) }}" required>
            </div>

            <div>
                <label for="vehicle_number" class="block text-gray-700 font-medium mb-2">Nomor Kendaraan *</label>
                <input type="text" name="vehicle_number" id="vehicle_number" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('vehicle_number', $shipment->vehicle_number) }}" required>
            </div>
        </div>

        <!-- Informasi Bisnis Baru -->
        <div class="border-t pt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-building mr-2"></i>Informasi Bisnis
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label for="supplier" class="block text-gray-700 font-medium mb-2">Supplier</label>
                    <input type="text" name="supplier" id="supplier" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('supplier', $shipment->supplier) }}">
                </div>

                <div>
                    <label for="importir" class="block text-gray-700 font-medium mb-2">Importir</label>
                    <input type="text" name="importir" id="importir" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('importir', $shipment->importir) }}">
                </div>

                <div>
                    <label for="payment" class="block text-gray-700 font-medium mb-2">Payment</label>
                    <input type="text" name="payment" id="payment" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('payment', $shipment->payment) }}">
                </div>

                <div>
                    <label for="etd" class="block text-gray-700 font-medium mb-2">ETD</label>
                    <input type="date" name="etd" id="etd" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('etd', $shipment->etd ? $shipment->etd->format('Y-m-d') : '') }}">
                </div>

                <div>
                    <label for="eta" class="block text-gray-700 font-medium mb-2">ETA</label>
                    <input type="date" name="eta" id="eta" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('eta', $shipment->eta ? $shipment->eta->format('Y-m-d') : '') }}">
                </div>

                <div>
                    <label for="receive_in_plb" class="block text-gray-700 font-medium mb-2">Receive in PLB</label>
                    <input type="date" name="receive_in_plb" id="receive_in_plb" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('receive_in_plb', $shipment->receive_in_plb ? $shipment->receive_in_plb->format('Y-m-d') : '') }}">
                </div>

                <div>
                    <label for="receive_in_warehouse" class="block text-gray-700 font-medium mb-2">Receive in Warehouse</label>
                    <input type="date" name="receive_in_warehouse" id="receive_in_warehouse" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('receive_in_warehouse', $shipment->receive_in_warehouse ? $shipment->receive_in_warehouse->format('Y-m-d') : '') }}">
                </div>

                <div>
                    <label for="aobm" class="block text-gray-700 font-medium mb-2">AOBM</label>
                    <input type="text" name="aobm" id="aobm" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('aobm', $shipment->aobm) }}">
                </div>

                <div>
                    <label for="odbm" class="block text-gray-700 font-medium mb-2">ODBM</label>
                    <input type="text" name="odbm" id="odbm" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('odbm', $shipment->odbm) }}">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="log" class="block text-gray-700 font-medium mb-2">Log</label>
                    <textarea name="log" id="log" rows="3"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">{{ old('log', $shipment->log) }}</textarea>
                </div>

                <div>
                    <label for="status" class="block text-gray-700 font-medium mb-2">Status *</label>
                    <select name="status" id="status" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border" required>
                        <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="on-delivery" {{ $shipment->status == 'on-delivery' ? 'selected' : '' }}>On Delivery</option>
                        <option value="delivered" {{ $shipment->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="reconciled" value="1" 
                        {{ $shipment->reconciled ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-gray-700">Reconciled</span>
                </label>
            </div>
        </div>

        <div class="flex space-x-3 pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-save mr-2"></i>Update Surat Jalan
            </button>
            <a href="{{ route('shipments.show', $shipment) }}" 
                class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition font-medium">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
        </div>
    </form>
</div>
@endsection