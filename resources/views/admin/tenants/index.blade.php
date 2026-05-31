@extends('layouts.admin')
@section('title','Tenant Management')
@section('page-title','Tenant Management')
@section('page-sub','Daftar semua penghuni terdaftar')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $tenants->total() }}</strong> tenant</p>
    <div style="display:flex;gap:8px;align-items:center">
        <form method="GET" action="/admin/tenants" style="display:flex;gap:8px">
            <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari tenant..." value="{{ request('search') }}"></div>
            @if(request('search'))<a href="/admin/tenants" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="t-wrap">
        <table class="t">
            <thead>
                <tr><th>#</th><th>Tenant</th><th>Email</th><th>No. HP</th><th>Role</th><th>Unit Aktif</th><th>Terdaftar</th></tr>
            </thead>
            <tbody>
            @forelse($tenants as $i => $tenant)
            <tr>
                <td style="color:#94a3b8;font-size:12px">{{ $tenants->firstItem()+$i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div class="ava" style="width:36px;height:36px;font-size:13px">{{ strtoupper(substr($tenant->name,0,1)) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:13px">{{ $tenant->name }}</div>
                            <div style="font-size:11px;color:#94a3b8">#{{ $tenant->id }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px">{{ $tenant->email }}</td>
                <td style="font-size:13px">{{ $tenant->phone ?? '—' }}</td>
                <td><span class="bs bs-{{ $tenant->role }}">{{ ucfirst($tenant->role) }}</span></td>
                <td>
                    @php $activeBooking = $tenant->bookings->where('status','approved')->first(); @endphp
                    @if($activeBooking)
                    <span style="font-size:13px;font-weight:600">{{ $activeBooking->unit->name ?? '—' }}</span>
                    @else
                    <span style="font-size:12px;color:#94a3b8">Tidak ada</span>
                    @endif
                </td>
                <td style="font-size:12px;color:#64748b">{{ $tenant->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr><td colspan="7"><div class="empty"><i class="bi bi-people"></i><p>Belum ada tenant</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px">
        {{ $tenants->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
