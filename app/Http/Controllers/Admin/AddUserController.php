<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AddUserController extends Controller
{
    // Remove the constructor with auth middleware
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    // Show the add user form
    public function create(Request $request)
    {
        $query = \App\Models\User::where('email', '!=', 'admin@admin.com');

        $search = $request->input('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereRaw("CONCAT_WS(' ', first_name, middle_initial, last_name) LIKE ?", ["%$search%"])
                  ->orWhereRaw("CONCAT_WS(' ', first_name, last_name) LIKE ?", ["%$search%"])
                  ->orWhereRaw("CONCAT_WS(' ', last_name, first_name) LIKE ?", ["%$search%"])
                  ->orWhere('first_name', 'like', "%$search%")
                  ->orWhere('middle_initial', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('role', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('assigned_barangay', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%")
                  ;
            });
        }
        $users = $query->orderByDesc('id')->paginate(10)->appends($request->except('page'));
        return view('admin_dashboard.add_user', compact('users', 'search'));
    }

    // Handle form submission with dummy response
    public function store(Request $request)
    {
        try {
            // Debug: Log request data
            Log::info('Add user request received', [
                'has_profile_picture' => $request->hasFile('profile_picture'),
                'all_data' => $request->except(['password', 'profile_picture'])
            ]);
            
            // Validate the request
            $validated = $request->validate([
                'email' => 'required|email|unique:users',
                'password' => 'required|min:6',
                'first_name' => 'required',
                'last_name' => 'required',
                'phone' => 'required',
                'role' => 'required|in:admin,user',
                'address' => 'required',
                'middle_initial' => 'nullable|string|max:1',
                'assigned_barangay' => 'nullable|string',
                'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            // Make assigned_barangay required if role is user
            if ($request->role === 'user' && empty($request->assigned_barangay)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Assigned barangay is required for user role',
                    'errors' => ['assigned_barangay' => ['Assigned barangay is required for user role']]
                ], 422);
            }

            // Handle profile picture upload
            $profilePicturePath = null;
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                Log::info('Profile picture upload attempt', [
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType()
                ]);
                
                $profilePicturePath = $file->store('profile_pictures', 'public');
                Log::info('Profile picture stored successfully', ['path' => $profilePicturePath]);
            }

            // Format fields: only first letter capitalized
            $firstName = ucfirst(strtolower(trim($validated['first_name'])));
            $middleInitial = $request->middle_initial ? ucfirst(strtolower(substr(trim($request->middle_initial), 0, 1))) : null;
            $lastName = ucfirst(strtolower(trim($validated['last_name'])));
            $address = ucfirst(strtolower(trim($validated['address'])));

            // Create the user
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'first_name' => $firstName,
                'middle_initial' => $middleInitial,
                'last_name' => $lastName,
                'phone' => $validated['phone'],
                'role' => $validated['role'],
                'address' => $address,
                'assigned_barangay' => $request->assigned_barangay,
                'profile_picture' => $profilePicturePath,
                'name' => $firstName . ' ' . $lastName // Set the name field
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, User $user)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'email' => 'required|email|unique:users,email,' . $user->id,
                'first_name' => 'required',
                'last_name' => 'required',
                'phone' => 'required',
                'address' => 'required',
                'middle_initial' => 'nullable|string|max:1',
                'assigned_barangay' => 'nullable|string'
            ]);

            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                // Delete old profile picture if exists
                if ($user->profile_picture) {
                    Storage::disk('public')->delete($user->profile_picture);
                }
                $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
                $user->profile_picture = $profilePicturePath;
            }

            // Format fields: only first letter capitalized
            $firstName = ucfirst(strtolower(trim($validated['first_name'])));
            $middleInitial = $request->middle_initial ? ucfirst(strtolower(substr(trim($request->middle_initial), 0, 1))) : null;
            $lastName = ucfirst(strtolower(trim($validated['last_name'])));
            $address = ucfirst(strtolower(trim($validated['address'])));

            // Update user information
            $updateData = [
                'email' => $validated['email'],
                'first_name' => $firstName,
                'middle_initial' => $middleInitial,
                'last_name' => $lastName,
                'phone' => $validated['phone'],
                'address' => $address,
                'name' => $firstName . ' ' . $lastName
            ];
            // Only update assigned_barangay if present in the request
            if ($request->has('assigned_barangay')) {
                $updateData['assigned_barangay'] = $request->assigned_barangay;
            }
            $user->update($updateData);

            // Update password if provided
            if ($request->filled('password')) {
                $user->update([
                    'password' => Hash::make($request->password)
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully!'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update user: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(User $user)
    {
        try {
            Log::info('Attempting to delete user:', ['user_id' => $user->id, 'email' => $user->email]);

            if ($user->email === 'admin@admin.com') {
                Log::warning('Attempted to delete main admin account:', ['user_id' => $user->id]);
                throw new \Exception('Cannot delete the main admin account');
            }

            // Delete profile picture if exists
            if ($user->profile_picture) {
                Log::info('Deleting profile picture:', ['path' => $user->profile_picture]);
                Storage::disk('public')->delete($user->profile_picture);
            }

            Log::info('Deleting user from database:', ['user_id' => $user->id]);
            $user->delete();
            Log::info('User deleted successfully:', ['user_id' => $user->id]);

            return response()->json([
                'status' => 'success',
                'message' => 'User deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting user:', ['user_id' => $user->id ?? 'N/A', 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 422);
        }
    }
} 