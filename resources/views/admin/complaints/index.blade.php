@extends('layouts.admin')
@section('title','Complaint Management')
@section('page-title','Complaint Management')
@section('page-sub','Pantau dan tanggapi keluhan tenant')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $complaints->total() }}</strong> komplain</p>
    <form method="GET" action="/admin/complaints" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari komplain..." value="{{ request('search') }}"></div>
        <select name="status" class="inp" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending"     {{ request('status')=='pending'?'selected':'' }}>Pending</option>
            <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
            <option value="resolved"    {{ request('status')=='resolved'?'selected':'' }}>Resolved</option>
        </select>
        @if(request()->hasAny(['search','status']))<a href="/admin/complaints" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>@endif
    </form>
</div>

<div class="card">
    <div class="t-wrap">
        <table class="t">
            <thead>
                <tr><th>#</th><th>Tenant</th><th>Judul</th><th>Deskripsi</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($complaints as $i => $c)
            <tr>
                <td style="color:#94a3b8;font-size:12px">{{ $complaints->firstItem()+$i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:9px">
                        <div class="ava">{{ strtoupper(substr($c->user->name??'?',0,1)) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:13px">{{ $c->user->name??'N/A' }}</div>
                            <div style="font-size:11px;color:#94a3b8">{{ $c->user->email??'' }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px;font-weight:700">{{ $c->title }}</td>
                <td style="font-size:12.5px;color:#64748b;max-width:200px">{{ Str::limit($c->description,60) }}</td>
                <td><span class="bs bs-{{ $c->status }}">{{ str_replace('_',' ',ucfirst($c->status)) }}</span></td>
                <td style="font-size:11.5px;color:#64748b">{{ $c->created_at->format('d M Y') }}</td>
                <td>
                    <div style="display:flex;gap:5px;flex-wrap:wrap">
                        @if($c->status==='pending')
                        <form method="POST" action="/admin/complaints/{{ $c->id }}/status">
                            @csrf<input type="hidden" name="status" value="in_progress">
                            <button type="submit" class="ico-btn e" title="Proses"><i class="bi bi-play-fill"></i></button>
                        </form>
                        @endif
                        @if($c->status!=='resolved')
                        <form method="POST" action="/admin/complaints/{{ $c->id }}/status">
                            @csrf<input type="hidden" name="status" value="resolved">
                            <button type="submit" class="ico-btn ok" title="Selesaikan" onclick="return confirm('Tandai sebagai resolved?')"><i class="bi bi-check-lg"></i></button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7"><div class="empty"><i class="bi bi-megaphone"></i><p>Belum ada komplain</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px">{{ $complaints->withQueryString()->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
