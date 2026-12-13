<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceRequestController;

Route::get('/maintenance-requests', [MaintenanceRequestController::class, 'index']);

Route::get('/maintenance-requests/{id}', [MaintenanceRequestController::class, 'show']);