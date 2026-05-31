<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Unit;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(Booking::with(['user', 'unit'])->get());
        }
        return response()->json(Booking::with('unit')->where('user_id', $user->id)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'unit_id' => 'required|exists:units,id',
            'booking_date' => 'required|date',
        ]);

        $unit = Unit::find($request->unit_id);
        if ($unit->status !== 'available') {
            return response()->json(['message' => 'Unit is not available'], 400);
        }

        // Check if user already has a pending booking for this unit
        $existing = Booking::where('user_id', Auth::id())
            ->where('unit_id', $request->unit_id)
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return response()->json(['message' => 'You already have a pending booking for this unit'], 400);
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'unit_id' => $request->unit_id,
            'booking_date' => $request->booking_date,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'activity_type' => 'booking',
            'description' => 'Created booking for ' . $unit->name,
        ]);

        return response()->json($booking, 201);
    }

    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $booking->update(['status' => 'approved']);
        
        // Update unit status to occupied
        $unit = \App\Models\Unit::find($booking->unit_id);
        $unit->update(['status' => 'occupied']);

        // Auto-create first billing
        \App\Models\Billing::create([
            'user_id'  => $booking->user_id,
            'unit_id'  => $booking->unit_id,
            'amount'   => $unit->price,
            'period'   => now()->format('F Y'),
            'due_date' => now()->addDays(7)->toDateString(),
            'status'   => 'unpaid',
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'activity_type' => 'approval',
            'description' => 'Approved booking for ' . $unit->name,
        ]);

        return response()->json($booking);
    }

    public function reject($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking = Booking::find($id);
        if (!$booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $booking->update(['status' => 'rejected']);

        return response()->json($booking);
    }
}
