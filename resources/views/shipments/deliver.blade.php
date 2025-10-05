@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-box mr-2"></i>Konfirmasi Serah Terima
    </h1>

    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <h2 class="font-semibold text-lg mb-2">Informasi Pengiriman</h2>
        <p><strong>No. Surat Jalan:</strong> {{ $shipment->surat_jalan_number }}</p>
        <p><strong>Driver:</strong> {{ $shipment->driver_name }}</p>
        <p><strong>Tujuan:</strong> {{ $shipment->destination }}</p>
    </div>

    <form action="{{ route('shipments.deliver', $shipment) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label for="recipient_name" class="block text-gray-700 font-medium mb-2">
                Nama Penerima *
            </label>
            <input type="text" name="recipient_name" id="recipient_name" 
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                required placeholder="Nama lengkap penerima">
        </div>

        <div>
            <label for="proof_image" class="block text-gray-700 font-medium mb-2">
                Upload Bukti Foto Serah Terima *
            </label>
            <input type="file" name="proof_image" id="proof_image" 
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                accept="image/*" required>
            <p class="text-sm text-gray-500 mt-1">Format: JPEG, PNG, JPG, GIF (Max: 2MB)</p>
        </div>

        <div class="bg-yellow-50 p-4 rounded-lg">
            <h3 class="font-semibold text-yellow-800 mb-2">
                <i class="fas fa-exclamation-triangle mr-2"></i>Perhatian
            </h3>
            <p class="text-yellow-700 text-sm">
                Dengan mengkonfirmasi serah terima, status pengiriman akan berubah menjadi "Delivered" 
                dan tidak dapat diubah kembali.
            </p>
        </div>

        <div class="flex space-x-3 pt-4">
            <button type="submit" 
                class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-medium">
                <i class="fas fa-check-circle mr-2"></i>Konfirmasi Serah Terima
            </button>
            <a href="{{ route('shipments.show', $shipment) }}" 
                class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition font-medium">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </form>
</div>
@endsection