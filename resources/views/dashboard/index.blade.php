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
  {{-- 1. Card Fix: Total Aset --}}
  <div class="sc clickable-card" onclick="openDashboardModal('total', null, 'Total Keseluruhan Aset')" title="Klik untuk melihat detail seluruh aset" style="cursor:pointer; transition: 0.2s;">
    <div class="sc-icon si-b"><i class="bi bi-boxes"></i></div>
    <div class="sc-val">{{ $stats['total'] }}</div>
    <div class="sc-lbl">Total Aset</div>
    <div class="sc-foot"><span class="sc-chg up"><i class="bi bi-arrow-up-short"></i>Aktif</span></div>
  </div>

  {{-- 2. Card Dinamis: Looping dari Master Kondisi --}}
  @foreach($perKondisi as $k)
    @php
      $ui = match($k->kode) {
          'BAIK'   => ['icon'=>'bi-check-circle-fill', 'theme'=>'si-g', 'foot'=>'up', 'text'=>'Optimal'],
          'RUSAK'  => ['icon'=>'bi-exclamation-circle-fill', 'theme'=>'si-r', 'foot'=>'dn', 'text'=>'Perlu Perhatian'],
          'HILANG' => ['icon'=>'bi-question-circle-fill', 'theme'=>'si-a', 'foot'=>'fl', 'text'=>'Investigasi'],
          default  => ['icon'=>'bi-info-circle-fill', 'theme'=>'si-b', 'foot'=>'fl', 'text'=>$k->kode]
      };
      $persen = $stats['total'] > 0 ? round(($k->aset_count / $stats['total']) * 100) : 0;
    @endphp
    <div class="sc clickable-card" onclick="openDashboardModal('kondisi', '{{ $k->id }}', 'Aset dengan Kondisi {{ $k->label }}')" title="Klik untuk melihat detail aset ({{ $k->label }})" style="cursor:pointer; transition: 0.2s;">
      <div class="sc-icon {{ $ui['theme'] }}"><i class="bi {{ $ui['icon'] }}"></i></div>
      <div class="sc-val">{{ $k->aset_count }}</div>
      <div class="sc-lbl">Kondisi {{ $k->label }}</div>
      <div class="sc-foot">
        <span class="sc-chg {{ $ui['foot'] }}">
          {{ $persen }}% <span style="font-weight:500;color:var(--t3);margin-left:4px">{{ $ui['text'] }}</span>
        </span>
      </div>
    </div>
  @endforeach

  {{-- 3. Card Fix: Maintenance --}}
  <div class="sc clickable-card" onclick="openDashboardModal('maintenance', null, 'Jadwal Maintenance Upcoming')" title="Klik untuk melihat detail maintenance" style="cursor:pointer; transition: 0.2s;">
    <div class="sc-icon si-p"><i class="bi bi-tools"></i></div>
    <div class="sc-val">{{ $stats['maintenance'] }}</div>
    <div class="sc-lbl">Maint. Upcoming</div>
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
{{-- Modal Data Dashboard --}}
<div id="dashModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center;">
  <div style="position: relative; width: 90%; max-width: 800px; background: #fff; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); display: flex; flex-direction: column; max-height: 85vh;">
    
    {{-- Modal Header --}}
    <div style="padding: 16px 20px; border-bottom: 1px solid var(--b1); display: flex; justify-content: space-between; align-items: center;">
      <h3 id="dashModalTitle" style="margin: 0; font-size: 16px; color: var(--t1);">Judul Modal</h3>
      <button onclick="closeDashboardModal()" style="background: none; border: none; cursor: pointer; font-size: 20px; color: var(--t3);"><i class="bi bi-x-lg"></i></button>
    </div>

    {{-- Modal Body (Scrollable) --}}
    <div style="padding: 20px; overflow-y: auto; flex-grow: 1; position: relative;">
      
      {{-- Loading Indicator --}}
      <div id="dashModalLoader" style="display: flex; justify-content: center; align-items: center; padding: 40px 0;">
        <i class="bi bi-arrow-repeat" style="font-size: 24px; color: var(--brand); animation: spin 1s linear infinite;"></i>
        <span style="margin-left: 10px; font-weight: 600; color: var(--t2);">Memuat data...</span>
      </div>

      {{-- Area Table --}}
      <div class="tbl-wrap" id="dashModalTableWrap" style="display: none;">
        <table class="tbl" style="margin: 0;">
          <thead id="dashModalThead">
            {{-- Header tabel akan di-generate via JS karena strukturnya beda (Aset vs Maintenance) --}}
          </thead>
          <tbody id="dashModalTbody">
            {{-- Isi tabel di-generate via JS --}}
          </tbody>
        </table>
      </div>
    </div>

    {{-- Modal Footer (Pagination) --}}
    <div style="padding: 12px 20px; border-top: 1px solid var(--b1); display: flex; justify-content: space-between; align-items: center; background: var(--s1); border-radius: 0 0 12px 12px;">
      <div id="dashModalInfo" style="font-size: 12px; color: var(--t3); font-weight: 600;">Menampilkan 0 data</div>
      <div style="display: flex; gap: 8px;">
        <button id="btnPrev" class="btn-out btn-sm" onclick="fetchModalData(currentPage - 1)"><i class="bi bi-chevron-left"></i> Prev</button>
        <button id="btnNext" class="btn-out btn-sm" onclick="fetchModalData(currentPage + 1)">Next <i class="bi bi-chevron-right"></i></button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<style>
  /* Efek Hover untuk Card agar terasa seperti tombol */
  .clickable-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
    border-color: var(--brand);
  }
  @keyframes spin { 100% { transform: rotate(360deg); } }
