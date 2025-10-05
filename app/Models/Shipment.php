<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'surat_jalan_number',
        'supplier',
        'log',
        'importir',
        'etd',
        'eta',
        'payment',
        'receive_in_plb',
        'receive_in_warehouse',
        'reconciled',
        'aobm',
        'odbm',
        'origin',
        'destination',
        'items',
        'driver_name',
        'vehicle_number',
        'current_location',
        'current_lat',
        'current_lng',
        'status',
        'recipient_name',
        'received_at',
        'proof_image',
        'qr_code'
    ];

    protected $casts = [
        'etd' => 'date',
        'eta' => 'date',
        'receive_in_plb' => 'date',
        'receive_in_warehouse' => 'date',
        'reconciled' => 'boolean',
        'received_at' => 'datetime',
        'items' => 'array'
    ];

    // ... method generateSuratJalanNumber() tetap sama ...

    public static function generateSuratJalanNumber()
    {
        $prefix = 'SJ';
        $date = now()->format('Ymd');
        $lastNumber = static::where('surat_jalan_number', 'like', $prefix . $date . '%')
            ->orderBy('surat_jalan_number', 'desc')
            ->first();

        $sequence = $lastNumber ? (int)substr($lastNumber->surat_jalan_number, -4) + 1 : 1;
        return $prefix . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    // ... method generateQRCode() tetap sama ...

    public function generateQRCode()
    {
        $url = route('shipments.track', $this->surat_jalan_number);
        $qrCode = QrCode::format('png')->size(200)->generate($url);
        
        $fileName = 'qrcode_' . $this->surat_jalan_number . '.png';
        $filePath = 'qrcodes/' . $fileName;
        
        \Storage::disk('public')->put($filePath, $qrCode);
        
        $this->update(['qr_code' => $filePath]);
        
        return $filePath;
    }

    public function trackingHistories()
    {
        return $this->hasMany(TrackingHistory::class);
    }

    public function getQRCodeUrlAttribute()
    {
        return $this->qr_code ? asset('storage/' . $this->qr_code) : null;
    }

    public function getFormattedItemsAttribute()
    {
        return is_array($this->items) ? implode(', ', $this->items) : $this->items;
    }

    // Accessor untuk status reconciled
    public function getReconciledStatusAttribute()
    {
        return $this->reconciled ? 'Yes' : 'No';
    }

    // Scope untuk filter advanced
    public function scopeAdvancedSearch($query, $searchTerm)
    {
        if (!$searchTerm) return $query;

        return $query->where(function($q) use ($searchTerm) {
            $searchableColumns = [
                'surat_jalan_number',
                'supplier', 
                'log',
                'importir',
                'payment',
                'aobm',
                'odbm',
                'driver_name',
                'vehicle_number',
                'current_location',
                'origin',
                'destination'
            ];

            foreach ($searchableColumns as $column) {
                $q->orWhere($column, 'LIKE', "%{$searchTerm}%");
            }
        });
    }
}