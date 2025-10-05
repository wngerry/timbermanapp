@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-file-alt mr-2"></i>Buat Surat Jalan Baru
    </h1>

    <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Informasi Dasar Pengiriman -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="origin" class="block text-gray-700 font-medium mb-2">Asal Pengiriman *</label>
                <input type="text" name="origin" id="origin" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('origin') }}" required placeholder="Contoh: Gudang Pusat Jakarta">
            </div>

            <div>
                <label for="destination" class="block text-gray-700 font-medium mb-2">Tujuan Pengiriman *</label>
                <input type="text" name="destination" id="destination" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('destination') }}" required placeholder="Contoh: Toko Bandung">
            </div>
        </div>

        <div>
            <label for="items" class="block text-gray-700 font-medium mb-2">Barang yang Dikirim *</label>
            <textarea name="items" id="items" rows="3"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                required placeholder="Pisahkan dengan koma. Contoh: Laptop, Mouse, Keyboard">{{ old('items') }}</textarea>
            <p class="text-sm text-gray-500 mt-1">Pisahkan setiap barang dengan koma</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="driver_name" class="block text-gray-700 font-medium mb-2">Nama Driver *</label>
                <input type="text" name="driver_name" id="driver_name" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('driver_name') }}" required placeholder="Nama lengkap driver">
            </div>

            <div>
                <label for="vehicle_number" class="block text-gray-700 font-medium mb-2">Nomor Kendaraan *</label>
                <input type="text" name="vehicle_number" id="vehicle_number" 
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    value="{{ old('vehicle_number') }}" required placeholder="Contoh: B 1234 ABC">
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
                        value="{{ old('supplier') }}" placeholder="Nama supplier">
                </div>

                <div>
                    <label for="importir" class="block text-gray-700 font-medium mb-2">Importir</label>
                    <input type="text" name="importir" id="importir" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('importir') }}" placeholder="Nama importir">
                </div>

                <div>
                    <label for="payment" class="block text-gray-700 font-medium mb-2">Payment</label>
                    <input type="text" name="payment" id="payment" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('payment') }}" placeholder="Status pembayaran">
                </div>

                <div>
                    <label for="etd" class="block text-gray-700 font-medium mb-2">ETD (Estimated Time Departure)</label>
                    <input type="date" name="etd" id="etd" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('etd') }}">
                </div>

                <div>
                    <label for="eta" class="block text-gray-700 font-medium mb-2">ETA (Estimated Time Arrival)</label>
                    <input type="date" name="eta" id="eta" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('eta') }}">
                </div>

                <div>
                    <label for="receive_in_plb" class="block text-gray-700 font-medium mb-2">Receive in PLB</label>
                    <input type="date" name="receive_in_plb" id="receive_in_plb" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('receive_in_plb') }}">
                </div>

                <div>
                    <label for="receive_in_warehouse" class="block text-gray-700 font-medium mb-2">Receive in Warehouse</label>
                    <input type="date" name="receive_in_warehouse" id="receive_in_warehouse" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('receive_in_warehouse') }}">
                </div>

                <div>
                    <label for="aobm" class="block text-gray-700 font-medium mb-2">AOBM</label>
                    <input type="text" name="aobm" id="aobm" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('aobm') }}" placeholder="Additional On Board Measurement">
                </div>

                <div>
                    <label for="odbm" class="block text-gray-700 font-medium mb-2">ODBM</label>
                    <input type="text" name="odbm" id="odbm" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        value="{{ old('odbm') }}" placeholder="Other Documentation Bill of Material">
                </div>
            </div>

            <div>
                <label for="log" class="block text-gray-700 font-medium mb-2">Log</label>
                <textarea name="log" id="log" rows="3"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                    placeholder="Catatan logistik">{{ old('log') }}</textarea>
            </div>
        </div>

        <div class="flex space-x-3 pt-4">
            <button type="submit" 
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                <i class="fas fa-save mr-2"></i>Buat Surat Jalan
            </button>
            <a href="{{ route('shipments.index') }}" 
                class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </form>
</div>
@endsection