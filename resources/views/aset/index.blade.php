@extends('layouts.app')
@section('title','Data Aset')
@section('page-title','Data Aset')
@section('breadcrumb','Aset')

@section('content')
<div class="ph">
  <div><h1>Manajemen Aset</h1><p>Kelola inventaris aset perusahaan secara terpusat.</p></div>
  <div class="ph-right">
    <a href="{{ route('aset.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Tambah Aset</a>
  </div>
</div>

{{-- Filter --}}
<div class="card-sima" style="margin-bottom:16px">
  <form method="GET" action="{{ route('aset.index') }}">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;flex-wrap:wrap">
      <div style="display:flex;align-items:center;gap:8px;background:var(--s1);border:1.5px solid var(--b1);border-radius:8px;padding:7px 12px;flex:1;min-width:200px">
        <i class="bi bi-search" style="color:var(--t3);font-size:13px"></i>
        <input type="text" name="search" placeholder="Cari nama, kode..." value="{{ request('search') }}"
               style="background:none;border:none;outline:none;color:var(--t1);font-size:13px;width:100%;font-family:inherit"/>
      </div>
      <select name="kategori" class="form-ctrl-sima" style="width:auto;padding:7px 12px">
        <option value="">Semua Kategori</option>
        @foreach($kategori as $k)
          <option value="{{ $k->id }}" {{ request('kategori')===$k->id?'selected':'' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
      <select name="kondisi" class="form-ctrl-sima" style="width:auto;padding:7px 12px">
        <option value="">Semua Kondisi</option>
        @foreach($kondisi as $k)
          <option value="{{ $k->id }}" {{ request('kondisi')===$k->id?'selected':'' }}>{{ $k->label }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn-brand btn-sm"><i class="bi bi-search"></i> Filter</button>
      @if(request()->hasAny(['search','kategori','kondisi']))
        <a href="{{ route('aset.index') }}" class="btn-out btn-sm">Reset</a>
      @endif
      <span style="margin-left:auto;font-size:12px;color:var(--t3);font-weight:600">{{ $aset->total() }} aset</span>
    </div>
  </form>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Kode</th><th>Nama Aset</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th>PIC</th><th>Nilai Perolehan</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($aset as $a)
        <tr id="aset-row-{{ $a->id }}">
          <td>
            <span class="mono" style="font-size:11.5px;color:var(--brand);background:var(--brand-dim);padding:2px 7px;border-radius:4px">
              {{ $a->kode }}
            </span>
          </td>
          <td>
            <div style="font-weight:700">{{ $a->nama }}</div>
            @if($a->merek)<div style="font-size:11.5px;color:var(--t3)">{{ $a->merek }}</div>@endif
          </td>
          <td>
            <span style="font-size:12px;padding:3px 9px;border-radius:4px;border:1px solid var(--b1);color:var(--t2);background:var(--s1)">
              {{ $a->kategori?->nama }}
            </span>
          </td>
          <td style="color:var(--t2);font-size:12.5px">{{ $a->lokasi?->nama }}</td>
          <td>
            @php $kode = $a->kondisi?->kode @endphp
            <span class="bdg {{ $kode==='BAIK'?'bdg-good':($kode==='RUSAK'?'bdg-damage':'bdg-lost') }}">
              {{ $a->kondisi?->label }}
            </span>
          </td>
          <td style="color:var(--t2);font-size:12.5px">{{ $a->pic?->name ?? '—' }}</td>
          <td class="mono" style="font-size:12px">Rp {{ number_format($a->nilai_perolehan,0,',','.') }}</td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('aset.show',$a) }}" class="btn-out btn-sm btn-ic" title="Detail">
                <i class="bi bi-eye" style="font-size:11px"></i>
              </a>
              <a href="{{ route('aset.edit',$a) }}" class="btn-out btn-sm btn-ic" title="Edit">
                <i class="bi bi-pencil-fill" style="font-size:11px"></i>
              </a>
              <button type="button" class="btn-del btn-sm btn-ic" title="Nonaktifkan"
                onclick="confirmDelete('{{ route('aset.destroy',$a) }}','{{ $a->nama }}')">
                <i class="bi bi-archive" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" style="text-align:center;padding:56px;color:var(--t3)">
            <i class="bi bi-inbox" style="font-size:32px;display:block;margin-bottom:12px;opacity:.4"></i>
            <div style="font-weight:700;font-size:14px;margin-bottom:4px">Tidak ada aset</div>
            <div style="font-size:12px">
              Coba ubah filter atau <a href="{{ route('aset.create') }}" style="color:var(--brand)">tambah aset baru</a>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($aset->hasPages())
  <div class="card-foot">{{ $aset->links() }}</div>
  @endif
</div>
@endsection
