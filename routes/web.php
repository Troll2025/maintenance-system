
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceRequestController;

// Get all maintenance requests
Route::get('/maintenance-requests', [MaintenanceRequestController::class, 'index']);

// Show one maintenance request
Route::get('/maintenance-requests/{id}', [MaintenanceRequestController::class, 'show']);
