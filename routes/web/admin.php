<?php

use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AccessMatrixController;
use App\Http\Controllers\Admin\RoutePermissionController;
use Illuminate\Support\Facades\Route;

/* Administration des accès : utilisateurs, rôles, permissions, matrice et routes. */
Route::middleware(['auth', 'permission:administration'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/users')->name('home');

    Route::resource('users', UserController::class)->except(['show']);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

    Route::resource('roles', RoleController::class)->except(['show']);
    Route::resource('permissions', PermissionController::class)->except(['show']);

    Route::get('access/matrix', [AccessMatrixController::class, 'index'])->name('access.matrix');
    Route::put('access/matrix', [AccessMatrixController::class, 'update'])->name('access.matrix.update');

    Route::get('access/routes', [RoutePermissionController::class, 'index'])->name('access.routes');
    Route::put('access/routes', [RoutePermissionController::class, 'update'])->name('access.routes.update');
    Route::post('access/sync', [RoutePermissionController::class, 'sync'])->name('access.sync');
});

// Routes de connexion
