<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('created_at', 'desc')->get();
        return view('admin_dashboard.supplier', compact('suppliers'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'company_name' => 'required|string|max:255|unique:suppliers',
                'contact_person' => 'required|string|max:255',
                'phone' => 'required|string|size:11|regex:/^[0-9]+$/',
                'email' => 'required|email|max:255',
                'address' => 'required|string'
            ], [
                'phone.size' => 'Phone number must be exactly 11 digits.',
                'phone.regex' => 'Phone number must contain only digits.',
                'company_name.unique' => 'This supplier is already on the list.'
            ]);

            Supplier::create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Supplier added successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Supplier creation error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create supplier: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'company_name' => 'required|string|max:255|unique:suppliers,company_name,' . $id,
                'contact_person' => 'required|string|max:255',
                'phone' => 'required|string|size:11|regex:/^[0-9]+$/',
                'email' => 'required|email|max:255',
                'address' => 'required|string'
            ], [
                'phone.size' => 'Phone number must be exactly 11 digits.',
                'phone.regex' => 'Phone number must contain only digits.',
                'company_name.unique' => 'This supplier is already on the list.'
            ]);

            $supplier = Supplier::findOrFail($id);
            $supplier->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Supplier updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Supplier update error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update supplier: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Supplier deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Supplier deletion error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete supplier: ' . $e->getMessage()
            ], 500);
        }
    }
}
