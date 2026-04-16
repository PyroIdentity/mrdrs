<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\ResidentDocument;
use App\Models\User;

class DocumentController extends Controller
{
    public function store(Request $request)
    {
    $request->validate([
        'document_type' => 'required|string',
        'document_quantity' => 'required|integer|min:1|max:20',
        'document_format' => 'required',
        'preferred_date' => 'required|date|after_or_equal:today',
        'time_slots' => 'required',
        'document_purpose' => 'required|string|min:3'
    ]);

    $userId = session('user_id');

    if (!$userId) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $prices = [
    'barangay_clearance' => 50,
    'certificate_residency' => 50,
    'certificate_indigency' => 0,
    'barangay_id' => 100,
    'business_clearance' => 200,
    'birth_certificate' => 155,
    'marriage_certificate' => 155,
    'death_certificate' => 155,
    'cenomar' => 75,
    'solo_parent' => 0,
    'senior_id' => 0
    ];

    $PROCESSING_FEE = 30;
    $unitPrice = $prices[$request->document_type] ?? 0;
    $subtotal = $unitPrice * $request->document_quantity;
    $totalPrice = $subtotal + $PROCESSING_FEE;

    do {
    $tracking = 'TYT-' . rand(100000, 999999);
    } while (ResidentDocument::where('tracking_code', $tracking)->exists());

    ResidentDocument::create([
        'user_id' => $userId,
        'document_type' => $request->document_type,
        'document_quantity' => $request->document_quantity,
        'document_format' => $request->document_format,
        'preferred_date' => $request->preferred_date,
        'time_slots' => $request->time_slots,
        'document_purpose' => $request->document_purpose,
        'document_status' => 'pending',
        'document_price' => $totalPrice,
        'document_currentstep' => 1,
        'tracking_code' => $tracking,
        'staff_note' => 'Awaiting document intake. Staff will review within 1–2 business days.'
    ]);

    return response()->json(['message' => 'Request submitted']);
    }

public function myRequests()
{
    $userId = session('user_id');

    if (!$userId) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $requests = ResidentDocument::where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($requests);
}

public function history()
{
    $userId = session('user_id');

    if (!$userId) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $requests = ResidentDocument::where('user_id', $userId)
        ->whereIn('document_status', [
            'completed',
            'rejected',
            'cancelled',
            'expired'
        ])
        ->orderBy('updated_at', 'desc')
        ->get();

    return response()->json($requests);
}

public function cancelRequest(Request $request)
{
    $request->validate([
        'tracking_code' => 'required|string'
    ]);

    $record = ResidentDocument::where('tracking_code', $request->tracking_code)
        ->where('user_id', session('user_id')) // VERY IMPORTANT (security)
        ->whereIn('document_status', ['pending', 'processing'])
        ->first();

    if (!$record) {
        return response()->json([
            'success' => false,
            'message' => 'Unable to cancel this request.'
        ], 400);
    }

    $record->update([
        'document_status' => 'cancelled',
        'staff_note' => 'You cancelled this request.'
    ]);

    return response()->json([
        'success' => true
    ]);
}
}
