<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [\App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login');
Route::post('/login/process', [\App\Http\Controllers\Auth\LoginController::class, 'process']);
Route::get('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::prefix('settings')->group(function () {
        Route::get('menu', [\App\Http\Controllers\Settings\MenuController::class, 'index']);
        Route::get('menu/loadData', [\App\Http\Controllers\Settings\MenuController::class, 'loadData']);
        Route::get('menu/addModal', [\App\Http\Controllers\Settings\MenuController::class, 'addModal']);
        Route::get('menu/editModal', [\App\Http\Controllers\Settings\MenuController::class, 'editModal']);
        
        Route::get('menu/getParentMenu', [\App\Http\Controllers\Settings\MenuController::class, 'getParentMenu']);

        Route::post('menu/process_insert', [\App\Http\Controllers\Settings\MenuController::class, 'process_insert']);
        Route::post('menu/process_update', [\App\Http\Controllers\Settings\MenuController::class, 'process_update']);
        Route::post('menu/process_delete', [\App\Http\Controllers\Settings\MenuController::class, 'process_delete']);

        
    });
});