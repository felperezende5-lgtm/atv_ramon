<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BarbieController;

Route::apiResource('barbies', BarbieController::class);