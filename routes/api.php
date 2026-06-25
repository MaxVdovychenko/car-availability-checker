<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvailabilityController;

Route::get('/availability', [AvailabilityController::class, 'index']);
