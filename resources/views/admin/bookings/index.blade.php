@extends('layouts.admin')
@section('title','Booking Management')
@section('page-title','Booking Management')
@section('page-sub','Kelola approval booking tenant')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $bookings->total() }}</strong> booking</p>
    <form method="GET" action="/admin/bookings" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari tenant/unit..." value="{{ request('search') }}"></div>
        <select name="status" class="inp" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending"  {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
            <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
        </select>
        @if(request()->hasAny(['search','status']))<a href="/admin/bookings" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>@endif
    </form>
</div>

<div class="card">
    <div class="t-wrap">
        <table class="t">
            <thead>
                <tr><th>#</th><th>Tenant</th><th>Unit</th><th>Tgl Booking</th><th>Catatan</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($bookings as $i => $b)
            <tr>
                <td style="color:#94a3b8;font-size:12px">{{ $bookings->firstItem()+$i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:9px">
                        <div class="ava">{{ strtoupper(substr($b->user->name??'?',0,1)) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:13px">{{ $b->user->name??'N/A' }}</div>
                            <div style="font-size:11px;color:#94a3b8">{{ $b->user->email??'' }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div style="font-weight:700;font-size:13px">{{ $b->unit->name??'N/A' }}</div>
                    <div style="font-size:11px;color:#64748b">{{ $b->unit->type??'' }} · Rp {{ number_format($b->unit->price??0,0,',','.') }}</div>
                </td>
                <td style="font-size:13px">{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</td>
                <td style="font-size:12px;color:#64748b;max-width:160px">{{ $b->notes ? Str::limit($b->notes,40) : '—' }}</td>
                <td><span class="bs bs-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                <td style="font-size:11.5px;color:#64748b">{{ $b->created_at->format('d M Y H:i') }}</td>
                <td>
                    @if($b->status==='pending')
                    <div style="display:flex;gap:5px">
                        <form method="POST" action="/admin/bookings/{{ $b->id }}/approve">
                            @csrf<button type="submit" class="ico-btn ok" title="Approve booking"><i class="bi bi-check-lg"></i></button>
                        </form>
                        <form method="POST" action="/admin/bookings/{{ $b->id }}/reject">
                            @csrf<button type="submit" class="ico-btn x" title="Reject booking" onclick="return confirm('Reject booking ini?')"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                    @else<span style="font-size:12px;color:#94a3b8">—</span>@endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8"><div class="empty"><i class="bi bi-calendar-x"></i><p>Belum ada booking</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px">{{ $bookings->withQueryString()->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
