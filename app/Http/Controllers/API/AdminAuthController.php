<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Http\Controllers\Controller;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->first();

        if (!$admin || $request->password !== $admin->password) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.'
            ], 401);
        }

        // Store admin session
        session([
            'admin_id' => $admin->id,
            'admin_username' => $admin->username
        ]);

        return response()->json([
            'success' => true
        ]);
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_username']);

        return response()->json([
            'success' => true
        ]);
    }
}
