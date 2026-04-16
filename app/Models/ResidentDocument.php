<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\mrdrs_datamodel;

class ResidentDocument extends Model
{
    protected $table = 'resident_documents';
    protected $fillable = [
        'user_id',
        'document_type',
        'document_quantity',
        'document_format',
        'preferred_date',
        'time_slots',
        'document_purpose',
        'document_status',
        'document_price',
        'document_currentstep',
        'tracking_code',
        'staff_note',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(mrdrs_datamodel::class, 'user_id');
    }
    

    public function type()
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }
}
