@extends('layouts.app')
@section('title','Mutasi Aset')
@section('page-title','Mutasi Aset')
@section('breadcrumb','Mutasi Aset')

@section('content')
<div class="ph">
  <div><h1>Tracking Mutasi Aset</h1><p>Riwayat perpindahan dan relokasi aset.</p></div>
  <div class="ph-right">
    <a href="{{ route('mutasi.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Catat Mutasi</a>
  </div>
</div>

{{-- Filter Form --}}
<div class="card-sima" style="margin-bottom:20px">
  <form method="GET" id="filterForm">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;flex-wrap:wrap">
      <div style="width:250px">
        <select name="aset_id" id="filterAset" class="form-ctrl-sima">
          <option value="">Semua Aset</option>
          @foreach($asetList as $a)
            <option value="{{ $a->id }}" {{ request('aset_id') == $a->id ? 'selected' : '' }}>{{ $a->nama }}</option>
          @endforeach
        </select>
      </div>
      @if(request('aset_id'))
        <a href="{{ route('mutasi.index') }}" class="btn-out btn-sm">Reset</a>
      @endif
      <span style="margin-left:auto;font-size:12px;color:var(--t3);font-weight:600">{{ $mutasi->total() }} catatan</span>
    </div>
  </form>
</div>

{{-- Layout Split: Tabel & Timeline --}}
<div style="display:grid;grid-template-columns:1.8fr 1fr;gap:20px;align-items:start">

  {{-- KIRI: Tabel Mutasi --}}
  <div class="card-sima">
    <div class="tbl-wrap">
      <table class="tbl">
        <thead>
          <tr><th>Aset & Tanggal</th><th>Jenis</th><th>Relokasi</th><th>PIC</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          @forelse($mutasi as $m)
          <tr>
            <td>
              <div style="font-weight:700">{{ $m->aset?->nama }}</div>
              <div class="mono" style="font-size:11px;color:var(--t3);margin-top:2px">{{ $m->tanggal?->format('d M Y') }}</div>
            </td>
            
            {{-- Kolom Jenis Mutasi Baru --}}
            <td>
              <span class="bdg bdg-progress" style="font-size:10px; text-transform:capitalize;">
                {{ str_replace('_', ' ', $m->jenis_mutasi) }}
              </span>
            </td>
            
            <td>
              <div style="font-size:12px;color:var(--t3)">{{ $m->dariLokasi?->nama }}</div>
              <div style="font-size:12px;color:var(--brand);font-weight:700"><i class="bi bi-arrow-return-right me-1"></i> {{ $m->keLokasi?->nama }}</div>
            </td>
            <td style="color:var(--t2);font-size:12px">{{ $m->pic?->name ?? '—' }}</td>
            <td>
              <div style="display:flex;gap:4px">
                {{-- Tombol Cetak Baru --}}
                <a href="{{ route('mutasi.print', $m) }}" target="_blank" class="btn-out btn-sm btn-ic" title="Cetak Berita Acara">
                  <i class="bi bi-printer"></i>
                </a>
                <a href="{{ route('mutasi.show',$m) }}" class="btn-out btn-sm btn-ic" title="Detail"><i class="bi bi-eye"></i></a>
                <button type="button" class="btn-del btn-sm btn-ic" title="Hapus"
                  onclick="confirmDelete('{{ route('mutasi.destroy',$m) }}','mutasi {{ $m->aset?->nama }}')">
                  <i class="bi bi-trash3"></i>
                </button>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--t3)">Belum ada mutasi dicatat.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($mutasi->hasPages())
    <div class="card-foot" style="padding:10px 20px">{{ $mutasi->links() }}</div>
    @endif
  </div>

  {{-- KANAN: Timeline Visual --}}
  <div class="card-sima">
    <div class="card-hd"><div class="card-title">Timeline Mutasi</div></div>
    <div class="card-body">
      @if($mutasi->isEmpty())
        <div style="color:var(--t3);font-size:13px;text-align:center;padding:20px 0">Tidak ada riwayat.</div>
      @else
        <div class="tl-wrap">
          @foreach($mutasi as $m)
          <div class="tl-item">
            <div class="tl-dot"></div>
            <div class="tl-date">{{ $m->tanggal?->format('Y-m-d') }}</div>
            <div class="tl-title">{{ $m->aset?->nama }}</div>
            <div class="tl-route">
              {{ $m->dariLokasi?->nama ?? '—' }} <i class="bi bi-arrow-right"></i> <span class="dest">{{ $m->keLokasi?->nama ?? '—' }}</span>
            </div>
            <div class="tl-pic"><i class="bi bi-person-fill"></i> {{ $m->pic?->name ?? '—' }}</div>
          </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi Select2 pada filter aset
    $('#filterAset').select2({ width: '100%' });

    // Saat dropdown Select2 diganti, otomatis submit pencarian form
    $('#filterAset').on('change', function() {
        $('#filterForm').submit();
    });
});
</script>
@endpush