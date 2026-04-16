<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Manager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManagerAuthController extends Controller
{
    public function login(Request $request)
    {
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    $manager = DB::table('managers') //error here
        ->where('username', $request->username)
        ->where('password', $request->password)
        ->first();

    if ($manager) {

        session([
            'manager_id' => $manager->id,
            'manager_username' => $manager->username
        ]);

        return response()->json([
            'success' => true,
            'redirect' => '/Manager/Home'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'Invalid username or password.'
    ]);
    }

    public function logout()
    {
        session()->forget(['manager_id', 'manager_username']);
        return redirect('/Manager/Login');
    }
}
