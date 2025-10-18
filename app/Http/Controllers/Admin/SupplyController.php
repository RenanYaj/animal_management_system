<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supply;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SupplyController extends Controller
{
    public function index()
    {
        $supplies = Supply::with(['category', 'supplier'])->orderBy('created_at', 'desc')->get();
        $categories = Category::orderBy('category_name')->get();
        $suppliers = Supplier::orderBy('company_name')->get();
        return view('admin_dashboard.supply', compact('supplies', 'categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'supplier_id' => 'required|exists:suppliers,id',
                'quantity' => 'required|integer|min:0',
                'unit' => 'required|string|max:50',
                'expiration_date' => 'required|date|after:today'
            ]);

            // Check if supply with same name and expiration date already exists
            $existingSupply = Supply::where('name', $validated['name'])
                                  ->where('expiration_date', $validated['expiration_date'])
                                  ->first();

            if ($existingSupply) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'This supply is already on the list.'
                ], 422);
            }

            Supply::create($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Supply added successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Supply creation error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create supply: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'supplier_id' => 'required|exists:suppliers,id',
                'quantity' => 'required|integer|min:0',
                'unit' => 'required|string|max:50',
                'expiration_date' => 'required|date|after:today'
            ]);

            // Check if supply with same name and expiration date already exists (excluding current supply)
            $existingSupply = Supply::where('name', $validated['name'])
                                  ->where('expiration_date', $validated['expiration_date'])
                                  ->where('id', '!=', $id)
                                  ->first();

            if ($existingSupply) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'This supply is already on the list.'
                ], 422);
            }

            $supply = Supply::findOrFail($id);
            
            // Update each field individually to ensure all data is properly set
            $supply->name = $validated['name'];
            $supply->description = $validated['description'];
            $supply->category_id = $validated['category_id'];
            $supply->supplier_id = $validated['supplier_id'];
            $supply->quantity = $validated['quantity'];
            $supply->unit = $validated['unit'];
            $supply->expiration_date = $validated['expiration_date'];
            
            $supply->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Supply updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Supply update error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update supply: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $supply = Supply::findOrFail($id);
            $supply->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Supply deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Supply deletion error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete supply: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Return expiring supply alerts (0, 1-7, 8-30 days before expiration).
     */
    public function expiringAlerts()
    {
        $today = Carbon::today();
        $in30Days = Carbon::today()->addDays(30);

        $supplies = Supply::query()
            ->whereDate('expiration_date', '>=', $today)
            ->whereDate('expiration_date', '<=', $in30Days)
            ->orderBy('expiration_date')
            ->get(['id', 'name', 'expiration_date']);

        $alerts = $supplies->map(function (Supply $supply) use ($today) {
            $daysLeft = Carbon::parse($supply->expiration_date)->diffInDays($today);
            $severity = 'medium'; // 8-30 days
            if ($daysLeft === 0) {
                $severity = 'critical'; // today
            } elseif ($daysLeft <= 7) {
                $severity = 'high'; // 1-7 days
            }

            return [
                'id' => $supply->id,
                'name' => $supply->name,
                // Format as month-day-year (MM-DD-YYYY)
                'expiration_date' => Carbon::parse($supply->expiration_date)->format('m-d-Y'),
                'days_left' => $daysLeft,
                'severity' => $severity,
            ];
        })->values();

        return response()->json($alerts);
    }
} 