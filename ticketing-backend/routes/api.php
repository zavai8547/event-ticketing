<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Optional: leave this one if you implement Sanctum auth later
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// 🎯 Event routes
Route::get('/events', [EventController::class, 'index']);           // list all events
Route::post('/events', [EventController::class, 'store']);          // create event
Route::put('/events/{event}/approve', [EventController::class, 'approve']); // approve event
Route::put('/events/{event}/reject', [EventController::class, 'reject']);   // reject event
Route::delete('/events/{event}', [EventController::class, 'destroy']);      // delete event
Route::put('/events/{event}/toggle-sold-out', [EventController::class, 'toggleSoldOut']); // toggle sold_out
