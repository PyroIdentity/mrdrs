<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class mrdrs_datamodel extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'lastname',
        'firstname',
        'middlename',
        'gender',
        'dateofbirth',
        'email',
        'contact',
        'address',
        'password',
        'alert_email',
        'alert_sms',
    ];

    public function documents()
    {
    return $this->hasMany(ResidentDocument::class, 'user_id');
    }
}
