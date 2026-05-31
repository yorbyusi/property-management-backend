<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(Complaint::with('user')->get());
        }
        return response()->json(Complaint::where('user_id', $user->id)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $complaint = Complaint::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'activity_type' => 'complaint',
            'description' => 'Submitted complaint: ' . $request->title,
        ]);

        return response()->json($complaint, 201);
    }

    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $complaint = Complaint::find($id);
        if (!$complaint) {
            return response()->json(['message' => 'Complaint not found'], 404);
        }

        $complaint->update(['status' => $request->status]);

        $labels = ['in_progress' => 'sedang diproses', 'resolved' => 'diselesaikan'];
        $label  = $labels[$request->status] ?? $request->status;

        \App\Models\ActivityHistory::create([
            'user_id'       => Auth::id(),
            'activity_type' => 'complaint',
            'description'   => 'Complaint "' . $complaint->title . '" ' . $label,
        ]);

        return response()->json($complaint);
    }
}
