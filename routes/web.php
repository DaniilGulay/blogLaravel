<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\AdminController;
use App\Http\Requests\AdminRequest;



Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index');
    //используется для несколько добавлений action'ов в контролере
    //Route::post('/orders', 'store');
});
Route::controller(AdminController::class)->group(function () {
    Route::get('/admin', 'index');
    Route::get('/admin/categories', 'categories')->name('admin.categories.index');
    Route::get('/admin/categories/create', 'create')->name('admin.categories.create');
    Route::patch('/admin/categories/create', 'store')->name('admin.categories.store');

});



Auth::routes();


