<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\mrdrs_datamodel;

class UserChangeController extends Controller
{
    public function updateProfile(Request $request)
{
    $userId = session('user_id');

    if (!$userId) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 401);
    }

    $user = mrdrs_datamodel::findOrFail($userId);

    $request->validate([
        'firstname' => 'required|string|max:100',
        'lastname' => 'required|string|max:100',
        'middlename' => 'nullable|string|max:100',
        'gender' => 'required|in:Male,Female,Prefer not to say',
        'dateofbirth' => 'required|date',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'contact' => 'nullable|string|max:20',
        'address' => 'required|string|max:255',
        'alert_email' => 'nullable|boolean',
        'alert_sms' => 'nullable|boolean',
    ]);

    $user->update([
        'firstname' => $request->firstname,
        'lastname' => $request->lastname,
        'middlename' => $request->middlename,
        'gender' => $request->gender,
        'dateofbirth' => $request->dateofbirth,
        'email' => $request->email,
        'contact' => $request->contact,
        'address' => $request->address,
        'alert_email' => $request->has('alert_email') ? 1 : 0,
        'alert_sms' => $request->has('alert_sms') ? 1 : 0,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Profile updated successfully.'
    ]);
}

public function updatePassword(Request $request)
{
    $userId = session('user_id');

    if (!$userId) {
        return response()->json([
            'success' => false
        ], 401);
    }

    $user = mrdrs_datamodel::findOrFail($userId);

    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed'
    ]);

    if ($request->current_password !== $user->password) {
        return response()->json([
            'success' => false,
            'message' => 'Current password incorrect.'
        ], 400);
    }

    $user->update([
        'password' => $request->new_password
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Password updated.'
    ]);
}
public function deleteAccount()
{
    $userId = session('user_id');

    if (!$userId) {
        return response()->json(['success' => false], 401);
    }

    $user = mrdrs_datamodel::findOrFail($userId);

    $user->delete();

    session()->flush();

    return response()->json([
        'success' => true
    ]);
}
}
