<?php

use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('shipments.index');
});

// Shipment Routes
Route::resource('shipments', ShipmentController::class);

// Additional routes
Route::get('track/{suratJalanNumber}', [ShipmentController::class, 'track'])
    ->name('shipments.track');
Route::post('shipments/{shipment}/update-location', [ShipmentController::class, 'updateLocation'])
    ->name('shipments.update-location');
    
// Delivery Confirmation Routes
Route::get('shipments/{shipment}/deliver-form', [ShipmentController::class, 'deliverForm'])
    ->name('shipments.deliver-form');
Route::post('shipments/{shipment}/deliver', [ShipmentController::class, 'deliver'])
    ->name('shipments.deliver');

// Scan Routes
Route::get('scan', [ShipmentController::class, 'scan'])->name('shipments.scan');
Route::post('process-scan', [ShipmentController::class, 'processScan'])->name('shipments.process-scan');

// API Routes untuk autocomplete dan mobile
Route::prefix('api')->group(function () {
    Route::get('shipments', [ShipmentController::class, 'apiShipments'])->name('api.shipments');
    Route::get('shipment/{suratJalanNumber}', function ($suratJalanNumber) {
        $shipment = \App\Models\Shipment::where('surat_jalan_number', $suratJalanNumber)
            ->with('trackingHistories')
            ->firstOrFail();
        return response()->json($shipment);
    });
    
    Route::post('shipment/{shipment}/update-location', [ShipmentController::class, 'updateLocation']);
});