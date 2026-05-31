@extends('layouts.admin')
@section('title','Buat Tagihan')
@section('page-title','Buat Tagihan Baru')
@section('page-sub','Billing Management')
@section('content')
<div class="row justify-content-center">
<div class="col-xl-8">
<div class="card" style="padding:28px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px">
        <a href="/admin/billings" class="ico-btn e"><i class="bi bi-arrow-left"></i></a>
        <div><p style="margin:0;font-size:16px;font-weight:800">Buat Tagihan Baru</p><p style="margin:0;font-size:12px;color:#64748b">Buat tagihan sewa untuk tenant</p></div>
    </div>
    @if($errors->any())
    <div style="background:rgba(244,63,94,.07);border:1px solid rgba(244,63,94,.2);border-radius:11px;padding:12px 16px;margin-bottom:22px">
        <p style="margin:0;font-size:13px;font-weight:700;color:#9f1239;margin-bottom:6px"><i class="bi bi-exclamation-triangle-fill me-2"></i>Ada kesalahan:</p>
        @foreach($errors->all() as $e)<p style="margin:2px 0;font-size:12.5px;color:#be123c">• {{ $e }}</p>@endforeach
    </div>
    @endif
    <form method="POST" action="/admin/billings">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-lbl">Tenant *</label>
                <select name="user_id" class="form-inp" required>
                    <option value="">Pilih tenant...</option>
                    @foreach($tenants as $t)
                    <option value="{{ $t->id }}" {{ old('user_id')==$t->id?'selected':'' }}>{{ $t->name }} ({{ $t->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Unit *</label>
                <select name="unit_id" class="form-inp" required>
                    <option value="">Pilih unit...</option>
                    @foreach($units as $u)
                    <option value="{{ $u->id }}" {{ old('unit_id')==$u->id?'selected':'' }}>{{ $u->name }} — Rp {{ number_format($u->price,0,',','.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Jumlah Tagihan (Rp) *</label>
                <input type="number" name="amount" class="form-inp" placeholder="cth. 1500000" value="{{ old('amount') }}" min="0" required>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Periode *</label>
                <input type="text" name="period" class="form-inp" placeholder="cth. Juni 2025" value="{{ old('period', now()->format('F Y')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Tanggal Jatuh Tempo *</label>
                <input type="date" name="due_date" class="form-inp" value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;padding-top:20px;border-top:1px solid #f1f5f9">
            <a href="/admin/billings" class="btn-ghost">Batal</a>
            <button type="submit" class="btn-g"><i class="bi bi-receipt-cutoff"></i>Buat Tagihan</button>
        </div>
    </form>
</div>
</div>
</div>
@endsection
