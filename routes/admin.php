<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClientController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('clients', ClientController::class)->names('clients');
});
