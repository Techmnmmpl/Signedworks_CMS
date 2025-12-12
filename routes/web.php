<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\backend\AuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\UsersController;
use App\Http\Controllers\backend\ArtCategoryListController;
use App\Http\Controllers\backend\ArtCategoryController;
use App\Http\Controllers\backend\ArtListController;
use App\Http\Controllers\backend\ArtUploadController;
use App\Http\Controllers\backend\ProfileController;


Route::get('get-all-session', function()
{
    $session = session()->all();
    p($session);
});

Route::get('get-session', function(Request $request)
{
    $request->session()->put('name', 'John Doe');
    return redirect('get-all-session');
});

Route::get('destroy-session', function(Request $request)
{
    $request->session()->forget('name');
    return redirect('get-all-session');
});

Route::get('/register', [AuthController::class, 'index'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginCheck'])->name('loginCheck');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');  
    Route::get('/users', [UsersController::class, 'index'])->name('users');

    Route::get('/artcategorylist', [ArtCategoryListController::class, 'index'])->name('artcategorylist');
    Route::get('/artcategory', [ArtCategoryController::class, 'index'])->name('artcategory');
    Route::post('/artcategory', [ArtCategoryController::class, 'create'])->name('artcategory.create');
    Route::get('/artcategory/delete/{id}', [ArtCategoryController::class, 'delete'])->name('artcategory.delete');
    Route::get('/artcategory/edit/{id}', [ArtCategoryController::class, 'edit'])->name('artcategory.edit');
    Route::post('/artcategory/update/{id}', [ArtCategoryController::class, 'update'])->name('artcategory.update');

    Route::get('/art-list', [ArtListController::class, 'index'])->name('artlist');
    Route::get('/art-upload', [ArtUploadController::class, 'index'])->name('artupload');
    Route::post('/art-upload', [ArtUploadController::class, 'create'])->name('art-upload.create');
    Route::get('/art-upload/delete/{id}', [ArtUploadController::class, 'delete'])->name('art-upload.delete');
    Route::get('/art-upload/edit/{id}', [ArtUploadController::class, 'edit'])->name('art-upload.edit');
    Route::post('/art-upload/update/{id}', [ArtUploadController::class, 'update'])->name('art-upload.update');
    
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/save', [ProfileController::class, 'save'])->name('profile.save');

    
});