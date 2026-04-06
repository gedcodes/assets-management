@extends('layouts.app')
@section('title','Master Lokasi')
@section('page-title','Master Lokasi')
@section('breadcrumb','Master Data › Lokasi')

@section('content')
<div class="ph">
  <div><h1>Master Lokasi</h1><p>Kelola data lokasi penyimpanan aset.</p></div>
  <div class="ph-right">
    <a href="{{ route('master.lokasi.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Tambah Lokasi</a>
  </div>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Kode</th><th>Nama Lokasi</th><th>Gedung</th><th>Lantai</th><th>Ruangan</th><th>Aset</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($lokasi as $l)
        <tr>
          <td><span class="mono" style="font-size:11.5px;color:var(--brand);background:var(--brand-dim);padding:2px 7px;border-radius:4px">{{ $l->kode }}</span></td>
          <td style="font-weight:700">{{ $l->nama }}</td>
          <td style="color:var(--t2)">{{ $l->gedung ?? '—' }}</td>
          <td style="color:var(--t2)">{{ $l->lantai ?? '—' }}</td>
          <td style="color:var(--t2)">{{ $l->ruangan ?? '—' }}</td>
          <td><span class="bdg bdg-good">{{ $l->aset_count }} aset</span></td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('master.lokasi.edit',$l) }}" class="btn-out btn-sm btn-ic"><i class="bi bi-pencil-fill" style="font-size:11px"></i></a>
              <button type="button" class="btn-del btn-sm btn-ic"
                onclick="confirmDelete('{{ route('master.lokasi.destroy',$l) }}','lokasi {{ $l->nama }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:48px;color:var(--t3)">
          <i class="bi bi-geo-alt" style="font-size:28px;display:block;margin-bottom:10px;opacity:.4"></i>
          Belum ada lokasi — <a href="{{ route('master.lokasi.create') }}" style="color:var(--brand)">Tambah sekarang</a>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($lokasi->hasPages())
  <div class="card-foot">{{ $lokasi->links() }}</div>
  @endif
</div>
@endsection
