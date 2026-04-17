<?php

use Illuminate\Support\Facades\Route;

// 前台路由
Route::get('/', [App\Http\Controllers\HomeController::class, 'index']);

Route::get('/trails', [App\Http\Controllers\TrailController::class, 'index'])->name('trails.index');
Route::get('/trails/{id}', [App\Http\Controllers\TrailController::class, 'show'])->name('trails.show');
Route::get('/news/{news}', [App\Http\Controllers\NewsController::class, 'show'])->name('news.show');


// 後台路由群組
Route::prefix('admin')->name('admin.')->group(function () {

    // 登入（不需驗證）
    Route::get('login',  [App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.post');
    Route::post('logout',[App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // 需要登入
    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // 路線管理
        Route::resource('trails', App\Http\Controllers\Admin\TrailController::class);
        
        // 消息管理
        Route::resource('news', App\Http\Controllers\Admin\NewsController::class);
    });
});