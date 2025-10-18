<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PasswordResetRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|exists:users,email',
            'reason' => 'nullable|string|max:500'
        ]);

        // For now, we'll just log the request since we don't have a dedicated table
        // In a real implementation, you'd store this in a password_reset_requests table
        Log::info('Password reset request received', [
            'name' => $request->name,
            'email' => $request->email,
            'reason' => $request->reason
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Password reset request submitted successfully. An admin will review your request.'
        ]);
    }

    public function getPendingRequests()
    {
        // For now, return empty array since we don't have a dedicated table
        // In a real implementation, you'd query the password_reset_requests table
        return response()->json([]);
    }

    public function processRequest(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'new_password' => 'required_if:action,approve|min:8'
        ]);

        // For now, we'll just return a success response
        // In a real implementation, you'd update the user's password and mark the request as processed
        return response()->json([
            'success' => true,
            'message' => 'Request processed successfully'
        ]);
    }
} 