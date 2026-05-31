@extends('layouts.admin')
@section('title','Billing Management')
@section('page-title','Billing Management')
@section('page-sub','Kelola tagihan sewa tenant')
@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px">
    <p style="margin:0;font-size:13px;color:#64748b">Total <strong style="color:#0f172a">{{ $billings->total() }}</strong> tagihan</p>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <form method="GET" action="/admin/billings" style="display:flex;gap:8px;align-items:center">
            <div class="inp-wrap"><i class="bi bi-search inp-icon"></i><input type="text" name="search" class="inp inp-search" placeholder="Cari tenant..." value="{{ request('search') }}"></div>
            <select name="status" class="inp" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="unpaid" {{ request('status')=='unpaid'?'selected':'' }}>Belum Bayar</option>
                <option value="paid"   {{ request('status')=='paid'?'selected':'' }}>Sudah Bayar</option>
            </select>
            @if(request()->hasAny(['search','status']))<a href="/admin/billings" class="btn-ghost" style="font-size:13px;padding:8px 14px"><i class="bi bi-x-circle"></i></a>@endif
        </form>
        <a href="/admin/billings/create" class="btn-g"><i class="bi bi-plus-lg"></i>Buat Tagihan</a>
    </div>
</div>

<div class="card">
    <div class="t-wrap">
        <table class="t">
            <thead>
                <tr><th>#</th><th>Tenant</th><th>Unit</th><th>Periode</th><th>Jumlah</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($billings as $i => $bill)
            <tr>
                <td style="color:#94a3b8;font-size:12px">{{ $billings->firstItem()+$i }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:9px">
                        <div class="ava">{{ strtoupper(substr($bill->user->name??'?',0,1)) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:13px">{{ $bill->user->name??'N/A' }}</div>
                            <div style="font-size:11px;color:#94a3b8">{{ $bill->user->email??'' }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-size:13px;font-weight:600">{{ $bill->unit->name??'N/A' }}</td>
                <td style="font-size:13px">{{ $bill->period }}</td>
                <td style="font-size:14px;font-weight:800;color:#0f172a">Rp {{ number_format($bill->amount,0,',','.') }}</td>
                <td>
                    @php $due = \Carbon\Carbon::parse($bill->due_date); $overdue = $bill->status==='unpaid' && $due->isPast(); @endphp
                    <span style="font-size:12.5px;font-weight:600;color:{{ $overdue?'#f43f5e':'#64748b' }}">
                        {{ $due->format('d M Y') }}
                        @if($overdue)<span class="bs bs-rejected ms-1" style="font-size:10px">Lewat</span>@endif
                    </span>
                </td>
                <td><span class="bs bs-{{ $bill->status }}">{{ $bill->status==='paid'?'Sudah Bayar':'Belum Bayar' }}</span></td>
                <td>
                    @if($bill->status==='unpaid')
                    <form method="POST" action="/admin/billings/{{ $bill->id }}/pay">
                        @csrf<button type="submit" class="btn-p" style="font-size:11px;padding:6px 12px" onclick="return confirm('Tandai tagihan ini sebagai LUNAS?')"><i class="bi bi-check-circle"></i>Tandai Lunas</button>
                    </form>
                    @else
                    <span style="font-size:12px;color:#10b981;font-weight:700"><i class="bi bi-check-circle-fill"></i> Lunas</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="8"><div class="empty"><i class="bi bi-receipt"></i><p>Belum ada tagihan</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px">{{ $billings->withQueryString()->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
