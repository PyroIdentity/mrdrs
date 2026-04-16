<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\mrdrs_datamodel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\DocumentReceiptMail;

class AuthController extends Controller
{
    function Register(){
    $RegisterUserAcc = [
        'lastname' => request()->lastname,
        'firstname' => request()->firstname,
        'middlename' => request()->middlename,
        'gender' => request()->gender,
        'dateofbirth' => request()->dateofbirth,
        'email' => request()->email,
        'contact' => request()->contact,
        'address' => request()->address,
        'password' => request()->password,
        'alert_email' => request()->alert_email,
        'alert_sms' => request()->alert_sms,
    ];

    Mail::to(request()-> email)->send(new DocumentReceiptMail());
    mrdrs_datamodel::create($RegisterUserAcc);

    return response()->json(['status' => 'success']);
}

function Login(Request $request)
{
    $user = mrdrs_datamodel::where('email', $request->identifier)
        ->orWhere('contact', $request->identifier)
        ->first();

    if (!$user) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    if ($request->password !== $user->password) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    session([
        'user_id' => $user->id
    ]);

    return response()->json([
        'message' => 'Login successful',
        'user_id' => $user->id
    ]);
}

function Logout()
{
    session()->forget('user_id');
    return redirect('/Login');
}
}
