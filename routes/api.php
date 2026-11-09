php
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('ping', fn () => response()->json(['message' => 'pong']));
Route::post('register', [AuthController::class, 'register']);
