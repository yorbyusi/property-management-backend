<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(Billing::with(['user', 'unit'])->get());
        }
        return response()->json(Billing::with('unit')->where('user_id', $user->id)->get());
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'unit_id' => 'required|exists:units,id',
            'amount' => 'required|numeric',
            'period' => 'required',
            'due_date' => 'required|date',
        ]);

        $billing = Billing::create($request->all());
        return response()->json($billing, 201);
    }

    public function pay(Request $request, $id)
    {
        $billing = Billing::find($id);
        if (!$billing) {
            return response()->json(['message' => 'Billing not found'], 404);
        }

        if ($billing->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($billing->status === 'paid') {
            return response()->json(['message' => 'Billing already paid'], 400);
        }

        $billing->update(['status' => 'paid']);

        Payment::create([
            'billing_id' => $billing->id,
            'amount' => $billing->amount,
            'payment_date' => now(),
            'payment_method' => 'simulation',
            'transaction_id' => 'SIM-' . strtoupper(uniqid()),
        ]);

        ActivityHistory::create([
            'user_id' => Auth::id(),
            'activity_type' => 'payment',
            'description' => 'Paid bill for ' . $billing->period,
        ]);

        return response()->json(['message' => 'Payment successful', 'billing' => $billing]);
    }
}
