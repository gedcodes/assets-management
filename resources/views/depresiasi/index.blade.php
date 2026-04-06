@extends('layouts.app')
@section('title','Depresiasi')
@section('page-title','Depresiasi Aset')
@section('breadcrumb','Depresiasi')

@section('content')
<div class="ph">
  <div><h1>Depresiasi Aset</h1><p>Analisis penurunan nilai aset berdasarkan metode yang ditetapkan.</p></div>
</div>

{{-- Filter --}}
<div class="card-sima" style="margin-bottom:16px">
  <form method="GET">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;flex-wrap:wrap">
      <div style="display:flex;align-items:center;gap:8px;background:var(--s1);border:1.5px solid var(--b1);border-radius:8px;padding:7px 12px;flex:1;min-width:200px">
        <i class="bi bi-search" style="color:var(--t3);font-size:13px"></i>
        <input type="text" name="search" placeholder="Cari nama atau kode aset..." value="{{ request('search') }}"
               style="background:none;border:none;outline:none;color:var(--t1);font-size:13px;width:100%;font-family:inherit"/>
      </div>
      <select name="kategori" class="form-ctrl-sima" style="width:auto;padding:7px 12px" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach($kategoriList as $k)
          <option value="{{ $k->id }}" {{ request('kategori')===$k->id?'selected':'' }}>{{ $k->nama }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn-brand btn-sm"><i class="bi bi-search"></i> Cari</button>
      @if(request()->hasAny(['search','kategori']))
        <a href="{{ route('depresiasi.index') }}" class="btn-out btn-sm">Reset</a>
      @endif
    </div>
  </form>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Aset</th><th>Kategori</th><th>Metode</th><th>Nilai Perolehan</th><th>Nilai Buku</th><th>Thn. Pengadaan</th><th>Umur</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($aset as $a)
        @php $deprLast = $a->depresiasi->last(); @endphp
        <tr>
          <td>
            <div style="font-weight:700">{{ $a->nama }}</div>
            <div style="font-size:11px;color:var(--t3)">{{ $a->kode }}</div>
          </td>
          <td><span style="font-size:12px;padding:2px 8px;border-radius:4px;border:1px solid var(--b1);color:var(--t2);background:var(--s1)">{{ $a->kategori?->nama }}</span></td>
          <td>
            @if($a->kategori?->metode_depresiasi === 'garis_lurus')
              <span class="bdg bdg-done">Garis Lurus</span>
            @else
              <span class="bdg bdg-upcoming">Saldo Menurun</span>
            @endif
          </td>
          <td class="mono" style="font-size:12px">Rp {{ number_format($a->nilai_perolehan,0,',','.') }}</td>
          <td class="mono" style="font-size:12px;color:var(--green);font-weight:700">
            Rp {{ number_format($deprLast?->nilai_buku ?? $a->nilai_perolehan,0,',','.') }}
          </td>
          <td style="text-align:center">{{ $a->tanggal_perolehan?->year }}</td>
          <td style="text-align:center">{{ $a->umur_manfaat }} thn</td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('depresiasi.show',$a) }}" class="btn-out btn-sm btn-ic" title="Detail">
                <i class="bi bi-eye" style="font-size:11px"></i>
              </a>
              <button type="button" class="btn-brand btn-sm btn-ic" title="Hitung Ulang" onclick="hitungDepresiasi('{{ $a->id }}','{{ $a->nama }}')">
                <i class="bi bi-calculator" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;padding:48px;color:var(--t3)">Belum ada data depresiasi</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($aset->hasPages())
  <div class="card-foot">{{ $aset->links() }}</div>
  @endif
</div>
@endsection

@push('scripts')
<script>
function hitungDepresiasi(asetId, nama) {
  Swal.fire({
    title: 'Hitung Ulang Depresiasi?',
    html: `Kalkulasi depresiasi untuk <strong>${nama}</strong> akan dijalankan ulang.`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: '<i class="bi bi-calculator"></i> Hitung',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#5a67d8',
  }).then(r => {
    if (!r.isConfirmed) return;
    $.ajax({
      url: `/depresiasi/${asetId}/hitung`, type: 'POST',
      success: (res) => { simaToast('success', res.message); location.reload(); },
      error:   ()    => simaToast('error', 'Gagal menghitung depresiasi')
    });
  });
}
</script>
@endpush
