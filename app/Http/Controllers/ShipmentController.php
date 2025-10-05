<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\TrackingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::query();
        
        // Advanced Search functionality dengan NOT dan koma
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query = $this->applyAdvancedSearch($query, $searchTerm);
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Filter by reconciled
        if ($request->has('reconciled') && $request->reconciled != '') {
            $query->where('reconciled', $request->reconciled);
        }
        
        // Filter by supplier
        if ($request->has('supplier') && $request->supplier != '') {
            $query->where('supplier', 'like', "%{$request->supplier}%");
        }
        
        // Filter by importir
        if ($request->has('importir') && $request->importir != '') {
            $query->where('importir', 'like', "%{$request->importir}%");
        }
        
        // Filter by payment
        if ($request->has('payment') && $request->payment != '') {
            $query->where('payment', 'like', "%{$request->payment}%");
        }

        // Filter by date ranges
        if ($request->has('etd_from') && $request->etd_from != '') {
            $query->whereDate('etd', '>=', $request->etd_from);
        }
        
        if ($request->has('etd_to') && $request->etd_to != '') {
            $query->whereDate('etd', '<=', $request->etd_to);
        }
        
        if ($request->has('eta_from') && $request->eta_from != '') {
            $query->whereDate('eta', '>=', $request->eta_from);
        }
        
        if ($request->has('eta_to') && $request->eta_to != '') {
            $query->whereDate('eta', '<=', $request->eta_to);
        }
        
        if ($request->has('receive_plb_from') && $request->receive_plb_from != '') {
            $query->whereDate('receive_in_plb', '>=', $request->receive_plb_from);
        }
        
        if ($request->has('receive_plb_to') && $request->receive_plb_to != '') {
            $query->whereDate('receive_in_plb', '<=', $request->receive_plb_to);
        }
        
        if ($request->has('receive_wh_from') && $request->receive_wh_from != '') {
            $query->whereDate('receive_in_warehouse', '>=', $request->receive_wh_from);
        }
        
        if ($request->has('receive_wh_to') && $request->receive_wh_to != '') {
            $query->whereDate('receive_in_warehouse', '<=', $request->receive_wh_to);
        }

        // Sort functionality
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);
        
        $shipments = $query->paginate(10)->withQueryString();
        
        return view('shipments.index', compact('shipments'));
    }

    /**
     * Apply advanced search dengan fitur NOT dan koma
     */
    private function applyAdvancedSearch($query, $searchTerm)
    {
        // Cek jika menggunakan NOT
        if (str_starts_with(strtoupper(trim($searchTerm)), 'NOT')) {
            $searchTerm = trim(substr($searchTerm, 3)); // Hapus "NOT"
            
            // Jika ada koma, split menjadi multiple exclude terms
            if (str_contains($searchTerm, ',')) {
                $excludeTerms = array_map('trim', explode(',', $searchTerm));
                foreach ($excludeTerms as $term) {
                    if (!empty($term)) {
                        $query->where(function($q) use ($term) {
                            $searchableColumns = [
                                'surat_jalan_number', 'supplier', 'log', 'importir', 
                                'payment', 'aobm', 'odbm', 'driver_name', 'vehicle_number',
                                'current_location', 'origin', 'destination'
                            ];
                            
                            foreach ($searchableColumns as $column) {
                                $q->where($column, 'NOT LIKE', "%{$term}%");
                            }
                        });
                    }
                }
            } else {
                // Single exclude term
                $searchableColumns = [
                    'surat_jalan_number', 'supplier', 'log', 'importir', 
                    'payment', 'aobm', 'odbm', 'driver_name', 'vehicle_number',
                    'current_location', 'origin', 'destination'
                ];
                
                $query->where(function($q) use ($searchTerm, $searchableColumns) {
                    foreach ($searchableColumns as $column) {
                        $q->where($column, 'NOT LIKE', "%{$searchTerm}%");
                    }
                });
            }
        } 
        // Jika menggunakan koma tanpa NOT (OR search)
        elseif (str_contains($searchTerm, ',')) {
            $searchTerms = array_map('trim', explode(',', $searchTerm));
            $query->where(function($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    if (!empty($term)) {
                        $q->orWhere(function($subQ) use ($term) {
                            $searchableColumns = [
                                'surat_jalan_number', 'supplier', 'log', 'importir', 
                                'payment', 'aobm', 'odbm', 'driver_name', 'vehicle_number',
                                'current_location', 'origin', 'destination'
                            ];
                            
                            foreach ($searchableColumns as $column) {
                                $subQ->orWhere($column, 'LIKE', "%{$term}%");
                            }
                        });
                    }
                }
            });
        } 
        // Normal search
        else {
            $query->where(function($q) use ($searchTerm) {
                $searchableColumns = [
                    'surat_jalan_number', 'supplier', 'log', 'importir', 
                    'payment', 'aobm', 'odbm', 'driver_name', 'vehicle_number',
                    'current_location', 'origin', 'destination'
                ];
                
                foreach ($searchableColumns as $column) {
                    $q->orWhere($column, 'LIKE', "%{$searchTerm}%");
                }
            });
        }
        
        return $query;
    }

    public function create()
    {
        return view('shipments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'items' => 'required|string',
            'driver_name' => 'required|string|max:255',
            'vehicle_number' => 'required|string|max:20',
            // Kolom baru
            'supplier' => 'nullable|string|max:255',
            'log' => 'nullable|string',
            'importir' => 'nullable|string|max:255',
            'etd' => 'nullable|date',
            'eta' => 'nullable|date',
            'payment' => 'nullable|string|max:255',
            'receive_in_plb' => 'nullable|date',
            'receive_in_warehouse' => 'nullable|date',
            'aobm' => 'nullable|string|max:255',
            'odbm' => 'nullable|string|max:255',
        ]);

        $shipment = Shipment::create([
            'surat_jalan_number' => Shipment::generateSuratJalanNumber(),
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'items' => json_encode(array_map('trim', explode(',', $validated['items']))),
            'driver_name' => $validated['driver_name'],
            'vehicle_number' => $validated['vehicle_number'],
            'status' => 'pending',
            // Kolom baru
            'supplier' => $validated['supplier'],
            'log' => $validated['log'],
            'importir' => $validated['importir'],
            'etd' => $validated['etd'],
            'eta' => $validated['eta'],
            'payment' => $validated['payment'],
            'receive_in_plb' => $validated['receive_in_plb'],
            'receive_in_warehouse' => $validated['receive_in_warehouse'],
            'aobm' => $validated['aobm'],
            'odbm' => $validated['odbm'],
        ]);

        // Generate QR Code
        $shipment->generateQRCode();

        // Create initial tracking history
        TrackingHistory::create([
            'shipment_id' => $shipment->id,
            'location' => $validated['origin'],
            'status' => 'pending',
            'notes' => 'Surat jalan dibuat',
            'recorded_at' => now()
        ]);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Surat jalan berhasil dibuat dengan nomor: ' . $shipment->surat_jalan_number);
    }

    public function show(Shipment $shipment)
    {
        $trackingHistory = $shipment->trackingHistories()->latest()->get();
        return view('shipments.show', compact('shipment', 'trackingHistory'));
    }

    public function edit(Shipment $shipment)
    {
        return view('shipments.edit', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'items' => 'required|string',
            'driver_name' => 'required|string|max:255',
            'vehicle_number' => 'required|string|max:20',
            'status' => 'required|in:pending,on-delivery,delivered',
            // Kolom baru
            'supplier' => 'nullable|string|max:255',
            'log' => 'nullable|string',
            'importir' => 'nullable|string|max:255',
            'etd' => 'nullable|date',
            'eta' => 'nullable|date',
            'payment' => 'nullable|string|max:255',
            'receive_in_plb' => 'nullable|date',
            'receive_in_warehouse' => 'nullable|date',
            'reconciled' => 'nullable|boolean',
            'aobm' => 'nullable|string|max:255',
            'odbm' => 'nullable|string|max:255',
        ]);

        $shipment->update([
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'items' => json_encode(array_map('trim', explode(',', $validated['items']))),
            'driver_name' => $validated['driver_name'],
            'vehicle_number' => $validated['vehicle_number'],
            'status' => $validated['status'],
            // Kolom baru
            'supplier' => $validated['supplier'],
            'log' => $validated['log'],
            'importir' => $validated['importir'],
            'etd' => $validated['etd'],
            'eta' => $validated['eta'],
            'payment' => $validated['payment'],
            'receive_in_plb' => $validated['receive_in_plb'],
            'receive_in_warehouse' => $validated['receive_in_warehouse'],
            'reconciled' => $validated['reconciled'] ?? false,
            'aobm' => $validated['aobm'],
            'odbm' => $validated['odbm'],
        ]);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Surat jalan berhasil diperbarui!');
    }

    // ... method destroy(), track(), updateLocation(), deliverForm(), deliver(), scan(), processScan(), apiShipments() tetap sama ...
    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('shipments.index')
            ->with('success', 'Surat jalan berhasil dihapus!');
    }

    public function track($suratJalanNumber)
    {
        $shipment = Shipment::where('surat_jalan_number', $suratJalanNumber)->firstOrFail();
        $trackingHistory = $shipment->trackingHistories()->latest()->get();
        
        return view('shipments.track', compact('shipment', 'trackingHistory'));
    }

    public function updateLocation(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string'
        ]);

        // Update current location
        $shipment->update([
            'current_location' => $validated['location'],
            'current_lat' => $validated['latitude'],
            'current_lng' => $validated['longitude'],
            'status' => 'on-delivery'
        ]);

        // Add to tracking history
        TrackingHistory::create([
            'shipment_id' => $shipment->id,
            'location' => $validated['location'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => 'on-delivery',
            'notes' => $validated['notes'] ?? 'Lokasi diperbarui via scan',
            'recorded_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lokasi berhasil diperbarui'
        ]);
    }

    public function deliverForm(Shipment $shipment)
    {
        if ($shipment->status == 'delivered') {
            return redirect()->route('shipments.show', $shipment)
                ->with('error', 'Pengiriman sudah dikonfirmasi sebelumnya.');
        }
        
        return view('shipments.deliver', compact('shipment'));
    }

    public function deliver(Request $request, Shipment $shipment)
    {
        if ($shipment->status == 'delivered') {
            return redirect()->route('shipments.show', $shipment)
                ->with('error', 'Pengiriman sudah dikonfirmasi sebelumnya.');
        }
        
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('proof_image')) {
            $image = $request->file('proof_image');
            $fileName = 'proof_' . $shipment->surat_jalan_number . '_' . time() . '.' . $image->getClientOriginalExtension();
            
            $imagePath = 'proofs/' . $fileName;
            $img = Image::make($image->getRealPath());
            $img->resize(800, 600, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            Storage::disk('public')->put($imagePath, $img->stream());
        }

        $shipment->update([
            'status' => 'delivered',
            'recipient_name' => $validated['recipient_name'],
            'proof_image' => $imagePath,
            'received_at' => now()
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment->id,
            'location' => $shipment->destination,
            'status' => 'delivered',
            'notes' => 'Barang diterima oleh ' . $validated['recipient_name'],
            'recorded_at' => now()
        ]);

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Pengiriman berhasil dikonfirmasi! Bukti serah terima telah disimpan.');
    }

    public function scan()
    {
        return view('shipments.scan');
    }

    public function processScan(Request $request)
    {
        $validated = $request->validate([
            'surat_jalan_number' => 'required|string|exists:shipments,surat_jalan_number',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string'
        ]);

        $shipment = Shipment::where('surat_jalan_number', $validated['surat_jalan_number'])->first();

        $shipment->update([
            'current_location' => $validated['location'],
            'current_lat' => $validated['latitude'],
            'current_lng' => $validated['longitude'],
            'status' => 'on-delivery'
        ]);

        TrackingHistory::create([
            'shipment_id' => $shipment->id,
            'location' => $validated['location'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'status' => 'on-delivery',
            'notes' => $validated['notes'] ?? 'Lokasi diperbarui via scan',
            'recorded_at' => now()
        ]);

        return redirect()->route('shipments.track', $shipment->surat_jalan_number)
            ->with('success', 'Lokasi berhasil diperbarui!');
    }

    public function apiShipments(Request $request)
    {
        $query = Shipment::query();
        
        if ($request->has('q') && $request->q != '') {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('surat_jalan_number', 'like', "%{$search}%")
                  ->orWhere('driver_name', 'like', "%{$search}%")
                  ->orWhere('vehicle_number', 'like', "%{$search}%");
            });
        }
        
        $shipments = $query->limit(10)->get();
        
        return response()->json($shipments);
    }
}