<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactInfoController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::get('/projects/search', [ProjectController::class, 'search']);
Route::get('/categories/search-with-projects', [CategoryController::class, 'searchCategories']);
Route::get('/services/search', [ServiceController::class, 'search']);




Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/trashed', [CategoryController::class, 'trashed']);
Route::get('/categories/trashed/{id}', [CategoryController::class, 'showTrashed']);
Route::delete('/categories/{id}/force-delete', [CategoryController::class, 'forceDelete']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);



Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{service}', [ServiceController::class, 'show']);

Route::get('/settings', [SettingsController::class, 'index']);
Route::get('/settings/{settings}', [SettingsController::class, 'show']);
Route::put('/settings/{settings}', [SettingsController::class, 'update']);


Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{id}', [ProjectController::class, 'show']);

Route::get('/sections', [SectionController::class, 'index']);
Route::get('/sections/{section}', [SectionController::class, 'show']);


Route::middleware('auth:sanctum')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::middleware('auth:sanctum')->get('/dashboard', [AuthController::class, 'dashboard']);
    Route::middleware('auth:sanctum')->put('/profile/update', [AuthController::class, 'updateProfile']);

    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);


    Route::get('/contactinfo', [ContactInfoController::class, 'index']);
    Route::post('/contactinfo', [ContactInfoController::class, 'store']);
    Route::put('/contactinfo/{id}', [ContactInfoController::class, 'update']);
    Route::get('/contactinfo/{contact_info}', [ContactInfoController::class, 'show']);
    Route::delete('/contactinfo/{id}', [ContactInfoController::class, 'delete']);

    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{project}', [ProjectController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);
    Route::get('/user/projects', [ProjectController::class, 'userProjects']);

    Route::post('/services', [ServiceController::class, 'store']);
    Route::put('/services/{service}', [ServiceController::class, 'update']);
    Route::delete('/services/{service}', [ServiceController::class, 'destroy']);

    Route::post('/settings', [SettingsController::class, 'store']);
    Route::delete('/settings/{settings}', [SettingsController::class, 'destroy']);

    Route::post('/sections', [SectionController::class, 'store']);
    Route::put('/sections/{section}', [SectionController::class, 'update']);
    Route::delete('/sections/{section}', [SectionController::class, 'destroy']);

    Route::middleware('auth:sanctum')->delete('/categories/{category}', [CategoryController::class, 'softDelete']);
    Route::middleware('auth:sanctum')->post('/categories/{category}/restore', [CategoryController::class, 'restore']);
});
