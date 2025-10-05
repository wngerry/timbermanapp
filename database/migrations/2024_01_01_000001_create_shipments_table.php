<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('surat_jalan_number')->unique();
            
            // Kolom baru sesuai permintaan
            $table->string('supplier')->nullable();
            $table->text('log')->nullable();
            $table->string('importir')->nullable();
            $table->date('etd')->nullable(); // Estimated Time Departure
            $table->date('eta')->nullable(); // Estimated Time Arrival
            $table->string('payment')->nullable();
            $table->date('receive_in_plb')->nullable();
            $table->date('receive_in_warehouse')->nullable();
            $table->boolean('reconciled')->default(false);
            $table->string('aobm')->nullable(); // Additional On Board Measurement
            $table->string('odbm')->nullable(); // Other Documentation Bill of Material
            
            // Kolom existing
            $table->string('origin');
            $table->string('destination');
            $table->text('items');
            $table->string('driver_name');
            $table->string('vehicle_number');
            $table->string('current_location')->nullable();
            $table->decimal('current_lat', 10, 8)->nullable();
            $table->decimal('current_lng', 11, 8)->nullable();
            $table->string('status')->default('pending');
            $table->string('recipient_name')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->string('proof_image')->nullable();
            $table->string('qr_code')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};