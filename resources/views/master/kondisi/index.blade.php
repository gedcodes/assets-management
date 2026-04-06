@extends('layouts.app')
@section('title','Master Kondisi')
@section('page-title','Master Kondisi Aset')
@section('breadcrumb','Master Data › Kondisi Aset')

@section('content')
<div class="ph">
  <div><h1>Master Kondisi Aset</h1><p>Kelola label kondisi yang digunakan pada aset.</p></div>
  <div class="ph-right">
    <a href="{{ route('master.kondisi.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Tambah Kondisi</a>
  </div>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Kode</th><th>Label</th><th>Warna</th><th>Preview</th><th>Urutan</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($kondisi as $k)
        <tr>
          <td><span class="mono" style="font-size:11.5px;color:var(--brand);background:var(--brand-dim);padding:2px 7px;border-radius:4px">{{ $k->kode }}</span></td>
          <td style="font-weight:700">{{ $k->label }}</td>
          <td style="color:var(--t2);font-size:12.5px">{{ $k->warna }}</td>
          <td>
            @php $cls = match($k->kode){'BAIK'=>'bdg-good','RUSAK'=>'bdg-damage','HILANG'=>'bdg-lost',default=>'bdg-upcoming'} @endphp
            <span class="bdg {{ $cls }}">{{ $k->label }}</span>
          </td>
          <td style="text-align:center">{{ $k->urutan }}</td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('master.kondisi.edit',$k) }}" class="btn-out btn-sm btn-ic"><i class="bi bi-pencil-fill" style="font-size:11px"></i></a>
              <button type="button" class="btn-del btn-sm btn-ic"
                onclick="confirmDelete('{{ route('master.kondisi.destroy',$k) }}','kondisi {{ $k->label }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:48px;color:var(--t3)">Belum ada data kondisi</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
