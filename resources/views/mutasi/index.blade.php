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

{{-- Filter --}}
<div class="card-sima" style="margin-bottom:16px">
  <form method="GET" id="filterForm">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;flex-wrap:wrap">
      <select name="aset_id" class="form-ctrl-sima" style="width:auto;padding:7px 12px" onchange="this.form.submit()">
        <option value="">Semua Aset</option>
        @foreach($asetList as $a)
          <option value="{{ $a->id }}" {{ request('aset_id')===$a->id?'selected':'' }}>{{ $a->nama }}</option>
        @endforeach
      </select>
      @if(request('aset_id'))
        <a href="{{ route('mutasi.index') }}" class="btn-out btn-sm">Reset</a>
      @endif
      <span style="margin-left:auto;font-size:12px;color:var(--t3);font-weight:600">{{ $mutasi->total() }} catatan</span>
    </div>
  </form>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Aset</th><th>Jenis</th><th>Dari</th><th>Ke</th><th>Tanggal</th><th>PIC</th><th>Aksi</th></tr>
      </thead>
      <tbody id="mutasiTableBody">
        @forelse($mutasi as $m)
        <tr id="row-{{ $m->id }}">
          <td>
            <div style="font-weight:700">{{ $m->aset?->nama }}</div>
            <div style="font-size:11.5px;color:var(--t3)">{{ $m->aset?->kode }}</div>
          </td>
          <td>
            <span class="bdg bdg-upcoming">{{ ucfirst(str_replace('_',' ',$m->jenis_mutasi)) }}</span>
          </td>
          <td style="color:var(--t3);font-size:12.5px">{{ $m->dariLokasi?->nama }}</td>
          <td style="color:var(--brand);font-weight:700;font-size:12.5px">{{ $m->keLokasi?->nama }}</td>
          <td class="mono" style="font-size:11.5px">{{ $m->tanggal?->format('d M Y') }}</td>
          <td style="color:var(--t2);font-size:12.5px">{{ $m->pic?->name ?? '—' }}</td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('mutasi.show',$m) }}" class="btn-out btn-sm btn-ic" title="Detail">
                <i class="bi bi-eye" style="font-size:11px"></i>
              </a>
              <button type="button" class="btn-del btn-sm btn-ic" title="Hapus"
                onclick="confirmDelete('{{ route('mutasi.destroy',$m) }}','mutasi {{ $m->aset?->nama }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:56px;color:var(--t3)">
          <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:12px;opacity:.4"></i>
          <div style="font-weight:700;font-size:14px;margin-bottom:4px">Belum ada mutasi</div>
          <a href="{{ route('mutasi.create') }}" style="color:var(--brand)">Catat mutasi pertama</a>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($mutasi->hasPages())
  <div class="card-foot">{{ $mutasi->links() }}</div>
  @endif
</div>
@endsection
