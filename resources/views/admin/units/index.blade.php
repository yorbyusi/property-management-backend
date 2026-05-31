@extends('layouts.admin')
@section('title','Unit Management')
@section('page-title','Unit Management')
@section('page-sub','Kelola semua unit properti')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $units->total() }}</strong> unit terdaftar</p>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <form method="GET" action="/admin/units" style="display:flex;gap:8px;align-items:center">
            <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari unit..." value="{{ request('search') }}"></div>
            <select name="status" class="inp" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="available" {{ request('status')=='available'?'selected':'' }}>Tersedia</option>
                <option value="occupied"  {{ request('status')=='occupied'?'selected':'' }}>Terisi</option>
            </select>
            <select name="type" class="inp" onchange="this.form.submit()">
                <option value="">Semua Tipe</option>
                @foreach($unit_types as $t)<option value="{{ $t }}" {{ request('type')==$t?'selected':'' }}>{{ $t }}</option>@endforeach
            </select>
            @if(request()->hasAny(['search','status','type']))
            <a href="/admin/units" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>
            @endif
        </form>
        <a href="/admin/units/create" class="btn-g"><i class="bi bi-plus-lg"></i>Tambah Unit</a>
    </div>
</div>

<div class="row g-3 mb-4">
@forelse($units as $unit)
<div class="col-xl-4 col-md-6">
    <div class="card" style="overflow:hidden">
        @if($unit->image_url)
        <img src="{{ $unit->image_url }}" alt="{{ $unit->name }}" style="width:100%;height:170px;object-fit:cover">
        @else
        <div style="width:100%;height:130px;background:linear-gradient(135deg,#0f172a,#1e293b);display:flex;align-items:center;justify-content:center">
            <i class="bi bi-building" style="font-size:46px;color:rgba(197,160,89,.4)"></i>
        </div>
        @endif
        <div style="padding:18px">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px">
                <div>
                    <p style="margin:0;font-size:15px;font-weight:800;color:#0f172a">{{ $unit->name }}</p>
                    <p style="margin:1px 0 0;font-size:12px;color:#64748b;font-weight:600">{{ $unit->type }}</p>
                </div>
                <span class="bs bs-{{ $unit->status }}">{{ $unit->status==='available'?'Tersedia':'Terisi' }}</span>
            </div>
            @if($unit->description)
            <p style="margin:0 0 12px;font-size:12.5px;color:#64748b;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $unit->description }}</p>
            @endif
            <div style="display:flex;align-items:center;justify-content:space-between;padding-top:12px;border-top:1px solid #f1f5f9">
                <div>
                    <p style="margin:0;font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.5px">Harga Sewa</p>
                    <p style="margin:0;font-size:17px;font-weight:800;color:#0f172a">Rp {{ number_format($unit->price,0,',','.') }}<span style="font-size:11px;font-weight:500;color:#94a3b8">/bln</span></p>
                </div>
                <div style="display:flex;gap:6px">
                    <a href="/admin/units/{{ $unit->id }}/edit" class="ico-btn e" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="/admin/units/{{ $unit->id }}" onsubmit="return confirm('Hapus unit {{ $unit->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="ico-btn d" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12"><div class="card"><div class="empty"><i class="bi bi-building-x"></i><p>Tidak ada unit ditemukan</p><span>Ubah filter atau <a href="/admin/units/create" style="color:#c5a059;font-weight:700">tambah unit baru</a></span></div></div></div>
@endforelse
</div>
<div class="d-flex justify-content-center">{{ $units->withQueryString()->links('pagination::bootstrap-5') }}</div>
@endsection
