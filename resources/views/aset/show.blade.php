@extends('layouts.app')
@section('title', 'Detail Aset - ' . $aset->kode)
@section('page-title', 'Detail Aset')
@section('breadcrumb', 'Aset › Detail')

@section('content')
<div style="max-width:900px">
  <div class="ph">
    <div>
      <h1>Detail Aset</h1>
      <p>Informasi lengkap mengenai aset: <strong>{{ $aset->nama }}</strong></p>
    </div>
    <div class="ph-right">
      <a href="{{ route('aset.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
      <a href="{{ route('aset.qr', $aset) }}" class="btn-out btn-sm"><i class="bi bi-qr-code"></i> Cetak QR</a>
      <a href="{{ route('aset.edit', $aset) }}" class="btn-brand btn-sm"><i class="bi bi-pencil-fill"></i> Edit Aset</a>
    </div>
  </div>

  {{-- Identitas & Spesifikasi --}}
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Identitas Aset</div></div>
    <div class="card-body">
      <div style="display:flex; flex-direction: row; gap: 24px; align-items: flex-start; flex-wrap: wrap;">
        
        {{-- Bagian Kiri: Foto Aset --}}
        <div style="flex-shrink: 0; width: 160px;">
          @if($aset->foto)
            <div class="img-preview-container" 
                 title="Klik untuk melihat gambar" 
                 onclick="showImagePopup('{{ asset('images/' . $aset->foto) }}', '{{ $aset->nama }}')"
                 style="position: relative; display: block; cursor: pointer;">
              <img src="{{ asset('images/' . $aset->foto) }}" alt="Foto Aset" 
                   style="width: 160px; height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid var(--b1);">
              
              {{-- Overlay icon zoom --}}
              <div class="img-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); border-radius: 8px; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s;">
                <i class="bi bi-zoom-in" style="color: #fff; font-size: 24px;"></i>
              </div>
            </div>
          @else
            <div style="width: 160px; height: 160px; background: var(--s1); border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--b1); flex-direction: column;" title="Tidak ada gambar">
              <i class="bi bi-image" style="color:var(--t3); font-size:24px; margin-bottom: 8px;"></i>
              <span style="font-size:11px; color:var(--t3); text-align:center; line-height:1.2;">Tidak ada<br>gambar</span>
            </div>
          @endif
        </div>

        {{-- Bagian Kanan: Detail Informasi --}}
        <div style="flex-grow: 1; min-width: 300px;">
          <div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;margin-bottom:16px">
            <div>
              <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Kode Aset</div>
              <div class="mono" style="font-size:15px;font-weight:800;color:var(--brand);background:var(--brand-dim);display:inline-block;padding:4px 10px;border-radius:6px">{{ $aset->kode }}</div>
            </div>
            <div>
              <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Nama Aset</div>
              <div style="font-size:15px;font-weight:700;color:var(--t1)">{{ $aset->nama }}</div>
            </div>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:16px;padding-top:16px;border-top:1px solid var(--b1)">
            <div>
              <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Merek / Vendor</div>
              <div style="font-size:13.5px;color:var(--t1)">{{ $aset->merek ?: '—' }}</div>
            </div>
            <div>
              <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Nomor Seri</div>
              <div style="font-size:13.5px;color:var(--t1)" class="mono">{{ $aset->nomor_seri ?: '—' }}</div>
            </div>
          </div>
          <div style="padding-top:16px;border-top:1px solid var(--b1)">
            <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Deskripsi / Spesifikasi</div>
            <div style="font-size:13.5px;color:var(--t1);line-height:1.6">{{ $aset->deskripsi ?: 'Tidak ada deskripsi.' }}</div>
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- Klasifikasi & Lokasi --}}
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px">
    <div class="card-sima">
      <div class="card-hd"><div class="card-title">Klasifikasi & Penempatan</div></div>
      <div class="card-body">
        <div style="margin-bottom:16px">
          <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Kategori</div>
          <div style="font-size:13.5px;color:var(--t1)">{{ $aset->kategori?->nama ?? '—' }}</div>
        </div>
        <div style="margin-bottom:16px">
          <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Lokasi Saat Ini</div>
          <div style="font-size:13.5px;color:var(--t1)"><i class="bi bi-geo-alt-fill me-1" style="color:var(--brand)"></i> {{ $aset->lokasi?->nama ?? '—' }}</div>
        </div>
        <div style="margin-bottom:16px">
          <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Kondisi</div>
          @php $kode = $aset->kondisi?->kode @endphp
          <span class="bdg {{ $kode==='BAIK'?'bdg-good':($kode==='RUSAK'?'bdg-damage':'bdg-lost') }}">
            {{ $aset->kondisi?->label ?? '—' }}
          </span>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Penanggung Jawab (PIC)</div>
          <div style="font-size:13.5px;color:var(--t1)"><i class="bi bi-person-fill me-1" style="color:var(--t3)"></i> {{ $aset->pic?->name ?? 'Belum ada PIC' }}</div>
        </div>
      </div>
    </div>

    {{-- Nilai Finansial --}}
    <div class="card-sima">
      <div class="card-hd"><div class="card-title">Nilai Finansial & Depresiasi</div></div>
      <div class="card-body">
        <div style="margin-bottom:16px">
          <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Nilai Perolehan</div>
          <div class="mono" style="font-size:16px;font-weight:700;color:var(--green)">Rp {{ number_format($aset->nilai_perolehan, 0, ',', '.') }}</div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
          <div>
            <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Tanggal Perolehan</div>
            <div style="font-size:13.5px;color:var(--t1)">{{ $aset->tanggal_perolehan?->format('d M Y') ?? '—' }}</div>
          </div>
          <div>
            <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Umur Manfaat</div>
            <div style="font-size:13.5px;color:var(--t1)">{{ $aset->umur_manfaat }} Tahun</div>
          </div>
        </div>
        <div style="margin-bottom:16px">
          <div style="font-size:11px;font-weight:700;color:var(--t3);text-transform:uppercase;margin-bottom:4px">Nilai Sisa (Residu)</div>
          <div class="mono" style="font-size:13.5px;color:var(--t1)">Rp {{ number_format($aset->nilai_sisa ?? 0, 0, ',', '.') }}</div>
        </div>
      </div>
    </div>
  </div>

