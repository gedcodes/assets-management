@extends('layouts.app')
@section('title', $aset->nama)
@section('page-title', $aset->nama)
@section('breadcrumb', 'Aset › Detail')

@section('content')
{{-- Header --}}
<div class="ph">
  <div>
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
      <span class="mono" style="font-size:13px;color:var(--brand);background:var(--brand-dim);padding:3px 10px;border-radius:6px">{{ $aset->kode }}</span>
      @php $kode = $aset->kondisi?->kode @endphp
      <span class="bdg {{ $kode==='BAIK'?'bdg-good':($kode==='RUSAK'?'bdg-damage':'bdg-lost') }}">{{ $aset->kondisi?->label }}</span>
    </div>
    <h1>{{ $aset->nama }}</h1>
    <p>{{ $aset->kategori?->nama }} &middot; {{ $aset->lokasi?->nama }}</p>
  </div>
  <div class="ph-right">
    <a href="{{ route('aset.edit',$aset) }}" class="btn-out btn-sm"><i class="bi bi-pencil-fill"></i> Edit</a>
    <a href="{{ route('depresiasi.show',$aset) }}" class="btn-brand btn-sm"><i class="bi bi-graph-down-arrow"></i> Depresiasi</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px">
  <div class="card-sima">
    <div class="card-body" style="padding:18px">
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--t3);margin-bottom:6px">Nilai Perolehan</div>
      <div class="mono" style="font-size:20px;font-weight:800;color:var(--t1)">Rp {{ number_format($aset->nilai_perolehan,0,',','.') }}</div>
      <div style="font-size:11.5px;color:var(--t3);margin-top:4px">{{ $aset->tanggal_perolehan?->format('d M Y') }}</div>
    </div>
  </div>
  <div class="card-sima">
    <div class="card-body" style="padding:18px">
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--t3);margin-bottom:6px">Nilai Buku Saat Ini</div>
      <div class="mono" style="font-size:20px;font-weight:800;color:var(--green)">Rp {{ number_format($aset->nilai_buku,0,',','.') }}</div>
      <div style="font-size:11.5px;color:var(--t3);margin-top:4px">{{ $aset->kategori?->metode_label }}</div>
    </div>
  </div>
  <div class="card-sima">
    <div class="card-body" style="padding:18px">
      <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--t3);margin-bottom:6px">Umur Manfaat</div>
      <div class="mono" style="font-size:20px;font-weight:800;color:var(--t1)">{{ $aset->umur_manfaat }} Tahun</div>
      <div style="font-size:11.5px;color:var(--t3);margin-top:4px">PIC: {{ $aset->pic?->name ?? '—' }}</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:18px">
  {{-- Detail --}}
  <div>
    {{-- Informasi --}}
    <div class="card-sima" style="margin-bottom:16px">
      <div class="card-hd"><div class="card-title">Informasi Aset</div></div>
      <div class="card-body">
        <table style="width:100%;font-size:13.5px;border-collapse:collapse">
          @php $rows = [
            ['Kode','mono',$aset->kode],['Nama',$aset->nama],['Kategori',$aset->kategori?->nama],
            ['Lokasi',$aset->lokasi?->alamat_lengkap],['Merek',$aset->merek??'—'],['Nomor Seri',$aset->nomor_seri??'—'],
            ['Spesifikasi',$aset->spesifikasi??'—'],
          ] @endphp
          @foreach($rows as $r)
          <tr style="border-bottom:1px solid var(--b1)">
            <td style="padding:10px 0;color:var(--t3);font-weight:600;width:40%">{{ $r[0] }}</td>
            <td style="padding:10px 0;{{ ($r[1]??'')=='mono'?'font-family:JetBrains Mono,monospace;font-size:12px;color:var(--brand)':'' }}">{{ count($r)===3?$r[2]:$r[1] }}</td>
          </tr>
          @endforeach
        </table>
      </div>
    </div>

    {{-- Mutasi terkini --}}
    <div class="card-sima" style="margin-bottom:16px">
      <div class="card-hd">
        <div><div class="card-title">Riwayat Mutasi</div></div>
        <a href="{{ route('mutasi.create') }}?aset_id={{ $aset->id }}" class="btn-out btn-sm"><i class="bi bi-plus"></i> Catat Mutasi</a>
      </div>
      @if($aset->mutasi->isEmpty())
        <div style="padding:32px;text-align:center;color:var(--t3)">Belum ada riwayat mutasi</div>
      @else
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Tanggal</th><th>Dari</th><th>Ke</th><th>PIC</th></tr></thead>
          <tbody>
            @foreach($aset->mutasi->take(5) as $m)
            <tr>
              <td class="mono" style="font-size:11.5px">{{ $m->tanggal?->format('d M Y') }}</td>
              <td style="color:var(--t3);font-size:12.5px">{{ $m->dariLokasi?->nama }}</td>
              <td style="color:var(--brand);font-weight:700;font-size:12.5px">{{ $m->keLokasi?->nama }}</td>
              <td style="color:var(--t2);font-size:12.5px">{{ $m->pic?->name ?? '—' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div>

    {{-- Maintenance --}}
    <div class="card-sima">
      <div class="card-hd">
        <div><div class="card-title">Riwayat Maintenance</div></div>
        <a href="{{ route('maintenance.create') }}?aset_id={{ $aset->id }}" class="btn-out btn-sm"><i class="bi bi-plus"></i> Jadwalkan</a>
      </div>
      @if($aset->maintenance->isEmpty())
        <div style="padding:32px;text-align:center;color:var(--t3)">Belum ada riwayat maintenance</div>
      @else
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Jadwal</th><th>Jenis</th><th>Status</th><th>Estimasi</th></tr></thead>
          <tbody>
            @foreach($aset->maintenance->take(5) as $m)
            @php $sc=['Upcoming'=>'bdg-upcoming','Selesai'=>'bdg-done','Dalam Proses'=>'bdg-progress','Dibatalkan'=>'bdg-cancelled'][$m->status]??'bdg-upcoming' @endphp
            <tr>
              <td class="mono" style="font-size:11.5px">{{ $m->jadwal?->format('d M Y') }}</td>
              <td style="color:var(--t2);font-size:12.5px">{{ $m->jenis }}</td>
              <td><span class="bdg {{ $sc }}">{{ $m->status }}</span></td>
              <td class="mono" style="font-size:12px">{{ 'Rp '.number_format($m->estimasi_biaya,0,',','.') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @endif
    </div>
  </div>

  {{-- Sidebar --}}
  <div>
    <div class="card-sima" style="margin-bottom:16px">
      <div class="card-hd"><div class="card-title">Tabel Depresiasi</div></div>
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Thn</th><th>Nilai Buku</th></tr></thead>
          <tbody>
            @forelse($aset->depresiasi as $d)
            <tr>
              <td class="mono" style="font-size:12px">{{ $d->tahun }}</td>
              <td class="mono" style="font-size:12px;color:var(--green)">Rp {{ number_format($d->nilai_buku,0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="2" style="text-align:center;padding:20px;color:var(--t3);font-size:12px">Belum dihitung</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-foot">
        <form method="POST" action="{{ route('depresiasi.hitung',$aset) }}">
          @csrf
          <button type="submit" class="btn-brand btn-sm" style="width:100%;justify-content:center">
            <i class="bi bi-calculator"></i> Hitung Ulang
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
