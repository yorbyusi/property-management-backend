@extends('layouts.admin')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-sub','Ringkasan operasional properti hari ini')
@section('content')

{{-- Stat Row 1 --}}
<div class="row g-3 mb-3">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si p"><i class="bi bi-building"></i></div>
            <div><p class="slabel">Total Unit</p><p class="sval">{{ $stats['total_units'] }}</p><p class="ssub">{{ $stats['occupied_units'] }} terisi · {{ $stats['available_units'] }} tersedia</p></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si g"><i class="bi bi-people"></i></div>
            <div><p class="slabel">Total Tenant</p><p class="sval">{{ $stats['total_tenants'] }}</p><p class="ssub">Penghuni terdaftar</p></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si w"><i class="bi bi-calendar-check"></i></div>
            <div><p class="slabel">Booking Pending</p><p class="sval">{{ $stats['pending_bookings'] }}</p><p class="ssub">{{ $stats['approved_bookings'] }} disetujui</p></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si d"><i class="bi bi-receipt"></i></div>
            <div><p class="slabel">Tagihan Belum Bayar</p><p class="sval">{{ $stats['unpaid_billings'] }}</p><p class="ssub">{{ $stats['paid_billings'] }} sudah dibayar</p></div>
        </div>
    </div>
</div>

{{-- Stat Row 2 --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si d"><i class="bi bi-megaphone"></i></div>
            <div><p class="slabel">Komplain Aktif</p><p class="sval">{{ $stats['active_complaints'] }}</p><p class="ssub">Perlu ditangani</p></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si sl"><i class="bi bi-tools"></i></div>
            <div><p class="slabel">Maintenance Pending</p><p class="sval">{{ $stats['pending_maintenance'] }}</p><p class="ssub">Request belum diproses</p></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="si s"><i class="bi bi-check-circle"></i></div>
            <div><p class="slabel">Unit Tersedia</p><p class="sval">{{ $stats['available_units'] }}</p><p class="ssub">Siap disewa</p></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="/admin/units/create" style="text-decoration:none">
        <div class="stat-card" style="border:2px dashed #c5a059;background:rgba(197,160,89,.04);cursor:pointer">
            <div class="si g"><i class="bi bi-plus-circle"></i></div>
            <div><p class="slabel">Quick Action</p><p class="sval" style="font-size:15px;color:#c5a059">+ Tambah Unit</p><p class="ssub">Buat unit baru sekarang</p></div>
        </div>
        </a>
    </div>
</div>

<div class="row g-3 mb-3">
    {{-- Recent Bookings --}}
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="ch">
                <p class="ch-title"><i class="bi bi-calendar-check me-2" style="color:#c5a059"></i>Booking Terbaru</p>
                <a href="/admin/bookings" class="btn-p" style="font-size:12px;padding:7px 13px">Lihat Semua</a>
            </div>
            <div class="t-wrap" style="padding:0 8px 12px">
                <table class="t">
                    <thead><tr><th>Tenant</th><th>Unit</th><th>Tgl Booking</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse($recent_bookings as $b)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:9px">
                                <div class="ava">{{ strtoupper(substr($b->user->name??'?',0,1)) }}</div>
                                <div><div style="font-weight:700;font-size:13px">{{ $b->user->name??'N/A' }}</div><div style="font-size:11px;color:#94a3b8">{{ $b->user->email??'' }}</div></div>
                            </div>
                        </td>
                        <td><div style="font-weight:700;font-size:13px">{{ $b->unit->name??'N/A' }}</div><div style="font-size:11px;color:#94a3b8">{{ $b->unit->type??'' }}</div></td>
                        <td style="font-size:13px">{{ \Carbon\Carbon::parse($b->booking_date)->format('d M Y') }}</td>
                        <td><span class="bs bs-{{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                        <td>
                            @if($b->status==='pending')
                            <div style="display:flex;gap:5px">
                                <form method="POST" action="/admin/bookings/{{ $b->id }}/approve">@csrf<button class="ico-btn ok" title="Approve"><i class="bi bi-check-lg"></i></button></form>
                                <form method="POST" action="/admin/bookings/{{ $b->id }}/reject">@csrf<button class="ico-btn x" title="Reject"><i class="bi bi-x-lg"></i></button></form>
                            </div>
                            @else<span style="font-size:12px;color:#94a3b8">—</span>@endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5"><div class="empty"><i class="bi bi-calendar-x"></i><p>Belum ada booking</p></div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Occupancy + Quick Actions --}}
    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="ch"><p class="ch-title"><i class="bi bi-pie-chart me-2" style="color:#c5a059"></i>Okupansi Unit</p></div>
            <div style="padding:0 22px 20px">
                @php $total = max($stats['total_units'],1); $op = round(($stats['occupied_units']/$total)*100); @endphp
                <div style="margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:5px">
                        <span style="font-size:12px;font-weight:600;color:#64748b">Terisi</span>
                        <span style="font-size:12px;font-weight:800">{{ $stats['occupied_units'] }} ({{ $op }}%)</span>
                    </div>
                    <div class="prog-bar"><div class="prog-fill" style="background:#0f172a;width:{{ $op }}%"></div></div>
                </div>
                <div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:5px">
                        <span style="font-size:12px;font-weight:600;color:#64748b">Tersedia</span>
                        <span style="font-size:12px;font-weight:800;color:#10b981">{{ $stats['available_units'] }} ({{ 100-$op }}%)</span>
                    </div>
                    <div class="prog-bar"><div class="prog-fill" style="background:#10b981;width:{{ 100-$op }}%"></div></div>
                </div>
                <div style="display:flex;gap:10px;margin-top:18px">
                    @foreach([['Total',$stats['total_units'],'#0f172a'],['Tersedia',$stats['available_units'],'#10b981'],['Terisi',$stats['occupied_units'],'#f43f5e']] as [$lbl,$val,$col])
                    <div style="flex:1;background:#f8fafc;border-radius:12px;padding:12px;text-align:center;border:1px solid #e2e8f0">
                        <div style="font-size:20px;font-weight:800;color:{{ $col }}">{{ $val }}</div>
                        <div style="font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px">{{ $lbl }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="ch"><p class="ch-title"><i class="bi bi-lightning-charge me-2" style="color:#c5a059"></i>Quick Actions</p></div>
            <div style="padding:0 16px 18px;display:flex;flex-direction:column;gap:8px">
                <a href="/admin/units/create" class="btn-p" style="justify-content:center"><i class="bi bi-building-add"></i>Tambah Unit Baru</a>
                <a href="/admin/billings/create" class="btn-g" style="justify-content:center"><i class="bi bi-receipt-cutoff"></i>Buat Tagihan</a>
                <a href="/admin/bookings" class="btn-ghost" style="justify-content:center"><i class="bi bi-calendar-check"></i>Kelola Booking</a>
            </div>
        </div>
    </div>
</div>

{{-- Recent Activity --}}
<div class="card">
    <div class="ch">
        <p class="ch-title"><i class="bi bi-clock-history me-2" style="color:#c5a059"></i>Aktivitas Terbaru</p>
        <a href="/admin/history" class="btn-p" style="font-size:12px;padding:7px 13px">Lihat Semua</a>
    </div>
    <div style="padding:0 16px 18px">
        @forelse($recent_activities as $act)
        @php
            $aicons=['booking'=>'bi-calendar-check','payment'=>'bi-receipt','complaint'=>'bi-megaphone','maintenance'=>'bi-tools','approval'=>'bi-check-circle'];
            $acols=['booking'=>'#c5a059','payment'=>'#10b981','complaint'=>'#f43f5e','maintenance'=>'#64748b','approval'=>'#10b981'];
        @endphp
        <div style="display:flex;align-items:center;gap:12px;padding:11px 6px;border-bottom:1px solid #f1f5f9">
            <div style="width:34px;height:34px;border-radius:9px;background:rgba(0,0,0,.04);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="bi {{ $aicons[$act->activity_type]??'bi-clock' }}" style="color:{{ $acols[$act->activity_type]??'#64748b' }};font-size:15px"></i>
            </div>
            <div style="flex:1">
                <p style="margin:0;font-size:13px;font-weight:600">{{ $act->description }}</p>
                <p style="margin:2px 0 0;font-size:11px;color:#94a3b8">{{ $act->user->name??'System' }} · {{ $act->created_at->diffForHumans() }}</p>
            </div>
            <span class="bs bs-{{ $act->activity_type }}">{{ ucfirst($act->activity_type) }}</span>
        </div>
        @empty
        <div class="empty" style="padding:30px"><i class="bi bi-clock-history"></i><p>Belum ada aktivitas</p></div>
        @endforelse
    </div>
</div>
@endsection
