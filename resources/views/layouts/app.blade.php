<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipment Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('shipments.index') }}" class="text-xl font-bold">
                        <i class="fas fa-shipping-fast mr-2"></i>Shipment Tracker
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('shipments.index') }}" class="hover:text-blue-200">
                        <i class="fas fa-list mr-1"></i>Daftar Surat Jalan
                    </a>
                    <a href="{{ route('shipments.create') }}" class="hover:text-blue-200">
                        <i class="fas fa-plus mr-1"></i>Buat Baru
                    </a>
                    <a href="{{ route('shipments.scan') }}" class="hover:text-blue-200">
                        <i class="fas fa-qrcode mr-1"></i>Scan QR
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <strong><i class="fas fa-exclamation-triangle mr-2"></i>Error!</strong> 
                    <ul class="list-disc pl-5 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="max-w-7xl mx-auto text-center">
            <p>&copy; {{ date('Y') }} Shipment Tracking System. All rights reserved.</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>