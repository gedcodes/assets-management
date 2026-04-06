{{-- resources/views/master/kategori/index.blade.php --}}
@extends('layouts.app')
@section('title','Master Kategori Aset')
@section('page-title','Master Kategori')
@section('breadcrumb','Master Data › Kategori Aset')

@section('content')
<div class="ph">
  <div><h1>Kategori Aset</h1><p>Kelola kategori aset beserta metode dan tarif depresiasi.</p></div>
  <div class="ph-right">
    <a href="{{ route('master.kategori.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
  </div>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr>
          <th>Kode</th><th>Nama Kategori</th><th>Metode Depresiasi</th>
          <th>Tarif</th><th>Jumlah Aset</th><th>Keterangan</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($kategori as $k)
        <tr>
          <td><span class="mono" style="font-size:11.5px;background:var(--brand-dim);color:var(--brand);padding:2px 7px;border-radius:4px">{{ $k->kode }}</span></td>
          <td style="font-weight:700">{{ $k->nama }}</td>
          <td>
            @if($k->metode_depresiasi === 'garis_lurus')
              <span class="bdg bdg-done"><i class="bi bi-dash-lg" style="font-size:8px"></i> Garis Lurus</span>
            @else
              <span class="bdg bdg-upcoming"><i class="bi bi-arrow-down-short" style="font-size:10px"></i> Saldo Menurun</span>
            @endif
          </td>
          <td class="mono" style="font-weight:700;color:var(--amber)">{{ $k->tarif_depresiasi }}%</td>
          <td style="text-align:center">
            <span class="bdg bdg-good">{{ $k->aset_count }} aset</span>
          </td>
          <td style="color:var(--t3);font-size:12.5px">{{ $k->keterangan ?? '—' }}</td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('master.kategori.edit',$k) }}" class="btn-out btn-sm btn-ic" title="Edit"><i class="bi bi-pencil-fill" style="font-size:11px"></i></a>
              <form method="POST" action="{{ route('master.kategori.destroy',$k) }}" onsubmit="return confirm('Hapus kategori {{ $k->nama }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-del btn-sm btn-ic" title="Hapus"><i class="bi bi-trash3" style="font-size:11px"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:48px;color:var(--t3)"><i class="bi bi-tags" style="font-size:28px;display:block;margin-bottom:10px;opacity:.4"></i>Belum ada kategori</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($kategori->hasPages())
  <div class="card-foot">{{ $kategori->links() }}</div>
  @endif
</div>
@endsection
