<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Booking;
use App\Models\Billing;
use App\Models\Complaint;
use App\Models\MaintenanceRequest;
use App\Models\ActivityHistory;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ─── DASHBOARD ───────────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'total_units'        => Unit::count(),
            'available_units'    => Unit::where('status', 'available')->count(),
            'occupied_units'     => Unit::where('status', 'occupied')->count(),
            'total_tenants'      => User::where('role', 'tenant')->count(),
            'pending_bookings'   => Booking::where('status', 'pending')->count(),
            'approved_bookings'  => Booking::where('status', 'approved')->count(),
            'unpaid_billings'    => Billing::where('status', 'unpaid')->count(),
            'paid_billings'      => Billing::where('status', 'paid')->count(),
            'active_complaints'  => Complaint::where('status', 'pending')->count(),
            'pending_maintenance'=> MaintenanceRequest::where('status', 'pending')->count(),
        ];

        $recent_bookings   = Booking::with(['user', 'unit'])->latest()->take(8)->get();
        $recent_activities = ActivityHistory::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recent_bookings', 'recent_activities'));
    }

    // ─── UNITS ───────────────────────────────────────────────────
    public function units(Request $request)
    {
        $query = Unit::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }

        $units      = $query->latest()->paginate(9);
        $unit_types = Unit::select('type')->distinct()->pluck('type');

        return view('admin.units.index', compact('units', 'unit_types'));
    }

    public function createUnit()
    {
        return view('admin.units.create');
    }

    public function storeUnit(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:available,occupied',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|url',
        ]);

        Unit::create($validated);

        return redirect('/admin/units')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function editUnit($id)
    {
        $unit = Unit::findOrFail($id);
        return view('admin.units.edit', compact('unit'));
    }

    public function updateUnit(Request $request, $id)
    {
        $unit      = Unit::findOrFail($id);
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|string',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:available,occupied',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|url',
        ]);

        $unit->update($validated);

        return redirect('/admin/units')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroyUnit($id)
    {
        Unit::findOrFail($id)->delete();
        return redirect('/admin/units')->with('success', 'Unit berhasil dihapus.');
    }

    // ─── TENANTS ─────────────────────────────────────────────────
    public function tenants(Request $request)
    {
        $query = User::where('role', 'tenant');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $tenants = $query->with(['bookings.unit'])->latest()->paginate(15);

        return view('admin.tenants.index', compact('tenants'));
    }

    // ─── BOOKINGS ────────────────────────────────────────────────
    public function bookings(Request $request)
    {
        $query = Booking::with(['user', 'unit']);

        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('unit', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect('/admin/bookings')->with('error', 'Booking sudah diproses sebelumnya.');
        }

        $booking->update(['status' => 'approved']);

        // Mark unit as occupied
        $unit = $booking->unit;
        $unit->update(['status' => 'occupied']);

        // Auto-create first billing
        Billing::create([
            'user_id'  => $booking->user_id,
            'unit_id'  => $booking->unit_id,
            'amount'   => $unit->price,
            'period'   => now()->format('F Y'),
            'due_date' => now()->addDays(7)->toDateString(),
            'status'   => 'unpaid',
        ]);

        // Log activity
        ActivityHistory::create([
            'user_id'       => auth()->id(),
            'activity_type' => 'approval',
            'description'   => 'Approved booking for ' . $unit->name . ' by ' . ($booking->user->name ?? 'tenant'),
        ]);

        return redirect('/admin/bookings')->with('success', 'Booking disetujui, unit ditandai terisi, tagihan pertama dibuat.');
    }

    public function rejectBooking($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect('/admin/bookings')->with('error', 'Booking sudah diproses sebelumnya.');
        }

        $booking->update(['status' => 'rejected']);

        ActivityHistory::create([
            'user_id'       => auth()->id(),
            'activity_type' => 'approval',
            'description'   => 'Rejected booking for ' . ($booking->unit->name ?? 'unit') . ' by ' . ($booking->user->name ?? 'tenant'),
        ]);

        return redirect('/admin/bookings')->with('success', 'Booking ditolak.');
    }

    // ─── BILLINGS ────────────────────────────────────────────────
    public function billings(Request $request)
    {
        $query = Billing::with(['user', 'unit']);

        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $billings = $query->latest()->paginate(15);

        return view('admin.billings.index', compact('billings'));
    }

    public function createBilling()
    {
        $tenants = User::where('role', 'tenant')->orderBy('name')->get();
        $units   = Unit::orderBy('name')->get();

        return view('admin.billings.create', compact('tenants', 'units'));
    }

    public function storeBilling(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'unit_id'  => 'required|exists:units,id',
            'amount'   => 'required|numeric|min:0',
            'period'   => 'required|string',
            'due_date' => 'required|date',
        ]);

        $validated['status'] = 'unpaid';
        Billing::create($validated);

        return redirect('/admin/billings')->with('success', 'Tagihan berhasil dibuat.');
    }

    public function markBillingPaid($id)
    {
        $billing = \App\Models\Billing::findOrFail($id);

        if ($billing->status === 'paid') {
            return redirect('/admin/billings')->with('error', 'Tagihan sudah lunas.');
        }

        $billing->update(['status' => 'paid']);

        \App\Models\Payment::create([
            'billing_id' => $billing->id,
            'amount' => $billing->amount,
            'payment_date' => now(),
            'payment_method' => 'manual',
            'transaction_id' => 'MAN-' . strtoupper(uniqid()),
        ]);

        \App\Models\ActivityHistory::create([
            'user_id' => auth()->id(),
            'activity_type' => 'payment',
            'description' => 'Marked bill as paid for ' . $billing->period,
        ]);

        return redirect('/admin/billings')->with('success', 'Tagihan ditandai lunas.');
    }

    // ─── COMPLAINTS ──────────────────────────────────────────────
    public function complaints(Request $request)
    {
        $query = Complaint::with(['user']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $complaints = $query->latest()->paginate(15);

        return view('admin.complaints.index', compact('complaints'));
    }

    public function updateComplaintStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,in_progress,resolved']);

        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => $request->status]);

        $labels = ['in_progress' => 'sedang diproses', 'resolved' => 'diselesaikan'];
        $label  = $labels[$request->status] ?? $request->status;

        ActivityHistory::create([
            'user_id'       => auth()->id(),
            'activity_type' => 'complaint',
            'description'   => 'Complaint "' . $complaint->title . '" ' . $label,
        ]);

        return redirect('/admin/complaints')->with('success', 'Status komplain diperbarui.');
    }

    public function resolveComplaint($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update(['status' => 'resolved']);

        return redirect('/admin/complaints')->with('success', 'Komplain ditandai resolved.');
    }

    // ─── MAINTENANCE ─────────────────────────────────────────────
    public function maintenance(Request $request)
    {
        $query = MaintenanceRequest::with(['user', 'unit']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(15);

        return view('admin.maintenance.index', compact('requests'));
    }

    public function updateMaintenanceStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,scheduled,completed']);

        $maintenance = MaintenanceRequest::findOrFail($id);
        $maintenance->update(['status' => $request->status]);

        $labels = ['scheduled' => 'dijadwalkan', 'completed' => 'diselesaikan'];
        $label  = $labels[$request->status] ?? $request->status;

        ActivityHistory::create([
            'user_id'       => auth()->id(),
            'activity_type' => 'maintenance',
            'description'   => 'Maintenance "' . $maintenance->title . '" ' . $label,
        ]);

        return redirect('/admin/maintenance')->with('success', 'Status maintenance diperbarui.');
    }

    // ─── HISTORY ─────────────────────────────────────────────────
    public function history(Request $request)
    {
        $query = ActivityHistory::with('user');

        if ($request->search) {
            $query->where('description', 'like', "%{$request->search}%");
        }
        if ($request->type) {
            $query->where('activity_type', $request->type);
        }

        $histories = $query->latest()->paginate(20);

        return view('admin.history.index', compact('histories'));
    }
}
