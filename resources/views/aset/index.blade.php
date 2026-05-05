@extends('layouts.app')
@section('title','Data Aset')
@section('page-title','Data Aset')
@section('breadcrumb','Aset')

@section('content')
<div class="ph">
  <div><h1>Manajemen Aset</h1><p>Kelola inventaris aset perusahaan secara terpusat.</p></div>
  <div class="ph-right">
    <button type="button" class="btn-out" id="btnBulkQr" style="display:none;color:var(--brand);border-color:var(--brand)">
      <i class="bi bi-qr-code"></i> Cetak QR Terpilih
    </button>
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
        <tr>
          <th style="width:40px;text-align:center"><input type="checkbox" id="checkAll"></th>
          <th style="text-align:center; width: 70px;">Foto</th> {{-- Kolom Foto Baru --}}
          <th>Kode</th>
          <th>Nama Aset</th>
          <th>Kategori</th>
          <th>Lokasi</th>
          <th>Kondisi</th>
          <th>PIC</th>
          <th>Nilai Perolehan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($aset as $a)
        <tr id="aset-row-{{ $a->id }}">
          <td style="text-align:center"><input type="checkbox" class="check-aset" value="{{ $a->id }}"></td>
          {{-- Sel Foto --}}
          <td style="text-align:center">
            @if($a->foto)
              <div class="img-preview-container" 
                  title="Klik untuk melihat gambar" 
                  onclick="showImagePopup('{{ asset('images/' . $a->foto) }}', '{{ $a->nama }}')"
                  style="position: relative; display: inline-block; cursor: pointer;">
                  
                <img src="{{ asset('images/' . $a->foto) }}" alt="Foto" 
                    style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid var(--b1);">
                    
                {{-- Overlay icon zoom yang akan muncul saat di-hover --}}
                <div class="img-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); border-radius: 6px; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s;">
                  <i class="bi bi-zoom-in" style="color: #fff; font-size: 18px;"></i>
                </div>
              </div>
            @else
              <div style="width: 48px; height: 48px; background: var(--s1); border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--b1); margin: 0 auto; flex-direction: column;" title="Tidak ada gambar">
                <i class="bi bi-image" style="color:var(--t3); font-size:14px; margin-bottom: 2px;"></i>
                <span style="font-size:8px; color:var(--t3); text-align:center; line-height:1;">Tidak ada<br>gambar</span>
              </div>
            @endif
          </td>
          {{-- Akhir Sel Foto --}}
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
              <button type="button" class="btn-del btn-sm btn-ic" title="Hapus Aset"
                onclick="confirmDelete('{{ route('aset.destroy',$a) }}','{{ $a->nama }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" style="text-align:center;padding:56px;color:var(--t3)">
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
{{-- Modal Popup Gambar --}}
<div id="imageModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.75); backdrop-filter: blur(4px); align-items: center; justify-content: center;">
  <div style="position: relative; max-width: 90%; max-height: 90%; background: #fff; padding: 12px; border-radius: 12px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.5); animation: zoomIn 0.2s ease-out;">
    
    {{-- Tombol Tutup --}}
    <button onclick="closeImagePopup()" style="position: absolute; top: -15px; right: -15px; background: var(--red, #dc3545); color: #fff; border: none; border-radius: 50%; width: 36px; height: 36px; cursor: pointer; font-size: 16px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.3); transition: 0.2s;">
      <i class="bi bi-x-lg"></i>
    </button>

    {{-- Tempat Gambar Ditampilkan --}}
    <img id="popupImage" src="" style="max-width: 100%; max-height: 75vh; border-radius: 6px; display: block; margin: 0 auto;">
    
    {{-- Judul/Nama Aset --}}
    <div id="popupTitle" style="margin-top: 12px; font-weight: 700; color: var(--t1); font-size: 15px;"></div>
  </div>
</div>
@push('scripts')
<style>
  /* Efek memunculkan overlay saat gambar di-hover */
  .img-preview-container:hover .img-overlay {
    opacity: 1 !important;
  }
  
  /* Animasi muncul popup */
  @keyframes zoomIn {
    from { transform: scale(0.85); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
  }
</style>
<script>
// Fungsi untuk menampilkan popup gambar
function showImagePopup(src, title) {
    $('#popupImage').attr('src', src);
    $('#popupTitle').text(title);
    // Ubah display flex agar posisi di tengah, lalu gunakan fadeIn jQuery
    $('#imageModal').css('display', 'flex').hide().fadeIn(200);
}

// Fungsi untuk menutup popup gambar
function closeImagePopup() {
    $('#imageModal').fadeOut(200, function() {
        $('#popupImage').attr('src', ''); // Bersihkan source saat ditutup
    });
}

// Tambahan: Tutup popup jika user klik area gelap di luar gambar
$('#imageModal').on('click', function(e) {
    if (e.target.id === 'imageModal') {
        closeImagePopup();
    }
});

// Tambahan: Tutup popup jika user menekan tombol 'Escape' di keyboard
$(document).keyup(function(e) {
    if (e.key === "Escape") { 
        closeImagePopup();
    }
});
// Logic Checkbox
$('#checkAll').on('change', function() {
    $('.check-aset').prop('checked', $(this).prop('checked'));
    toggleBulkButton();
});

$('.check-aset').on('change', function() {
    toggleBulkButton();
});

function toggleBulkButton() {
    let checked = $('.check-aset:checked').length;
    if (checked > 0) {
        $('#btnBulkQr').show().html(`<i class="bi bi-qr-code"></i> Cetak ${checked} QR Code`);
    } else {
        $('#btnBulkQr').hide();
    }
}

// Redirect ke halaman Bulk QR
$('#btnBulkQr').on('click', function() {
    let ids = [];
    $('.check-aset:checked').each(function() { ids.push($(this).val()); });
    
    if(ids.length > 0) {
        // Pindah ke rute pencetakan massal dengan membawa ID aset
        window.open(`/aset/qr-bulk?ids=${ids.join(',')}`, '_blank');
    }
});
</script>
@endpush
@endsection
