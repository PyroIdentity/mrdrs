<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\mrdrs_datamodel;

class AdminUserController extends Controller
{
    public function index()
{
    $users = mrdrs_datamodel::select(
        'id',
        'lastname',
        'firstname',
        'middlename',
        'dateofbirth',
        'gender',
        'contact',
        'email',
        'created_at'
    )->get();

    return response()->json($users);
}

}
