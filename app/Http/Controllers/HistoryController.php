<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class HistoryController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        if (!$userId) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $history = DB::table('resident_documents')
    ->where('resident_documents.user_id', $userId)
    ->whereIn('resident_documents.document_status', [
        'completed',
        'rejected',
        'cancelled',
        'expired'
    ])
    ->orderBy('resident_documents.created_at', 'desc')
    ->get()
    ->map(function ($r) {
        return [
            'id' => $r->tracking_code,
            'doc' => ucwords(str_replace('_', ' ', $r->document_type)),
            'status' => $r->document_status,
            'copies' => $r->document_quantity,
            'format' => $r->document_format,
            'filed' => $r->created_at,
            'resolved' => $r->updated_at,
            'purpose' => $r->document_purpose,
            'amount' => (float) $r->document_price,
            'note' => $r->staff_note ?? 'No remarks available.'
        ];
    });

        return response()->json($history);
    }
}
