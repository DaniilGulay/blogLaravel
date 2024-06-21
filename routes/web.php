<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index');
    //используется для несколько добавлений action'ов в контролере
    //Route::post('/orders', 'store');
});
Route::controller(AdminController::class)->group(function () {
    Route::get('/admin', 'index');
    Route::get('/admin/categories', 'categories');
});



Auth::routes();


