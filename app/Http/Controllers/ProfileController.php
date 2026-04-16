<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\mrdrs_datamodel;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{
    public function show()
    {
        $userId = session('user_id');

        if (!$userId) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $user = mrdrs_datamodel::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'user' => $user
        ]);
    }

    public function update(Request $request)
    {
        $userId = session('user_id');

        if (!$userId) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $user = mrdrs_datamodel::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // Validation
        $validated = $request->validate([
            'firstname'   => 'required|string|max:15',
            'lastname'    => 'required|string|max:15',
            'middlename'  => 'nullable|string|max:15',
            'gender'      => 'nullable|in:Male,Female,Prefer not to say',
            'dateofbirth' => 'nullable|date',
            'contact'     => 'nullable|string|max:15',
            'address'     => 'nullable|string|max:255',
            'alert_email' => 'nullable|boolean',
            'alert_sms'   => 'nullable|boolean',
            'email'       => 'required|email|unique:users,email,' . $userId,
        ]);

        // Update fields
        $user->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }
}
