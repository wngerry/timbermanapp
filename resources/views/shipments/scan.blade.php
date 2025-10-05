@extends('layouts.app')

@section('styles')
<style>
    #preview {
        width: 100%;
        height: 400px;
        border: 2px dashed #ccc;
        border-radius: 8px;
    }
    .scanner-active {
        border-color: #10B981;
        background-color: #ECFDF5;
    }
</style>
@endsection

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-qrcode mr-2"></i>Scan QR Code Surat Jalan
    </h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- QR Scanner -->
        <div>
            <h3 class="font-semibold text-lg mb-3">Scanner QR Code</h3>
            <div id="preview" class="mb-4"></div>
            <div class="text-center">
                <button id="startScanner" 
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-camera mr-2"></i>Mulai Scan
                </button>
                <button id="stopScanner" 
                    class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition font-medium ml-2 hidden">
                    <i class="fas fa-stop mr-2"></i>Stop Scan
                </button>
            </div>
            
            <div id="scannerResult" class="mt-4 hidden">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    <h4 class="font-semibold">QR Code Terdeteksi!</h4>
                    <p id="detectedCode" class="mt-1"></p>
                    <button id="processResult" 
                        class="bg-green-600 text-white px-4 py-2 rounded mt-2 hover:bg-green-700">
                        Proses Hasil Scan
                    </button>
                </div>
            </div>
        </div>

        <!-- Manual Input -->
        <div>
            <h3 class="font-semibold text-lg mb-3">Atau Input Manual</h3>
            <form action="{{ route('shipments.process-scan') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label for="surat_jalan_number" class="block text-gray-700 font-medium mb-2">
                        No. Surat Jalan *
                    </label>
                    <input type="text" name="surat_jalan_number" id="surat_jalan_number" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        placeholder="Masukkan nomor surat jalan" required>
                </div>
                
                <div>
                    <label for="location" class="block text-gray-700 font-medium mb-2">
                        Lokasi Terkini *
                    </label>
                    <input type="text" name="location" id="location" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        placeholder="Masukkan lokasi saat ini" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-gray-700 font-medium mb-2">Latitude</label>
                        <input type="text" name="latitude" id="latitude" 
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                            placeholder="Otomatis terisi">
                    </div>
                    <div>
                        <label for="longitude" class="block text-gray-700 font-medium mb-2">Longitude</label>
                        <input type="text" name="longitude" id="longitude" 
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                            placeholder="Otomatis terisi">
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-gray-700 font-medium mb-2">Catatan</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"
                        placeholder="Tambahkan catatan (opsional)"></textarea>
                </div>

                <button type="submit" 
                    class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-medium">
                    <i class="fas fa-location-arrow mr-2"></i>Update Lokasi
                </button>
            </form>
        </div>
    </div>

    <!-- Current Location Auto-detect -->
    <div class="mt-6 p-4 bg-blue-50 rounded-lg">
        <h3 class="font-semibold text-lg mb-2">Deteksi Lokasi Otomatis</h3>
        <div class="flex items-center justify-between">
            <div>
                <p id="locationStatus" class="text-gray-600">Klik tombol untuk mendeteksi lokasi</p>
                <p id="coordinates" class="text-sm text-gray-500 mt-1"></p>
            </div>
            <button id="getLocation" 
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                <i class="fas fa-map-marker-alt mr-2"></i>Deteksi Lokasi
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>
<script>
    // Auto-detect location
    document.getElementById('getLocation').addEventListener('click', function() {
        const locationStatus = document.getElementById('locationStatus');
        const coordinates = document.getElementById('coordinates');
        
        locationStatus.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mendeteksi lokasi...';
        
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Fill the form fields
                    document.getElementById('latitude').value = lat;
                    document.getElementById('longitude').value = lng;
                    
                    // Update status
                    locationStatus.innerHTML = '<i class="fas fa-check-circle text-green-500 mr-2"></i>Lokasi berhasil dideteksi';
                    coordinates.textContent = `Lat: ${lat}, Lng: ${lng}`;
                    
                    // Reverse geocoding to get address
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.display_name) {
                                document.getElementById('location').value = data.display_name;
                            }
                        });
                },
                function(error) {
                    let errorMessage = 'Gagal mendeteksi lokasi: ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage += 'Akses lokasi ditolak';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage += 'Informasi lokasi tidak tersedia';
                            break;
                        case error.TIMEOUT:
                            errorMessage += 'Timeout mendeteksi lokasi';
                            break;
                        default:
                            errorMessage += 'Error tidak diketahui';
                    }
                    locationStatus.innerHTML = `<i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>${errorMessage}`;
                }
            );
        } else {
            locationStatus.innerHTML = '<i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>Browser tidak mendukung geolocation';
        }
    });

    // Simple QR Code scanner simulation (in real implementation, use proper QR scanner library)
    document.getElementById('startScanner').addEventListener('click', function() {
        const preview = document.getElementById('preview');
        const startBtn = document.getElementById('startScanner');
        const stopBtn = document.getElementById('stopScanner');
        
        // Simulate scanner activation
        preview.innerHTML = `
            <div class="h-full flex items-center justify-center flex-col">
                <i class="fas fa-camera text-4xl text-green-500 mb-2"></i>
                <p class="text-green-600 font-medium">Scanner Aktif</p>
                <p class="text-gray-500 text-sm mt-2">Arahkan kamera ke QR Code</p>
                <div class="mt-4 w-48 h-48 border-2 border-green-500 rounded-lg relative">
                    <div class="absolute inset-0 border-2 border-white animate-pulse"></div>
                </div>
            </div>
        `;
        preview.classList.add('scanner-active');
        
        startBtn.classList.add('hidden');
        stopBtn.classList.remove('hidden');
        
        // Simulate QR code detection after 3 seconds
        setTimeout(() => {
            // In real implementation, this would be the actual scanned data
            const sampleSuratJalan = 'SJ202401010001';
            document.getElementById('detectedCode').textContent = `Nomor: ${sampleSuratJalan}`;
            document.getElementById('surat_jalan_number').value = sampleSuratJalan;
            document.getElementById('scannerResult').classList.remove('hidden');
        }, 3000);
    });

    document.getElementById('stopScanner').addEventListener('click', function() {
        const preview = document.getElementById('preview');
        const startBtn = document.getElementById('startScanner');
        const stopBtn = document.getElementById('stopScanner');
        
        preview.innerHTML = '<div class="h-full flex items-center justify-center text-gray-400"><i class="fas fa-qrcode text-6xl"></i></div>';
        preview.classList.remove('scanner-active');
        
        startBtn.classList.remove('hidden');
        stopBtn.classList.add('hidden');
        document.getElementById('scannerResult').classList.add('hidden');
    });

    document.getElementById('processResult').addEventListener('click', function() {
        // Auto-fill the location field and get coordinates
        document.getElementById('location').value = 'Lokasi dari scan QR Code';
        document.getElementById('getLocation').click();
    });
</script>
@endsection