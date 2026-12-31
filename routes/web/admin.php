<?php

use App\Http\Controllers\Admin\BaseDeDonneesController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Middleware\RoleMiddleware;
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

    // Base de données : super administrateur uniquement, non délégable par la matrice
    Route::middleware(RoleMiddleware::class.':'.config('access.super_admin_role'))
        ->prefix('base')->name('base.')->controller(BaseDeDonneesController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('sauvegardes', 'sauvegarder')->middleware('throttle:10,1')->name('sauvegarder');
            Route::get('sauvegardes/{fichier}', 'telecharger')->name('telecharger');
            Route::delete('sauvegardes/{fichier}', 'supprimer')->name('supprimer');
            Route::post('restaurer', 'restaurer')->middleware('throttle:5,1')->name('restaurer');
            Route::post('vider', 'vider')->middleware('throttle:5,1')->name('vider');
        });
});

// Routes de connexion
