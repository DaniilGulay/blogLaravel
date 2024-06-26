<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\PostController;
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
    Route::get('/admin/categories/create', 'createCategories')->name('admin.categories.create');
    Route::post('/admin/categories/create', 'store')->name('admin.categories.store');

    Route::get('/admin/tag', 'tags')->name('admin.tag.index');
    Route::get('/admin/tag/create', 'createTag')->name('admin.tag.create');
    Route::post('/admin/tag/create', 'storeTag')->name('admin.tag.store');
});
Route::group([['namespace' => 'Category', 'prefix' => 'categories']], function () {
    Route::get('/admin/categories/{category}', [PostController::class, 'show'])->name('admin.category.show');
    Route::get('/admin/categories/{category}/edit', [PostController::class, 'edit'])->name('admin.category.edit');
    Route::patch('/admin/categories/{category}', [PostController::class, 'update'])->name('admin.category.update');
    Route::delete('/admin/categories/{category}', [PostController::class, 'delete'])->name('admin.category.delete');
});

Route::group([['namespace' => 'tag', 'prefix' => 'tags']], function () {
    Route::get('/admin/tag/{tag}', [TagController::class, 'show'])->name('admin.tag.show');
    Route::get('/admin/tag/{tag}/edit', [TagController::class, 'edit'])->name('admin.tag.edit');
    Route::patch('/admin/tag/{tag}', [TagController::class, 'update'])->name('admin.tag.update');
    Route::delete('/admin/tag/{tag}', [TagController::class, 'delete'])->name('admin.tag.delete');
});
Auth::routes();


