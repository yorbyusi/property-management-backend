@extends('layouts.admin')
@section('title','Tambah Unit')
@section('page-title','Tambah Unit Baru')
@section('page-sub','Unit Management')
@section('content')
<div class="row justify-content-center">
<div class="col-xl-8">
<div class="card" style="padding:28px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px">
        <a href="/admin/units" class="ico-btn e"><i class="bi bi-arrow-left"></i></a>
        <div><p style="margin:0;font-size:16px;font-weight:800">Tambah Unit Baru</p><p style="margin:0;font-size:12px;color:#64748b">Isi detail unit properti</p></div>
    </div>
    @if($errors->any())
    <div style="background:rgba(244,63,94,.07);border:1px solid rgba(244,63,94,.2);border-radius:11px;padding:12px 16px;margin-bottom:22px">
        <p style="margin:0;font-size:13px;font-weight:700;color:#9f1239;margin-bottom:6px"><i class="bi bi-exclamation-triangle-fill me-2"></i>Ada kesalahan:</p>
        @foreach($errors->all() as $e)<p style="margin:2px 0;font-size:12.5px;color:#be123c">• {{ $e }}</p>@endforeach
    </div>
    @endif
    <form method="POST" action="/admin/units">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-lbl">Nama Unit *</label>
                <input type="text" name="name" class="form-inp" placeholder="cth. Kamar A1" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Tipe Unit *</label>
                <select name="type" class="form-inp" required>
                    <option value="">Pilih tipe...</option>
                    @foreach(['Kost','Apartment','Studio','Suite','Deluxe'] as $t)
                    <option value="{{ $t }}" {{ old('type')===$t?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Harga Sewa / Bulan (Rp) *</label>
                <input type="number" name="price" class="form-inp" placeholder="cth. 1500000" value="{{ old('price') }}" min="0" required>
            </div>
            <div class="col-md-6">
                <label class="form-lbl">Status *</label>
                <select name="status" class="form-inp" required>
                    <option value="available" {{ old('status','available')==='available'?'selected':'' }}>Tersedia</option>
                    <option value="occupied"  {{ old('status')==='occupied'?'selected':'' }}>Terisi</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-lbl">URL Foto</label>
                <input type="url" name="image_url" class="form-inp" placeholder="https://..." value="{{ old('image_url') }}">
            </div>
            <div class="col-12">
                <label class="form-lbl">Deskripsi</label>
                <textarea name="description" class="form-inp" rows="4" placeholder="Deskripsikan fasilitas dan keunggulan unit...">{{ old('description') }}</textarea>
            </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:24px;padding-top:20px;border-top:1px solid #f1f5f9">
            <a href="/admin/units" class="btn-ghost">Batal</a>
            <button type="submit" class="btn-g"><i class="bi bi-check-lg"></i>Simpan Unit</button>
        </div>
    </form>
</div>
</div>
</div>
@endsection
