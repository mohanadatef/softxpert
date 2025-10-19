<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;

Route::prefix('v1')->group(function () {

    Route::post('auth/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::get('tasks', [TaskController::class, 'index']);
        Route::post('tasks', [TaskController::class, 'store'])->middleware('can:create,App\Models\Task');
        Route::get('tasks/{task}', [TaskController::class, 'show'])->middleware('can:view,task');
        Route::put('tasks/{task}', [TaskController::class, 'update'])->middleware('can:update,task');

        Route::post('tasks/{task}/dependencies', [TaskController::class, 'addDependency'])->middleware('can:update,task');
        Route::delete('tasks/{task}/dependencies/{dependsOn}', [TaskController::class, 'removeDependency'])->middleware('can:update,task');
    });
});
