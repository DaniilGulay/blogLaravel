<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\LikedController;
use App\Http\Controllers\SingleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SingleLikesController;
use App\Http\Controllers\SelectCategoryController;


Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index')->name('main.index');
});
Route::group(['prefix' => 'posts'], function () {
    Route::controller(SingleController::class)->group(function () {
        Route::get('/', 'index')->name('post.index');
        Route::get('/{post}', 'show')->name('post.show');

        Route::group(['prefix' => '{post}'], function () {
            Route::post('/', [SingleController::class, 'store'])->name('post.comments.store');
        });
        Route::group(['prefix' => '{post}/likes'], function () {
            Route::post('/', [SingleLikesController::class, 'store'])->name('post.likes.store');
        });
    });
});

Route::group(['prefix' => 'categories'], function () {
    Route::controller(SelectCategoryController::class)->group(function () {
        Route::get('/', 'index')->name('category.index');
    });
    Route::group(['prefix' => '{category}/posts'], function () {
        Route::get('/', [SelectCategoryController::class, 'show'])->name('category.post.index');
    });
});

Route::group(['prefix' => 'personal', 'middleware' => ['auth', 'verified']], function () {
    Route::controller(PersonalController::class)->as('personal.')->group(function () {
        Route::get('/', 'index')->name('main');

        Route::prefix('liked')->as('liked.')->group(function () {
            Route::controller(LikedController::class)->group(function () {
                Route::get('/', 'liked')->name('index');
                Route::delete('/{post}', 'delete')->name('delete');
            });
        });
        Route::prefix('comment')->as('comment.')->group(function () {
            Route::controller(CommentController::class)->group(function () {
                Route::get('/', 'comment')->name('index');
                Route::get('/{comment}/edit', 'edit')->name('edit');
                Route::patch('/{comment}', 'update')->name('update');
                Route::delete('/{comment}', 'delete')->name('delete');
            });
        });
    });
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin', 'verified']], function () {
    Route::controller(AdminController::class)->as('admin.')->group(function () {
        Route::get('/', 'index')->name('main');

        Route::prefix('categories')->as('categories.')->group(function () {
            Route::controller(CategoryController::class)->group(function () {
                Route::get('/', 'categories')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/create', 'store')->name('store');
                Route::get('/{category}', 'show')->name('show');
                Route::get('/{category}/edit', 'edit')->name('edit');
                Route::patch('/{category}', 'update')->name('update');
                Route::delete('/{category}', 'delete')->name('delete');
            });
        });
        Route::prefix('tag')->as('tag.')->group(function () {
            Route::controller(TagController::class)->group(function () {
                Route::get('/', 'tags')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/create', 'store')->name('store');
                Route::get('/{tag}', 'show')->name('show');
                Route::get('/{tag}/edit', 'edit')->name('edit');
                Route::patch('/{tag}', 'update')->name('update');
                Route::delete('/{tag}', 'delete')->name('delete');
            });
        });
        Route::prefix('post')->as('post.')->group(function () {
            Route::controller(PostsController::class)->group(function () {
                Route::get('/', 'posts')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/create', 'store')->name('store');
                Route::get('/{post}', 'show')->name('show');
                Route::get('/{post}/edit', 'edit')->name('edit');
                Route::patch('/{post}', 'update')->name('update');
                Route::delete('/{post}', 'delete')->name('delete');
            });
        });
        Route::prefix('user')->as('user.')->group(function () {
            Route::controller(UserController::class)->group(function () {
                Route::get('/', 'user')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/create', 'store')->name('store');
                Route::get('/{user}', 'show')->name('show');
                Route::get('/{user}/edit', 'edit')->name('edit');
                Route::patch('/{user}', 'update')->name('update');
                Route::delete('/{user}', 'delete')->name('delete');
            });
        });
    });
});

Auth::routes(['verify' => true]);