</div>
{{-- Modal Popup Gambar --}}
  <div id="imageModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.75); backdrop-filter: blur(4px); align-items: center; justify-content: center;">
    <div style="position: relative; max-width: 90%; max-height: 90%; background: #fff; padding: 12px; border-radius: 12px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.5); animation: zoomIn 0.2s ease-out;">
      <button onclick="closeImagePopup()" style="position: absolute; top: -15px; right: -15px; background: var(--red, #dc3545); color: #fff; border: none; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.3); transition: 0.2s;">
        <i class="bi bi-x-lg"></i>
      </button>
      <img id="popupImage" src="" style="max-width: 100%; max-height: 75vh; border-radius: 6px; display: block; margin: 0 auto;">
      <div id="popupTitle" style="margin-top: 12px; font-weight: 700; color: var(--t1); font-size: 15px;"></div>
    </div>
  </div>
  @push('scripts')
<style>
  /* Efek overlay saat kursor diarahkan ke gambar */
  .img-preview-container:hover .img-overlay {
    opacity: 1 !important;
  }
  
  /* Animasi mulus saat popup muncul */
  @keyframes zoomIn {
    from { transform: scale(0.85); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
  }
</style>

<script>
  // Fungsi untuk memunculkan popup gambar
  function showImagePopup(src, title) {
      $('#popupImage').attr('src', src);
      $('#popupTitle').text(title);
      $('#imageModal').css('display', 'flex').hide().fadeIn(200);
  }

  // Fungsi untuk menutup popup
  function closeImagePopup() {
      $('#imageModal').fadeOut(200, function() {
          $('#popupImage').attr('src', '');
      });
  }

  // Tutup popup jika area di luar gambar diklik
  $('#imageModal').on('click', function(e) {
      if (e.target.id === 'imageModal') closeImagePopup();
  });

  // Tutup popup dengan tombol Escape
  $(document).keyup(function(e) {
      if (e.key === "Escape") closeImagePopup();
  });
</script>
@endpush
@endsection