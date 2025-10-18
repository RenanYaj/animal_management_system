<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\BarangayInfo;
use App\Models\Supply;
use App\Models\AnimalInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with(['supplies']); // Load supplies relationship

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search filter (optional, for service_name)
        if ($request->filled('search')) {
            $query->where('service_name', 'like', '%' . $request->search . '%');
        }

        // Sort by id (newest/oldest)
        $sort = $request->input('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('id', 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $services = $query->paginate(10)->appends($request->query());
        
        // No transformation needed - use the actual animal fields from the service
        // $service->total_animals and $service->animal_type are already in the database
        
        $supplies = Supply::where('quantity', '>', 0)->get();
        // Status counts for dashboard cards
        $upcomingCount = Service::where('status', 'upcoming')->count();
        $ongoingCount = Service::where('status', 'ongoing')->count();
        $completedCount = Service::where('status', 'completed')->count();
        // Static barangay and animal type lists for the view
        $barangayList = [
            'Aplaya', 'Balabag', 'Binaton', 'Cogon', 'Colorado', 'Dawis', 'Dulangan', 'Goma', 'Igpit', 'Kiagot', 'Lungag',
            'Mahayahay', 'Matti', 'Kapatagan (Rizal)', 'Ruparan', 'San Agustin', 'San Jose (Balutakay)', 'San Miguel (Odaca)',
            'San Roque', 'Sinawilan', 'Soong', 'Tiguman', 'Tres de Mayo', 'Zone 1 (Poblacion)', 'Zone 2 (Poblacion)', 'Zone 3 (Poblacion)'
        ];
        $animalTypeList = [
            'Dog', 'Cat', 'Buffalo', 'Cattle', 'Goat', 'Horse', 'Sheep', 'Swine', 'Chicken', 'Duck', 'Goose', 'Turkey', 'Quail', 'Other'
        ];
        return view('admin_dashboard.services', compact('services', 'supplies', 'barangayList', 'animalTypeList', 'upcomingCount', 'ongoingCount', 'completedCount'));
    }

    public function store(Request $request)
    {
        try {
            // First validate basic fields
            $validated = $request->validate([
                'service_name' => 'required|string|max:255',
                'date_provided' => 'required|date',
                'barangay' => 'required|string|max:255',
                'service_provider' => 'required|string|max:255',
                'total_animals' => 'nullable|integer|min:1',
                'animal_type' => 'required|string|max:255',
                'status' => 'required|in:upcoming,ongoing,completed',
                'description' => 'nullable|string',
                'animal_type_other' => 'nullable|string|max:255',
                'supply_quantities' => 'required|array|min:1',
            ]);

            // Custom validation for supply quantities - only validate non-empty values
            $supplyQuantities = $request->supply_quantities;
            $validSupplies = [];
            
            foreach ($supplyQuantities as $supplyId => $quantity) {
                // Only validate if quantity is provided (not empty)
                if (!empty($quantity)) {
                    if (!is_numeric($quantity) || (int)$quantity < 1) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Validation Error',
                            'errors' => ['supply_quantities.' . $supplyId => ['The supply quantity must be a valid number greater than 0.']]
                        ], 422);
                    }
                    $validSupplies[$supplyId] = (int)$quantity;
                }
            }
            
            // Check if at least one supply is selected
            if (empty($validSupplies)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation Error',
                    'errors' => ['supply_quantities' => ['Please select at least one supply and specify quantities.']]
                ], 422);
            }

            $animalType = $request->animal_type === 'Other' && $request->filled('animal_type_other')
                ? $request->animal_type_other
                : $request->animal_type;
            $validated['animal_type'] = $animalType;
            unset($validated['animal_type_other']);

            DB::beginTransaction();

            // Create service first
            $service = Service::create($validated);

            // Process supply quantities - use only the valid supplies
            $supplyQuantities = $validSupplies;
            
            // Validate all supplies exist and have enough quantity
            foreach ($supplyQuantities as $supplyId => $quantity) {
                $supply = Supply::where('id', $supplyId)->lockForUpdate()->first();
                if (!$supply) {
                    throw new \Exception("Supply with ID {$supplyId} not found");
                }
                if ($supply->quantity < $quantity) {
                    throw new \Exception("Not enough quantity available for {$supply->name}. Available: {$supply->quantity}, Requested: {$quantity}");
                }
            }

            // Deduct supplies and attach to service
            foreach ($supplyQuantities as $supplyId => $quantity) {
                $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                $supply->quantity -= $quantity;
                $supply->save();
                
                // Attach supply to service with quantity
                $service->supplies()->attach($supplyId, ['quantity_used' => $quantity]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Service created successfully'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
             DB::rollBack();
             return response()->json([
                 'success' => false,
                 'message' => 'Validation Error',
                 'errors' => $e->errors()
             ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating service: ' . $e->getMessage(), ['request' => $request->all()]);
            return response()->json([
                'success' => false,
                'message' => 'Error creating service: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Service $service)
    {
        try {
            $service->load(['supplies']); // Load supplies relationship
            
            // For editing, we want to show the current available quantity (after deduction)
            // So we don't add back the used quantity - we show the actual current inventory
            $service->supplies->each(function ($supply) {
                // Show current available quantity (after this service's deduction)
                $supply->available_quantity = $supply->quantity;
            });
            
            return response()->json($service);
        } catch (\Exception $e) {
            Log::error('Error fetching service for edit: ' . $e->getMessage(), ['service_id' => $service->id]);
            return response()->json(['message' => 'Error loading service details.'], 500);
        }
    }

    public function update(Request $request, Service $service)
    {
        try {
            // First validate basic fields
            $validated = $request->validate([
                'service_name' => 'required|string|max:255',
                'date_provided' => 'required|date',
                'barangay' => 'required|string|max:255',
                'service_provider' => 'required|string|max:255',
                'total_animals' => 'nullable|integer|min:1',
                'animal_type' => 'required|string|max:255',
                'status' => 'required|in:upcoming,ongoing,completed',
                'description' => 'nullable|string',
                'animal_type_other' => 'nullable|string|max:255',
                'supply_quantities' => 'required|array|min:1',
            ]);

            // Custom validation for supply quantities - only validate non-empty values
            $supplyQuantities = $request->supply_quantities;
            $validSupplies = [];
            
            foreach ($supplyQuantities as $supplyId => $quantity) {
                // Only validate if quantity is provided (not empty)
                if (!empty($quantity)) {
                    if (!is_numeric($quantity) || (int)$quantity < 1) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Validation Error',
                            'errors' => ['supply_quantities.' . $supplyId => ['The supply quantity must be a valid number greater than 0.']]
                        ], 422);
                    }
                    $validSupplies[$supplyId] = (int)$quantity;
                }
            }
            
            // Check if at least one supply is selected
            if (empty($validSupplies)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation Error',
                    'errors' => ['supply_quantities' => ['Please select at least one supply and specify quantities.']]
                ], 422);
            }

            $animalType = $request->animal_type === 'Other' && $request->filled('animal_type_other')
                ? $request->animal_type_other
                : $request->animal_type;
            $validated['animal_type'] = $animalType;
            unset($validated['animal_type_other']);

            DB::beginTransaction();

            $oldStatus = $service->status;
            $newStatus = $validated['status'];
            $newSupplyQuantities = $validSupplies;

            // Load current supplies
            $service->load('supplies');
            $oldSupplies = $service->supplies->keyBy('id');

            // Validate all new supplies exist and have enough quantity
            foreach ($newSupplyQuantities as $supplyId => $quantity) {
                $supply = Supply::where('id', $supplyId)->lockForUpdate()->first();
                if (!$supply) {
                    throw new \Exception("Supply with ID {$supplyId} not found");
                }
                
                // Calculate available quantity (add back old quantity if this supply was used before)
                // This gives us the total available including what this service currently has deducted
                $availableQuantity = $supply->quantity;
                if ($oldSupplies->has($supplyId)) {
                    $availableQuantity += $oldSupplies[$supplyId]->pivot->quantity_used;
                }
                
                if ($availableQuantity < $quantity) {
                    throw new \Exception("Not enough quantity available for {$supply->name}. Available: {$availableQuantity}, Requested: {$quantity}");
                }
            }

            // Handle status transitions and supply adjustments
            if ($oldStatus === 'completed' && $newStatus !== 'completed') {
                // Add back all old supplies
                foreach ($oldSupplies as $supply) {
                    $supply->quantity += $supply->pivot->quantity_used;
                    $supply->save();
                }
            } elseif ($oldStatus === 'completed' && $newStatus === 'completed') {
                // Handle supply changes for completed services
                foreach ($oldSupplies as $oldSupply) {
                    $supplyId = $oldSupply->id;
                    $oldQuantity = $oldSupply->pivot->quantity_used;
                    
                    if (isset($newSupplyQuantities[$supplyId])) {
                        // Same supply, adjust quantity
                        $newQuantity = $newSupplyQuantities[$supplyId];
                        $delta = $newQuantity - $oldQuantity;
                        
                    if ($delta !== 0) {
                            $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                        if ($delta > 0) {
                                if ($supply->quantity < $delta) {
                                throw new \Exception('Not enough supply quantity available');
                                }
                                $supply->quantity -= $delta;
                            } else {
                                $supply->quantity += abs($delta);
                            }
                            $supply->save();
                        }
                        } else {
                        // Supply removed, add back to inventory
                        $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                        $supply->quantity += $oldQuantity;
                        $supply->save();
                    }
                }
                
                // Handle new supplies
                foreach ($newSupplyQuantities as $supplyId => $quantity) {
                    if (!$oldSupplies->has($supplyId)) {
                        $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                        if ($supply->quantity < $quantity) {
                            throw new \Exception('Not enough supply quantity available');
                        }
                        $supply->quantity -= $quantity;
                        $supply->save();
                    }
                }
            } else {
                // For non-completed to non-completed, just handle supply changes
                foreach ($oldSupplies as $oldSupply) {
                    $supplyId = $oldSupply->id;
                    $oldQuantity = $oldSupply->pivot->quantity_used;
                    
                    if (isset($newSupplyQuantities[$supplyId])) {
                        // Same supply, adjust quantity
                        $newQuantity = $newSupplyQuantities[$supplyId];
                        $delta = $newQuantity - $oldQuantity;
                        
                        if ($delta !== 0) {
                            $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                            if ($delta > 0) {
                                if ($supply->quantity < $delta) {
                                    throw new \Exception('Not enough supply quantity available');
                                }
                                $supply->quantity -= $delta;
                            } else {
                                $supply->quantity += abs($delta);
                            }
                            $supply->save();
                    }
                } else {
                        // Supply removed, add back to inventory
                        $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                        $supply->quantity += $oldQuantity;
                        $supply->save();
                    }
                }
                
                // Handle new supplies
                foreach ($newSupplyQuantities as $supplyId => $quantity) {
                    if (!$oldSupplies->has($supplyId)) {
                        $supply = Supply::where('id', $supplyId)->lockForUpdate()->firstOrFail();
                        if ($supply->quantity < $quantity) {
                throw new \Exception('Not enough supply quantity available');
                        }
                        $supply->quantity -= $quantity;
                        $supply->save();
                    }
                }
            }

            // Update service
            $service->update($validated);

            // Sync supplies with quantities
            $supplyData = [];
            foreach ($newSupplyQuantities as $supplyId => $quantity) {
                $supplyData[$supplyId] = ['quantity_used' => $quantity];
            }
            $service->supplies()->sync($supplyData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Service updated successfully'
            ]);

         } catch (\Illuminate\Validation\ValidationException $e) {
              DB::rollBack();
              return response()->json([
                  'success' => false,
                  'message' => 'Validation Error',
                  'errors' => $e->errors()
              ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating service: ' . $e->getMessage(), ['service_id' => $service->id, 'request' => $request->all()]);
            return response()->json([
                'success' => false,
                'message' => 'Error updating service: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Service $service)
    {
        try {
            DB::beginTransaction();

            // Load supplies
            $service->load('supplies');

            // Re-credit supplies only when status is NOT completed
            if ($service->status !== 'completed') {
                foreach ($service->supplies as $supply) {
                    $supplyRow = Supply::where('id', $supply->id)->lockForUpdate()->first();
                    if ($supplyRow) {
                        $supplyRow->quantity += $supply->pivot->quantity_used;
                        $supplyRow->save();
                    }
                }
            }

            $service->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Service deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting service: ' . $e->getMessage()
            ], 500);
        }
    }
} 