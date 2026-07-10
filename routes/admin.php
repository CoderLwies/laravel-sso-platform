<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ScopeController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\SubsystemRoleController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:super-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('clients', ClientController::class)->names('clients');
    Route::post('clients/{client}/regenerate-secret', [ClientController::class, 'regenerateSecret'])->name('clients.regenerate-secret');
    Route::resource('roles', RoleController::class)->names('roles');
    Route::resource('permissions', PermissionController::class)->names('permissions')->only(['index', 'store', 'destroy']);
    Route::resource('users', UserController::class)->names('users');
    Route::post('users/{user}/roles', [UserController::class, 'assignRoles'])->name('users.assign-roles');
    Route::post('users/{user}/password', [UserController::class, 'updatePassword'])->name('users.update-password');
    Route::delete('users-batch', [UserController::class, 'batchDestroy'])->name('users.batch-destroy');
    Route::get('users-export', [UserController::class, 'export'])->name('users.export');

    Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
    Route::get('audit/export', [AuditController::class, 'export'])->name('audit.export');

    Route::get('subsystem-roles', [SubsystemRoleController::class, 'index'])->name('subsystem-roles.index');
    Route::post('subsystem-roles', [SubsystemRoleController::class, 'store'])->name('subsystem-roles.store');

    Route::resource('scopes', ScopeController::class)->names('scopes')->only(['index', 'store', 'destroy']);

    Route::get('sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::delete('sessions/{id}', [SessionController::class, 'destroy'])->name('sessions.destroy');
});
