@extends('layouts.app')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('breadcrumb','Dashboard')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="ph">
  <div>
    <h1>Selamat datang, {{ auth()->user()->name }} 👋</h1>
    <p>Ringkasan kondisi dan status aset perusahaan hari ini.</p>
  </div>
  <div class="ph-right">
    <a href="{{ route('aset.create') }}" class="btn-brand btn-sm"><i class="bi bi-plus-lg"></i> Tambah Aset</a>
  </div>
</div>

{{-- Stat Cards --}}
<div class="stat-grid">
  <div class="sc">
    <div class="sc-icon si-b"><i class="bi bi-boxes"></i></div>
    <div class="sc-val">{{ $stats['total'] }}</div>
    <div class="sc-lbl">Total Aset</div>
    <div class="sc-foot"><span class="sc-chg up"><i class="bi bi-arrow-up-short"></i>Aktif</span></div>
  </div>
  <div class="sc">
    <div class="sc-icon si-g"><i class="bi bi-check-circle-fill"></i></div>
    <div class="sc-val">{{ $stats['baik'] }}</div>
    <div class="sc-lbl">Kondisi Baik</div>
    <div class="sc-foot"><span class="sc-chg fl">{{ $stats['total'] ? round($stats['baik']/$stats['total']*100) : 0 }}%</span></div>
  </div>
  <div class="sc">
    <div class="sc-icon si-r"><i class="bi bi-exclamation-circle-fill"></i></div>
    <div class="sc-val">{{ $stats['rusak'] }}</div>
    <div class="sc-lbl">Kondisi Rusak</div>
    <div class="sc-foot"><span class="sc-chg dn"><i class="bi bi-exclamation-triangle"></i> Perlu perhatian</span></div>
  </div>
  <div class="sc">
    <div class="sc-icon si-a"><i class="bi bi-question-circle-fill"></i></div>
    <div class="sc-val">{{ $stats['hilang'] }}</div>
    <div class="sc-lbl">Hilang / Missing</div>
    <div class="sc-foot"><span class="sc-chg fl">— Investigasi</span></div>
  </div>
  <div class="sc">
    <div class="sc-icon si-p"><i class="bi bi-tools"></i></div>
    <div class="sc-val">{{ $stats['maintenance'] }}</div>
    <div class="sc-lbl">Maintenance Upcoming</div>
    <div class="sc-foot"><span class="sc-chg" style="color:var(--amber)"><i class="bi bi-clock"></i> Segera</span></div>
  </div>
</div>

{{-- Charts Row --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px">
  <div class="card-sima">
    <div class="card-hd"><div><div class="card-title">Status Aset</div><div class="card-sub">Distribusi kondisi terkini</div></div></div>
    <div class="card-body" style="height:220px;display:flex;align-items:center;justify-content:center">
      <canvas id="chartKondisi" style="max-height:200px"></canvas>
    </div>
  </div>
  <div class="card-sima">
    <div class="card-hd"><div><div class="card-title">Aset per Kategori</div><div class="card-sub">Jumlah aset per kategori</div></div></div>
    <div class="card-body" style="height:220px">
      <canvas id="chartKategori"></canvas>
    </div>
  </div>
</div>

{{-- Recent + Maintenance Row --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
  <div class="card-sima">
    <div class="card-hd">
      <div><div class="card-title">Aset Terbaru</div><div class="card-sub">5 terakhir diregistrasi</div></div>
      <a href="{{ route('aset.index') }}" class="btn-out btn-sm">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Nama</th><th>Kondisi</th><th>Nilai</th></tr></thead>
        <tbody>
          @forelse($recentAset as $a)
          <tr>
            <td><span class="mono" style="font-size:11.5px;color:var(--brand);background:var(--brand-dim);padding:2px 6px;border-radius:4px">{{ $a->kode }}</span></td>
            <td><a href="{{ route('aset.show',$a) }}" style="font-weight:700;color:var(--t1);text-decoration:none">{{ Str::limit($a->nama,28) }}</a></td>
            <td>
              @php $k=$a->kondisi?->kode @endphp
              <span class="bdg {{ $k==='BAIK'?'bdg-good':($k==='RUSAK'?'bdg-damage':'bdg-lost') }}">{{ $a->kondisi?->label }}</span>
            </td>
            <td class="mono" style="font-size:12px">{{ 'Rp '.number_format($a->nilai_perolehan,0,',','.') }}</td>
          </tr>
          @empty
          <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--t3)">Belum ada aset</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card-sima">
    <div class="card-hd">
      <div><div class="card-title">Maintenance Upcoming</div><div class="card-sub">Jadwal mendatang</div></div>
      <a href="{{ route('maintenance.index') }}" class="btn-out btn-sm">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr><th>Aset</th><th>Jenis</th><th>Jadwal</th><th>Estimasi</th></tr></thead>
        <tbody>
          @forelse($maintenanceUpcoming as $m)
          <tr>
            <td><a href="{{ route('maintenance.show',$m) }}" style="font-weight:700;color:var(--t1);text-decoration:none">{{ Str::limit($m->aset?->nama,22) }}</a></td>
            <td style="color:var(--t2);font-size:12.5px">{{ $m->jenis }}</td>
            <td class="mono" style="font-size:11.5px">{{ $m->jadwal?->format('d M Y') }}</td>
            <td class="mono" style="font-size:12px;color:var(--amber)">{{ 'Rp '.number_format($m->estimasi_biaya,0,',','.') }}</td>
          </tr>
          @empty
          <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--t3)">Tidak ada jadwal upcoming</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
Chart.defaults.font.family = "'Plus Jakarta Sans'";
// Chart Kondisi
new Chart(document.getElementById('chartKondisi'), {
  type: 'doughnut',
  data: {
    labels: @json($perKondisi->pluck('label')),
    datasets:[{
      data: @json($perKondisi->pluck('aset_count')),
      backgroundColor:['rgba(56,161,105,.75)','rgba(229,62,62,.75)','rgba(214,158,46,.75)'],
      borderColor:['#38a169','#e53e3e','#d69e2e'],
      borderWidth:2, hoverOffset:8
    }]
  },
  options:{responsive:true,maintainAspectRatio:false,animation:{duration:800,easing:'easeOutQuart'},cutout:'68%',plugins:{legend:{position:'bottom',labels:{color:'#4a5578',font:{size:12,weight:'600'},padding:16,boxWidth:10,borderRadius:3}}}}
});
// Chart Kategori
new Chart(document.getElementById('chartKategori'), {
  type:'bar',
  data:{
    labels: @json($perKategori->pluck('nama')),
    datasets:[{
      data: @json($perKategori->pluck('aset_count')),
      backgroundColor:['rgba(90,103,216,.7)','rgba(56,161,105,.7)','rgba(237,100,166,.7)','rgba(214,158,46,.7)'],
      borderColor:['#5a67d8','#38a169','#ed64a6','#d69e2e'],
      borderWidth:1.5,borderRadius:8,borderSkipped:false,
    }]
  },
  options:{responsive:true,maintainAspectRatio:false,animation:{duration:800,easing:'easeOutQuart',delay:(ctx)=>ctx.dataIndex*80},plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{color:'#8993b0',font:{weight:'600'}}},y:{grid:{color:'rgba(0,0,0,.05)'},ticks:{color:'#8993b0',stepSize:1},beginAtZero:true,border:{display:false}}}}
});
</script>
@endpush
