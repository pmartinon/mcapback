<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\HierarchyController;
use Illuminate\Support\Facades\Route;

// Rutas públicas
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::delete('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });

    // Solo sysadminact
    Route::middleware('role:sysadminact')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::post('users/{user}/restore', [UserController::class, 'restore']);
        Route::post('hierarchy/assign', [HierarchyController::class, 'assign']);
        Route::delete('hierarchy/unassign', [HierarchyController::class, 'unassign']);
        Route::get('users/{user}/subordinates', [HierarchyController::class, 'subordinates']);
    });

    // Árbol jerárquico — roles superiores
    Route::middleware('role:sysadminact,director,coordinador,subdirector,jefe')->group(function () {
        Route::get('hierarchy', [HierarchyController::class, 'index']);
        Route::get('hierarchy/me', [HierarchyController::class, 'mine']);
    });
});
