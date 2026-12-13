<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;

class MaintenanceRequestController extends Controller
{
    // API 1: Get all maintenance requests
    public function index()
    {
        $requests = MaintenanceRequest::select(
            'id',
            'title',
            'location',
            'status'
        )->get();

        return response()->json([
            'success' => true,
            'data' => $requests
        ]);
    }

    // API 2: Get one maintenance request by ID
    public function show($id)
    {
        $request = MaintenanceRequest::find($id);

        if (!$request) {
            return response()->json([
                'success' => false,
                'message' => 'Maintenance request not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $request
        ]);
    }
}
