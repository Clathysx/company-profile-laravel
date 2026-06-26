<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/about', [AboutController::class, 'index']);

Route::get('/service', [ServiceController::class, 'index']);

Route::get('/news', [PostController::class, 'news']);
Route::get('/news/{id}', [PostController::class, 'showNews']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/gallery', [GalleryController::class, 'index']);

Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/news/report/pdf', [AdminNewsController::class, 'reportPdf']);
    Route::resource('news', AdminNewsController::class);

    Route::resource('services', AdminServiceController::class);
    Route::resource('galleries', AdminGalleryController::class);
    Route::resource('profiles', AdminProfileController::class);
    
});