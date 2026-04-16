<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\UserChangeController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ManagerDocumentController;
use App\Http\Controllers\API\ManagerAuthController;
use App\Http\Controllers\API\AdminAuthController;

Route::get('/', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if ($user) {
        return redirect('/Home');
    }

    return view('landingpage');
});

Route::get('/Registration', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if ($user) {
        return redirect('/Home');
    }

    return view('register');
});

Route::get('/Login', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if ($user) {
        return redirect('/Home');
    }

    return view('login');
});

Route::post('/login', [AuthController::class, 'Login']);
Route::post('/logout', [AuthController::class, 'Logout']);

Route::get('/Request-Document', function () {
   $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/');
    }

    return view('requestdoc', compact('user'));
});

Route::post('/request-document', [DocumentController::class, 'store']);

Route::get('/FAQs', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if ($user) {
        return redirect('/User-FAQs');
    }

    return view('faq');
});

Route::get('/User-FAQs', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/FAQs');
    }

    return view('userfaq', compact('user'));
});

Route::get('/Home', function () {

    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/Login');
    }

    return view('home', compact('user'));
});

Route::get('/Contact-Support', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if ($user) {
        return redirect('/User-Contact-Support');
    }

    return view('support');
});

Route::get('/User-Contact-Support', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/Contact-Support');
    }

    return view('usersupport', compact('user'));
});

Route::get('/My-Requests', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/Login');
    }

    return view('requests', compact('user'));
});

Route::get('/my-requests', [DocumentController::class, 'myRequests']);
Route::post('/my-requests/cancel', [DocumentController::class, 'cancelRequest']);

Route::get('/History-Requests', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/Login');
    }

    return view('history', compact('user'));
});

Route::get('/history-requests', [DocumentController::class, 'history']);
Route::get('/history', [HistoryController::class, 'index']);

Route::get('/Profile', function () {
    $user = App\Models\mrdrs_datamodel::find(session('user_id'));

    if (!$user) {
        return redirect('/Login');
    }

    return view('userprofile', compact('user'));
});

Route::post('/profile/update', [UserChangeController::class, 'updateProfile']);
Route::post('/profile/password', [UserChangeController::class, 'updatePassword']);
Route::delete('/profile/delete', [UserChangeController::class, 'deleteAccount']);

Route::get('/Admin', function () {
    $admin = App\Models\Admin::find(session('admin_id'));

    if ($admin) {
        return redirect('/Admin/Home');
    }

    return view('admin/admin-login');
});

Route::get('/Admin/Login', function () {
    $admin = App\Models\Admin::find(session('admin_id'));

    if ($admin) {
        return redirect('/Admin/Home');
    }

    return view('admin/admin-login');
});

Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

Route::get('/Admin/Home', function () {
    $admin = App\Models\Admin::find(session('admin_id'));

    if (!$admin) {
        return redirect('/Admin');
    }

    return view('admin/admin-home', compact('admin'));
});

Route::get('/Admin/User-Management', function () {
    $admin = App\Models\Admin::find(session('admin_id'));

    if (!$admin) {
        return redirect('/Admin');
    }

    return view('admin/admin-users', compact('admin'));
});

Route::get('/admin/users', [AdminUserController::class, 'index']);

Route::get('/Admin/Manager-Management', function () {
     $admin = App\Models\Admin::find(session('admin_id'));

    if (!$admin) {
        return redirect('/Admin');
    }

    return view('admin/admin-managers', compact('admin'));
});

Route::get('/Admin/Document-Requests-Overview', function () {
     $admin = App\Models\Admin::find(session('admin_id'));

    if (!$admin) {
        return redirect('/Admin');
    }

    return view('admin/admin-requests', compact('admin'));
});

Route::get('/Admin/Activity-Log', function () {
     $admin = App\Models\Admin::find(session('admin_id'));

    if (!$admin) {
        return redirect('/Admin');
    }

    return view('admin/admin-activity', compact('admin'));
});

Route::get('/Admin/Document-Types-Requirements', function () {
     $admin = App\Models\Admin::find(session('admin_id'));

    if (!$admin) {
        return redirect('/Admin', compact('admin'));
    }

    return view('admin/admin-document', compact('admin'));
});

Route::get('/Manager', function () {
    $manager = App\Models\Manager::find(session('manager_id'));

    if ($manager) {
        return redirect('/Manager/Home');
    }

    return view('manager/manager-login');
});

Route::get('/Manager/Login', function () {
    $manager = App\Models\Manager::find(session('manager_id'));

    if ($manager) {
        return redirect('/Manager/Home');
    }

    return view('manager/manager-login');
});

Route::post('/manager/login', [ManagerAuthController::class, 'login']);
Route::get('/manager/logout', [ManagerAuthController::class, 'logout']);

Route::get('/Manager/Home', function () {

    $manager = App\Models\Manager::find(session('manager_id'));

    if (!$manager) {
        return redirect('/Manager');
    }

    return view('manager/manager-home', compact('manager'));
});

Route::prefix('manager')->group(function () {

    Route::get('/requests', [ManagerDocumentController::class, 'index']);
    Route::post('/requests/update-status', [ManagerDocumentController::class, 'updateStatus']);

});