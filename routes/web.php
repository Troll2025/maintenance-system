
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MaintenanceRequestController;

// Get all maintenance requests
Route::get('/maintenance-requests', [MaintenanceRequestController::class, 'index']);

// Show one maintenance request
Route::get('/maintenance-requests/{id}', [MaintenanceRequestController::class, 'show']);

Route::get('/requests', function () {
    return view('requests.index');
    });
 // Show maintenance request details screen
Route::get('/requests/{id}', function ($id) {
    return view('requests.show');
});
