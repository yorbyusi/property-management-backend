@extends('layouts.admin')
@section('title','Activity History')
@section('page-title','Activity History')
@section('page-sub','Riwayat lengkap semua aktivitas sistem')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $histories->total() }}</strong> aktivitas</p>
    <form method="GET" action="/admin/history" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari aktivitas..." value="{{ request('search') }}"></div>
        <select name="type" class="inp" onchange="this.form.submit()">
            <option value="">Semua Tipe</option>
            <option value="booking"     {{ request('type')=='booking'?'selected':'' }}>Booking</option>
            <option value="payment"     {{ request('type')=='payment'?'selected':'' }}>Payment</option>
            <option value="complaint"   {{ request('type')=='complaint'?'selected':'' }}>Complaint</option>
            <option value="maintenance" {{ request('type')=='maintenance'?'selected':'' }}>Maintenance</option>
            <option value="approval"    {{ request('type')=='approval'?'selected':'' }}>Approval</option>
        </select>
        @if(request()->hasAny(['search','type']))<a href="/admin/history" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>@endif
    </form>
</div>

<div class="card">
    <div style="padding:4px 8px 12px">
    @forelse($histories as $act)
    @php
        $aicons=['booking'=>'bi-calendar-check','payment'=>'bi-receipt','complaint'=>'bi-megaphone','maintenance'=>'bi-tools','approval'=>'bi-shield-check'];
        $acols=['booking'=>'#c5a059','payment'=>'#10b981','complaint'=>'#f43f5e','maintenance'=>'#64748b','approval'=>'#6366f1'];
        $icon=$aicons[$act->activity_type]??'bi-clock';
        $col=$acols[$act->activity_type]??'#64748b';
    @endphp
    <div style="display:flex;align-items:flex-start;gap:14px;padding:13px 14px;border-bottom:1px solid #f1f5f9">
        <div style="width:38px;height:38px;border-radius:10px;background:rgba(0,0,0,.04);display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px">
            <i class="bi {{ $icon }}" style="color:{{ $col }};font-size:16px"></i>
        </div>
        <div style="flex:1;min-width:0">
            <p style="margin:0;font-size:13.5px;font-weight:700;color:#0f172a">{{ $act->description }}</p>
            <p style="margin:3px 0 0;font-size:11.5px;color:#94a3b8">
                <i class="bi bi-person me-1"></i>{{ $act->user->name??'System' }}
                &nbsp;·&nbsp;
                <i class="bi bi-clock me-1"></i>{{ $act->created_at->format('d M Y, H:i') }}
                &nbsp;·&nbsp;{{ $act->created_at->diffForHumans() }}
            </p>
        </div>
        <span class="bs bs-{{ $act->activity_type }}">{{ ucfirst($act->activity_type) }}</span>
    </div>
    @empty
    <div class="empty"><i class="bi bi-clock-history"></i><p>Belum ada aktivitas</p></div>
    @endforelse
    </div>
    <div style="padding:16px 20px">{{ $histories->withQueryString()->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
