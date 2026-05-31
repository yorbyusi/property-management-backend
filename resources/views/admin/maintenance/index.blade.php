@extends('layouts.admin')
@section('title','Maintenance Management')
@section('page-title','Maintenance Management')
@section('page-sub','Kelola permintaan perbaikan dan perawatan')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $requests->total() }}</strong> permintaan</p>
    <form method="GET" action="/admin/maintenance" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari permintaan..." value="{{ request('search') }}"></div>
        <select name="status" class="inp" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending"   {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="scheduled" {{ request('status')=='scheduled'?'selected':'' }}>Scheduled</option>
            <option value="completed" {{ request('status')=='completed'?'selected':'' }}>Completed</option>
        </select>
        @if(request()->hasAny(['search','status']))<a href="/admin/maintenance" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>@endif
    </form>
</div>

<div class="card">
    <div class="t-wrap">
        <table class="t">
            <thead>
                <tr><th>#</th><th>Tenant</th><th>Unit</th><th>Judul</th><th>Deskripsi</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($requests as $i => $r)
            <tr>
                <td style="color:#94a3b8;font-size:12px">{{ $requests->firstItem()+$i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:9px">
                        <div class="ava">{{ strtoupper(substr($r->user->name??'?',0,1)) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:13px">{{ $r->user->name??'N/A' }}</div>
                            <div style="font-size:11px;color:#94a3b8">{{ $r->user->email??'' }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px;font-weight:600">{{ $r->unit->name??'N/A' }}</td>
                <td style="font-size:13px;font-weight:700">{{ $r->title }}</td>
                <td style="font-size:12.5px;color:#64748b;max-width:180px">{{ Str::limit($r->description,50) }}</td>
                <td><span class="bs bs-{{ $r->status }}">{{ ucfirst($r->status) }}</span></td>
                <td style="font-size:11.5px;color:#64748b">{{ $r->created_at->format('d M Y') }}</td>
                <td>
                    <div style="display:flex;gap:5px">
                        @if($r->status==='pending')
                        <form method="POST" action="/admin/maintenance/{{ $r->id }}/status">
                            @csrf<input type="hidden" name="status" value="scheduled">
                            <button type="submit" class="ico-btn e" title="Jadwalkan"><i class="bi bi-calendar-event"></i></button>
                        </form>
                        @endif
                        @if($r->status!=='completed')
                        <form method="POST" action="/admin/maintenance/{{ $r->id }}/status">
                            @csrf<input type="hidden" name="status" value="completed">
                            <button type="submit" class="ico-btn ok" title="Selesai" onclick="return confirm('Tandai sebagai completed?')"><i class="bi bi-check-lg"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8"><div class="empty"><i class="bi bi-tools"></i><p>Belum ada permintaan maintenance</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px">{{ $requests->withQueryString()->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
