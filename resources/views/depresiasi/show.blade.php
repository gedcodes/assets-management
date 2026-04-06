@extends('layouts.app')
@section('title','Detail Depresiasi')
@section('page-title','Detail Depresiasi')
@section('breadcrumb','Depresiasi › Detail')
@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="ph">
  <div><h1>{{ $aset->nama }}</h1><p>{{ $aset->kategori?->metode_label }} · Tarif {{ $aset->kategori?->tarif_depresiasi }}%</p></div>
  <div class="ph-right">
    <button type="button" class="btn-brand btn-sm" onclick="hitungUlang()"><i class="bi bi-calculator"></i> Hitung Ulang</button>
    <a href="{{ route('depresiasi.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px">
  <div class="sc"><div class="sc-icon si-b"><i class="bi bi-currency-dollar"></i></div><div class="sc-val mono" style="font-size:18px">Rp {{ number_format($aset->nilai_perolehan,0,',','.') }}</div><div class="sc-lbl">Nilai Perolehan</div></div>
  <div class="sc"><div class="sc-icon si-g"><i class="bi bi-graph-up"></i></div><div class="sc-val mono" style="font-size:18px;color:var(--green)">Rp {{ number_format($aset->nilai_buku,0,',','.') }}</div><div class="sc-lbl">Nilai Buku Sekarang</div></div>
  <div class="sc"><div class="sc-icon si-r"><i class="bi bi-arrow-down-circle-fill"></i></div><div class="sc-val mono" style="font-size:18px;color:var(--red)">Rp {{ number_format($aset->nilai_perolehan - $aset->nilai_buku,0,',','.') }}</div><div class="sc-lbl">Total Terdepresiasi</div></div>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:18px">
  <div>
    <div class="card-sima" style="margin-bottom:16px">
      <div class="card-hd"><div><div class="card-title">Proyeksi Nilai Buku</div><div class="card-sub">Grafik penurunan per tahun</div></div></div>
      <div class="card-body" style="height:280px"><canvas id="chartDepr"></canvas></div>
    </div>
    <div class="card-sima">
      <div class="card-hd"><div class="card-title">Tabel Depresiasi Per Tahun</div></div>
      <div class="tbl-wrap">
        <table class="tbl">
          <thead><tr><th>Tahun</th><th>Beban</th><th>Akumulasi</th><th>Nilai Buku</th></tr></thead>
          <tbody>
            @forelse($aset->depresiasi as $d)
            <tr>
              <td class="mono" style="font-size:12px">{{ $d->tahun }}</td>
              <td class="mono" style="font-size:12px;color:var(--red)">Rp {{ number_format($d->beban_depresiasi,0,',','.') }}</td>
              <td class="mono" style="font-size:12px;color:var(--amber)">Rp {{ number_format($d->akumulasi_depresiasi,0,',','.') }}</td>
              <td class="mono" style="font-size:12px;color:var(--green);font-weight:700">Rp {{ number_format($d->nilai_buku,0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--t3)">Belum ada data — klik Hitung Ulang</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card-sima">
    <div class="card-hd"><div class="card-title">Info Aset</div></div>
    <div class="card-body">
      <table style="width:100%;font-size:13px;border-collapse:collapse">
        @php $rows=[
          ['Kode',$aset->kode],['Kategori',$aset->kategori?->nama],
          ['Metode',$aset->kategori?->metode_label],
          ['Tarif',$aset->kategori?->tarif_depresiasi.'%'],
          ['Tgl. Perolehan',$aset->tanggal_perolehan?->format('d M Y')],
          ['Umur Manfaat',$aset->umur_manfaat.' tahun'],
          ['Nilai Sisa','Rp '.number_format($aset->nilai_sisa,0,',','.')],
        ]; @endphp
        @foreach($rows as [$l,$v])
        <tr style="border-bottom:1px solid var(--b1)">
          <td style="padding:9px 0;color:var(--t3);font-weight:600;font-size:12px">{{ $l }}</td>
          <td style="padding:9px 0;font-size:12.5px">{{ $v }}</td>
        </tr>
        @endforeach
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const labels = @json($aset->depresiasi->pluck('tahun'));
const values = @json($aset->depresiasi->pluck('nilai_buku'));
const nilaiAwal = {{ $aset->nilai_perolehan }};

if (labels.length) {
  const ctx = document.getElementById('chartDepr').getContext('2d');
  const grad = ctx.createLinearGradient(0,0,0,280);
  grad.addColorStop(0,'rgba(56,161,105,.2)');
  grad.addColorStop(1,'rgba(56,161,105,.02)');
  new Chart(ctx,{
    type:'line',
    data:{
      labels:['Awal',...labels],
      datasets:[{
        label:'Nilai Buku (Rp)',
        data:[nilaiAwal,...values],
        borderColor:'#38a169',backgroundColor:grad,
        borderWidth:2.5,fill:true,tension:.3,
        pointRadius:4,pointBackgroundColor:'#38a169',pointBorderColor:'#fff',pointBorderWidth:2,
      }]
    },
    options:{
      responsive:true,maintainAspectRatio:false,
      plugins:{legend:{display:false}},
      scales:{
        x:{grid:{display:false},ticks:{color:'#8993b0'}},
        y:{grid:{color:'rgba(0,0,0,.05)'},ticks:{color:'#8993b0',callback:v=>'Rp '+(v/1e6).toFixed(0)+'jt'},border:{display:false}}
      }
    }
  });
}

function hitungUlang() {
  Swal.fire({ title:'Hitung Ulang?', text:'Kalkulasi depresiasi akan dijalankan ulang.', icon:'question',
    showCancelButton:true, confirmButtonText:'Hitung', cancelButtonText:'Batal', confirmButtonColor:'#5a67d8'
  }).then(r => {
    if(!r.isConfirmed) return;
    $.ajax({
      url: '{{ route('depresiasi.hitung',$aset) }}', type:'POST',
      success:(res)=>{ simaToast('success',res.message); location.reload(); },
      error:()=>simaToast('error','Gagal menghitung')
    });
  });
}
</script>
@endpush
