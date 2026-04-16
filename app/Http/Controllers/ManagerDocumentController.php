<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ResidentDocument;
use App\Models\mrdrs_datamodel;

class ManagerDocumentController extends Controller
{
    public function index()
    {
    $documents = ResidentDocument::with('user')
        ->whereIn('document_status', [
            'pending',
            'approved',
            'ready',
            'rejected'
        ])
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($doc) {

            return [
                'id' => $doc->tracking_code,
                'name' => $doc->user->lastname . ', ' . $doc->user->firstname,
                'qty' => $doc->document_quantity,
                'doc' => ucwords(str_replace('_', ' ', $doc->document_type)),
                'fmt' => $doc->document_format === 'Printed'
                            ? 'Print'
                            : 'Online / Soft Copy',
                'dateReq' => $doc->created_at->format('Y-m-d'),
                'releaseDate' => $doc->preferred_date,
                'contact' => $doc->user->contact,
                'email' => $doc->user->email,
                'amt' => (float) $doc->document_price,
                'status' => ucfirst($doc->document_status),
                'purpose' => $doc->document_purpose,
                'step' => $this->mapStep($doc->document_status),
            ];
        });

    return response()->json($documents);
    }

    private function generateAutoNote($status, $doc)
{
    return match ($status) {

        'approved' => 
"Your document request has been APPROVED.\n\n" .
"Please proceed with payment to continue processing.\n\n" .
"Payment Options:\n" .
"• Pay at the Municipal Office\n" .
"• Send payment via GCash on this number: +63 915 458 2617.\n\n" .
"Note: The GCash Contact Number must be the same as your registered account number.",
"Once payment is confirmed, your document will be prepared.",

        'ready' => 
"Your requested document is now READY FOR CLAIM.\n\n" .
"Please visit the Municipal Office on your selected preferred date or check your email if you requested for a Print.\n\n" .
"If you are visiting in office to claim your document, Bring:\n" .
"• Valid ID\n" .
"• Proof of Payment\n\n" .
"Thank you for using MRDRS.",

        'rejected' => 
"We regret to inform you that your document request has been REJECTED.\n\n" .
"Possible reasons may include incomplete information or invalid details.\n\n" .
"You may submit a new request with the correct information.\n\n" .
"For clarification, please use contact support for assitance.",

        'completed' => 
"This document request has been COMPLETED and successfully claimed.\n\n" .
"Thank you for using MRDRS.\n\n" .
"We look forward to serving you again.",

        default => null,
    };
}

    public function updateStatus(Request $request)
{
    $request->validate([
        'tracking_code' => 'required',
        'status' => 'required'
    ]);

    $doc = ResidentDocument::where('tracking_code', $request->tracking_code)->firstOrFail();

    $newStatus = strtolower($request->status);

    $doc->document_status = $newStatus;
    $doc->document_currentstep = $this->mapStep($newStatus);

    $defaultPendingMessage = 'Awaiting document intake. Staff will review within 1–2 business days.';

    $incomingNote = trim($request->note ?? '');

    // If note is empty OR still default pending message
    if (
        empty($incomingNote) ||
        $doc->staff_note === null ||
        $doc->staff_note === $defaultPendingMessage
    ) {
        $doc->staff_note = $this->generateAutoNote($newStatus, $doc);
    } else {
        $doc->staff_note = $incomingNote;
    }

    $doc->save();

    return response()->json([
        'success' => true
    ]);
}

    private function mapStep($status)
    {
        return match (strtolower($status)) {
            'pending' => 0,
            'processing' => 1,
            'approved' => 2,
            'ready' => 3,
            'completed' => 4,
            default => 0,
        };
    }

    public function getRequests()
    {
    $today = Carbon::today();

    mrdrs_datamodel::where('document_status', 'ready')
    ->whereDate('preferred_date', '<', $today->copy()->subDays(7))
    ->update(['document_status' => 'expired']);
    
    mrdrs_datamodel::where('document_status', 'ready')
    ->whereDate('preferred_date', '<', $today)
    ->update(['document_status' => 'completed']);

    // Fetch updated data
    $requests = mrdrs_datamodel::all();

    return response()->json($requests);
    }
}