<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\TrackingHistory;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample shipments dengan data lengkap kolom baru
        $shipment1 = Shipment::create([
            'surat_jalan_number' => 'SJ202401150001',
            'origin' => 'Gudang Pusat Jakarta',
            'destination' => 'Toko Bandung',
            'items' => json_encode(['Laptop', 'Mouse', 'Keyboard']),
            'driver_name' => 'Budi Santoso',
            'vehicle_number' => 'B 1234 ABC',
            'status' => 'on-delivery',
            'current_location' => 'Tol Cipularang KM 50',
            'current_lat' => -6.90389,
            'current_lng' => 107.61861,
            
            // Kolom baru
            'supplier' => 'PT. Supplier Indonesia',
            'log' => 'Logistik via darat dengan truk container - Prioritas tinggi',
            'importir' => 'PT. Importir Jaya Abadi',
            'etd' => Carbon::now()->subDays(5),
            'eta' => Carbon::now()->addDays(2),
            'payment' => 'LUNAS',
            'receive_in_plb' => Carbon::now()->subDays(3),
            'receive_in_warehouse' => null,
            'reconciled' => true,
            'aobm' => 'Measurement OK',
            'odbm' => 'Documentation Complete',
        ]);

        $shipment2 = Shipment::create([
            'surat_jalan_number' => 'SJ202401150002',
            'origin' => 'Gudang Surabaya',
            'destination' => 'Toko Malang',
            'items' => json_encode(['Monitor', 'Printer', 'Scanner']),
            'driver_name' => 'Surya Wijaya',
            'vehicle_number' => 'L 5678 DEF',
            'status' => 'pending',
            'current_location' => 'Gudang Surabaya',
            
            // Kolom baru
            'supplier' => 'PT. PERSEROAN Teknologi',
            'log' => 'Menunggu proses clearance',
            'importir' => 'CV. Global Imports',
            'etd' => Carbon::now()->addDays(1),
            'eta' => Carbon::now()->addDays(5),
            'payment' => 'DP 50%',
            'receive_in_plb' => null,
            'receive_in_warehouse' => null,
            'reconciled' => false,
            'aobm' => 'Pending Measurement',
            'odbm' => 'In Progress',
        ]);

        $shipment3 = Shipment::create([
            'surat_jalan_number' => 'SJ202401150003',
            'origin' => 'Pelabuhan Tanjung Priok',
            'destination' => 'Gudang Cikarang',
            'items' => json_encode(['Bahan Baku Elektronik', 'Komponen PC']),
            'driver_name' => 'Ahmad Fauzi',
            'vehicle_number' => 'B 9876 XYZ',
            'status' => 'delivered',
            'current_location' => 'Gudang Cikarang',
            'recipient_name' => 'Dian Sastro',
            'received_at' => Carbon::now()->subDays(1),
            
            // Kolom baru
            'supplier' => 'PT. Global Supplier',
            'log' => 'Pengiriman via laut dan dilanjutkan darat',
            'importir' => 'PT. Mega Import',
            'etd' => Carbon::now()->subDays(10),
            'eta' => Carbon::now()->subDays(2),
            'payment' => 'LUNAS',
            'receive_in_plb' => Carbon::now()->subDays(5),
            'receive_in_warehouse' => Carbon::now()->subDays(1),
            'reconciled' => true,
            'aobm' => 'Final Measurement',
            'odbm' => 'Complete',
        ]);

        $shipment4 = Shipment::create([
            'surat_jalan_number' => 'SJ202401150004',
            'origin' => 'Gudang Medan',
            'destination' => 'Toko Pekanbaru',
            'items' => json_encode(['Furniture', 'Perkakas']),
            'driver_name' => 'Rudi Hartono',
            'vehicle_number' => 'BK 5432 LMN',
            'status' => 'on-delivery',
            'current_location' => 'Tol Medan-Pekanbaru KM 120',
            
            // Kolom baru
            'supplier' => 'CV. Sentral Logistik',
            'log' => 'Pengiriman barang furniture - Handle with care',
            'importir' => 'PT. Furniture Indo',
            'etd' => Carbon::now()->subDays(2),
            'eta' => Carbon::now()->addDays(1),
            'payment' => 'BELUM BAYAR',
            'receive_in_plb' => Carbon::now()->subDays(1),
            'receive_in_warehouse' => null,
            'reconciled' => false,
            'aobm' => 'Standard Measurement',
            'odbm' => 'Basic Documentation',
        ]);

        $shipment5 = Shipment::create([
            'surat_jalan_number' => 'SJ202401150005',
            'origin' => 'Pabrik Tangerang',
            'destination' => 'Distributor Bogor',
            'items' => json_encode(['Textile', 'Bahan Kain']),
            'driver_name' => 'Joko Susilo',
            'vehicle_number' => 'B 2468 OPQ',
            'status' => 'pending',
            'current_location' => 'Pabrik Tangerang',
            
            // Kolom baru
            'supplier' => 'PT. Textile Maju',
            'log' => 'Menunggu konfirmasi pengiriman',
            'importir' => 'PT. Fashion Indonesia',
            'etd' => Carbon::now()->addDays(3),
            'eta' => Carbon::now()->addDays(6),
            'payment' => 'CASH',
            'receive_in_plb' => null,
            'receive_in_warehouse' => null,
            'reconciled' => false,
            'aobm' => 'Not Required',
            'odbm' => 'Not Required',
        ]);

        // Generate QR codes untuk semua shipment
        $shipment1->generateQRCode();
        $shipment2->generateQRCode();
        $shipment3->generateQRCode();
        $shipment4->generateQRCode();
        $shipment5->generateQRCode();

        // Create tracking history untuk shipment1
        TrackingHistory::create([
            'shipment_id' => $shipment1->id,
            'location' => 'Gudang Pusat Jakarta',
            'status' => 'pending',
            'notes' => 'Surat jalan dibuat - Menunggu proses loading',
            'recorded_at' => Carbon::now()->subHours(8),
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment1->id,
            'location' => 'Tol Jakarta-Cikampek',
            'latitude' => -6.29181,
            'longitude' => 107.31061,
            'status' => 'on-delivery',
            'notes' => 'Berangkat dari gudang - Barang dalam kondisi baik',
            'recorded_at' => Carbon::now()->subHours(6),
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment1->id,
            'location' => 'Tol Cipularang KM 50',
            'latitude' => -6.90389,
            'longitude' => 107.61861,
            'status' => 'on-delivery',
            'notes' => 'Dalam perjalanan menuju Bandung - Estimasi 2 jam lagi',
            'recorded_at' => Carbon::now()->subHours(2),
        ]);

        // Create tracking history untuk shipment3 (yang sudah delivered)
        TrackingHistory::create([
            'shipment_id' => $shipment3->id,
            'location' => 'Pelabuhan Tanjung Priok',
            'status' => 'pending',
            'notes' => 'Barang tiba di pelabuhan - Proses clearance',
            'recorded_at' => Carbon::now()->subDays(10),
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment3->id,
            'location' => 'PLB Cakung',
            'status' => 'on-delivery',
            'notes' => 'Barang keluar dari PLB - Menuju gudang Cikarang',
            'recorded_at' => Carbon::now()->subDays(5),
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment3->id,
            'location' => 'Gudang Cikarang',
            'status' => 'delivered',
            'notes' => 'Barang diterima oleh Dian Sastro - Kondisi baik',
            'recorded_at' => Carbon::now()->subDays(1),
        ]);

        // Create tracking history untuk shipment4
        TrackingHistory::create([
            'shipment_id' => $shipment4->id,
            'location' => 'Gudang Medan',
            'status' => 'pending',
            'notes' => 'Barang siap dikirim - Furniture dan perkakas',
            'recorded_at' => Carbon::now()->subDays(2),
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment4->id,
            'location' => 'Tol Medan-Pekanbaru KM 120',
            'status' => 'on-delivery',
            'notes' => 'Dalam perjalanan - Estimasi tiba besok',
            'recorded_at' => Carbon::now()->subHours(4),
        ]);

        // Create proof image untuk shipment3 (yang sudah delivered)
        $proofImagePath = 'proofs/proof_SJ202401150003_' . time() . '.jpg';
        \Storage::disk('public')->put($proofImagePath, file_get_contents(public_path('images/sample-proof.jpg')));
        
        $shipment3->update([
            'proof_image' => $proofImagePath
        ]);

        $this->command->info('Sample data berhasil dibuat!');
        $this->command->info('Total Shipments: ' . Shipment::count());
        $this->command->info('Total Tracking History: ' . TrackingHistory::count());
    }
}