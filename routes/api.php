<?php

use App\Http\Controllers\Controller;
use App\Http\Controllers\AgentManagment\AgentsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/user', function (Request $request) {
    //     return $request->user();
    // });
    Route::post('/personalization', [Controller::class, 'personalization'])->name('personalization');

    // Main menu 2. agent-managment
    Route::post('/agents', [AgentsController::class, 'index'])->name('agents');
});