</style>

<script>
  // State variables untuk menyimpan konteks pagination saat ini
  let currentType = '';
  let currentId = '';
  let currentPage = 1;

  function openDashboardModal(type, id, title) {
    currentType = type;
    currentId = id;
    currentPage = 1;

    $('#dashModalTitle').text(title);
    $('#dashModal').css('display', 'flex').hide().fadeIn(200);
    
    fetchModalData(currentPage);
  }

  function closeDashboardModal() {
    $('#dashModal').fadeOut(200);
  }

  // Tutup modal jika klik background gelap
  $('#dashModal').on('click', function(e) {
    if (e.target.id === 'dashModal') closeDashboardModal();
  });

  function fetchModalData(page) {
    $('#dashModalLoader').show();
    $('#dashModalTableWrap').hide();
    
    $.ajax({
      url: `{{ route('dashboard.modal_data') }}?type=${currentType}&id=${currentId || ''}&page=${page}`,
      type: 'GET',
      success: function(res) {
        currentPage = res.current_page;
        
        // Atur status tombol pagination
        $('#btnPrev').prop('disabled', !res.prev_page_url).css('opacity', res.prev_page_url ? '1' : '0.5');
        $('#btnNext').prop('disabled', !res.next_page_url).css('opacity', res.next_page_url ? '1' : '0.5');
        
        // Atur teks info "Menampilkan 1-10 dari 50 data"
        let from = res.from || 0;
        let to = res.to || 0;
        $('#dashModalInfo').text(`Menampilkan ${from} - ${to} dari ${res.total} data`);

        buildTable(res.data);
        
        $('#dashModalLoader').hide();
        $('#dashModalTableWrap').fadeIn(200);
      },
      error: function() {
        simaToast('error', 'Gagal memuat data!');
        $('#dashModalLoader').hide();
      }
    });
  }

  function buildTable(data) {
    let thead = '';
    let tbody = '';

    if (data.length === 0) {
      $('#dashModalThead').html('<tr><th>Data Kosong</th></tr>');
      $('#dashModalTbody').html('<tr><td style="text-align:center; padding: 30px; color: var(--t3);">Tidak ada data yang ditemukan.</td></tr>');
      return;
    }

    // Jika yang diklik adalah card Aset (Total / Kondisi)
    if (currentType === 'total' || currentType === 'kondisi') {
      thead = `<tr><th style="width:60px;text-align:center;">Foto</th><th>Aset</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th></tr>`;
      
      data.forEach(item => {
        // Logika Gambar (Jika ada gambar atau kosong)
        let imgHtml = item.foto 
          ? `<img src="${item.foto}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--b1);">`
          : `<div style="width: 40px; height: 40px; background: var(--s1); border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--b1); margin: 0 auto;"><i class="bi bi-image" style="color:var(--t3); font-size:12px;"></i></div>`;

        // Logika Warna Badge Kondisi
        let badgeClass = 'bdg-good'; // Default Baik
        if (item.kondisi_kode === 'RUSAK') badgeClass = 'bdg-damage';
        if (item.kondisi_kode === 'HILANG') badgeClass = 'bdg-lost';

        tbody += `
          <tr>
            <td style="text-align:center;">${imgHtml}</td>
            <td>
              <div class="mono" style="font-size:11px;color:var(--brand);margin-bottom:2px;">${item.kode}</div>
              <div style="font-weight:700;color:var(--t1);font-size:13px;">${item.nama}</div>
            </td>
            <td style="font-size:12px;color:var(--t2);">${item.kategori}</td>
            <td style="font-size:12px;color:var(--t2);">${item.lokasi}</td>
            <td><span class="bdg ${badgeClass}" style="font-size:10px;">${item.kondisi}</span></td>
          </tr>
        `;
      });
    } 
    // Jika yang diklik adalah card Maintenance
    else if (currentType === 'maintenance') {
      thead = `<tr><th>Aset</th><th>Jenis Maintenance</th><th>Jadwal</th><th>Estimasi Biaya</th></tr>`;
      
      data.forEach(item => {
        tbody += `
          <tr>
            <td>
              <div class="mono" style="font-size:11px;color:var(--brand);margin-bottom:2px;">${item.aset_kode}</div>
              <div style="font-weight:700;color:var(--t1);font-size:13px;">${item.aset_nama}</div>
            </td>
            <td style="font-size:12.5px;color:var(--t2);">${item.jenis}</td>
            <td class="mono" style="font-size:12px;">${item.jadwal}</td>
            <td class="mono" style="font-size:12px;color:var(--amber);font-weight:600;">${item.estimasi}</td>
          </tr>
        `;
      });
    }

    $('#dashModalThead').html(thead);
    $('#dashModalTbody').html(tbody);
  }

Chart.defaults.font.family = "'Plus Jakarta Sans'";
// Chart Kondisi
new Chart(document.getElementById('chartKondisi'), {
  type: 'doughnut',
  data: {
    labels: @json($perKondisi->pluck('label')),
    datasets:[{
      data: @json($perKondisi->pluck('aset_count')),
      backgroundColor:[
        'rgba(56,161,105,.75)', 'rgba(229,62,62,.75)', 'rgba(214,158,46,.75)', 
        'rgba(90,103,216,.75)', 'rgba(237,100,166,.75)', 'rgba(128,90,213,.75)'
      ],
      borderColor:['#38a169', '#e53e3e', '#d69e2e', '#5a67d8', '#ed64a6', '#805ad5'],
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
