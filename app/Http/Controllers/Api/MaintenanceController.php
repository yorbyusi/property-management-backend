<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(MaintenanceRequest::with(['user', 'unit'])->get());
        }
        return response()->json(MaintenanceRequest::with('unit')->where('user_id', $user->id)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'title' => 'required',
            'description' => 'required',
        ]);

        $maintenance = MaintenanceRequest::create([
            'user_id' => Auth::id(),
            'unit_id' => $request->unit_id,
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'activity_type' => 'maintenance',
            'description' => 'Requested maintenance: ' . $request->title,
        ]);

        return response()->json($maintenance, 201);
    }

    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,scheduled,completed',
        ]);

        $maintenance = MaintenanceRequest::find($id);
        if (!$maintenance) {
            return response()->json(['message' => 'Maintenance request not found'], 404);
        }

        $maintenance->update(['status' => $request->status]);

        $labels = ['scheduled' => 'dijadwalkan', 'completed' => 'diselesaikan'];
        $label  = $labels[$request->status] ?? $request->status;

        \App\Models\ActivityHistory::create([
            'user_id'       => Auth::id(),
            'activity_type' => 'maintenance',
            'description'   => 'Maintenance "' . $maintenance->title . '" ' . $label,
        ]);

        return response()->json($maintenance);
    }
}
