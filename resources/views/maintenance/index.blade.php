@extends('layouts.app')
@section('title','Maintenance')
@section('page-title','Manajemen Maintenance')
@section('breadcrumb','Maintenance')

@section('content')
<div class="ph">
  <div><h1>Manajemen Pemeliharaan</h1><p>Jadwal dan riwayat maintenance aset perusahaan.</p></div>
  <div class="ph-right">
    <a href="{{ route('maintenance.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Jadwalkan</a>
  </div>
</div>

{{-- Filter --}}
<div class="card-sima" style="margin-bottom:16px">
  <form method="GET">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;flex-wrap:wrap">
      <select name="status" class="form-ctrl-sima filter-select2" style="width:160px">
        <option value="">Semua Status</option>
        @foreach(['Upcoming','Dalam Proses','Selesai','Dibatalkan'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
        @endforeach
      </select>
      <select name="aset_id" class="form-ctrl-sima filter-select2" style="width:200px">
        <option value="">Semua Aset</option>
        @foreach($asetList as $a)
          <option value="{{ $a->id }}" {{ request('aset_id')===$a->id?'selected':'' }}>{{ $a->nama }}</option>
        @endforeach
      </select>
      @if(request()->hasAny(['status','aset_id']))
        <a href="{{ route('maintenance.index') }}" class="btn-out btn-sm">Reset</a>
      @endif
      <span style="margin-left:auto;font-size:12px;color:var(--t3);font-weight:600">{{ $maintenance->total() }} jadwal</span>
    </div>
  </form>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Aset</th><th style="text-align:center;">Dokumen</th><th>Jenis</th><th>Jadwal</th><th>Teknisi</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($maintenance as $m)
        @php
          $badgeClass = match($m->status) {
            'Upcoming'     => 'bdg-upcoming',
            'Selesai'      => 'bdg-done',
            'Dalam Proses' => 'bdg-progress',
            default        => 'bdg-cancelled'
          };
        @endphp
        <tr id="maint-row-{{ $m->id }}">
          <td>
            <div style="font-weight:700">{{ $m->aset?->nama }}</div>
            <div style="font-size:11.5px;color:var(--t3)">{{ $m->aset?->kode }}</div>
          </td>
          <td style="text-align:center">
            @if($m->dokumen)
              @php
                $ext = pathinfo($m->dokumen, PATHINFO_EXTENSION);
                $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png']);
                $url = asset('dokumen/maintenance/' . $m->dokumen);
              @endphp

              @if($isImage)
                <div class="img-preview-container" title="Klik untuk melihat gambar" 
                     onclick="showImagePopup('{{ $url }}', '{{ $m->jenis }}')"
                     style="position: relative; display: inline-block; cursor: pointer;">
                  <img src="{{ $url }}" alt="Dokumen" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid var(--b1);">
                  <div class="img-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); border-radius: 6px; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s;">
                    <i class="bi bi-zoom-in" style="color: #fff; font-size: 18px;"></i>
                  </div>
                </div>
              @else
                <a href="{{ $url }}" target="_blank" title="Buka Dokumen PDF" style="text-decoration:none;">
                  <div style="width: 48px; height: 48px; background: #fee2e2; border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px solid #f87171; margin: 0 auto; flex-direction: column; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#fca5a5'" onmouseout="this.style.background='#fee2e2'">
                    <i class="bi bi-file-earmark-pdf-fill" style="color:#dc2626; font-size:18px;"></i>
                    <span style="font-size:8px; color:#dc2626; font-weight:700;">PDF</span>
                  </div>
                </a>
              @endif
            @else
              <div style="width: 48px; height: 48px; background: var(--s1); border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px dashed var(--b1); margin: 0 auto; flex-direction: column;" title="Tidak ada dokumen">
                <i class="bi bi-folder-x" style="color:var(--t3); font-size:14px; margin-bottom: 2px;"></i>
                <span style="font-size:8px; color:var(--t3); text-align:center; line-height:1;">Tidak ada</span>
              </div>
            @endif
          </td>
          <td style="color:var(--t2);font-size:12.5px">{{ $m->jenis }}</td>
          <td class="mono" style="font-size:11.5px">{{ $m->jadwal?->format('d M Y') }}</td>
          <td style="color:var(--t2);font-size:12.5px">{{ $m->teknisi?->name ?? '—' }}</td>
          <td class="mono" style="font-size:12px">Rp {{ number_format($m->estimasi_biaya,0,',','.') }}</td>
          <td>
            <button type="button" class="bdg {{ $badgeClass }}" style="cursor:pointer;border:none;background:inherit;transition:all 150ms"
              onclick="chooseStatus('{{ $m->id }}', '{{ $m->status }}')" title="Klik untuk ubah status"
              onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
              {{ $m->status }} <i class="bi bi-pencil-fill" style="font-size:9px;margin-left:4px;opacity:0.7"></i>
            </button>
          </td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('maintenance.show',$m) }}" class="btn-out btn-sm btn-ic" title="Detail">
                <i class="bi bi-eye" style="font-size:11px"></i>
              </a>
              <a href="{{ route('maintenance.edit',$m) }}" class="btn-out btn-sm btn-ic" title="Edit">
                <i class="bi bi-pencil-fill" style="font-size:11px"></i>
              </a>
              <button type="button" class="btn-del btn-sm btn-ic" title="Hapus"
                onclick="confirmDelete('{{ route('maintenance.destroy',$m) }}','maintenance {{ $m->aset?->nama }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:56px;color:var(--t3)">
          <i class="bi bi-calendar-x" style="font-size:32px;display:block;margin-bottom:12px;opacity:.4"></i>
          <div style="font-weight:700;font-size:14px;margin-bottom:4px">Belum ada jadwal</div>
          <a href="{{ route('maintenance.create') }}" style="color:var(--brand)">Jadwalkan maintenance pertama</a>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($maintenance->hasPages())
  <div class="card-foot">{{ $maintenance->links() }}</div>
  @endif
</div>
{{-- Modal Popup --}}
<div id="imageModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.75); backdrop-filter: blur(4px); align-items: center; justify-content: center;">
  <div style="position: relative; max-width: 90%; max-height: 90%; background: #fff; padding: 12px; border-radius: 12px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
    <button onclick="closeImagePopup()" style="position: absolute; top: -15px; right: -15px; background: #dc3545; color: #fff; border: none; border-radius: 50%; width: 36px; height: 36px; cursor: pointer;">
      <i class="bi bi-x-lg"></i>
    </button>
    <img id="popupImage" src="" style="max-width: 100%; max-height: 75vh; border-radius: 6px; display: block; margin: 0 auto;">
    <div id="popupTitle" style="margin-top: 12px; font-weight: 700; color: var(--t1); font-size: 15px;"></div>
  </div>
</div>
@endsection

@push('scripts')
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
$(document).ready(function() {
    // Inisialisasi Select2 untuk filter
    $('.filter-select2').select2();

    // Auto submit form saat nilai Select2 berubah
    $('.filter-select2').on('select2:select', function (e) {
        $(this).closest('form').submit();
    });
});
function updateStatus(id, status) {
  Swal.fire({
    title: 'Update Status?',
    html: `Ubah status maintenance menjadi <strong>${status}</strong>?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, Update',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#5a67d8',
  }).then(r => {
    if (!r.isConfirmed) return;
    $.ajax({
      url: `/maintenance/${id}/status`,
      type: 'POST',
      data: { _method: 'PATCH', status },
      success: (res) => { simaToast('success', res.message); location.reload(); },
      error:   (xhr) => simaToast('error', xhr.responseJSON?.message || 'Gagal update status')
    });
  });
}
function chooseStatus(id, currentStatus) {
  Swal.fire({
    title: 'Update Status',
    text: 'Pilih status terbaru untuk jadwal maintenance ini:',
    icon: 'question',
    input: 'select',
    inputOptions: {
      'Upcoming': 'Upcoming',
      'Dalam Proses': 'Dalam Proses',
      'Selesai': 'Selesai',
      'Dibatalkan': 'Dibatalkan'
    },
    inputValue: currentStatus,
    showCancelButton: true,
    confirmButtonText: '<i class="bi bi-floppy-fill"></i> Simpan Status',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#5a67d8',
    cancelButtonColor: '#8993b0'
    // Baris customClass dihapus dari sini
  }).then((r) => {
    if (r.isConfirmed && r.value !== currentStatus) {
      $.ajax({
        url: `/maintenance/${id}/status`,
        type: 'POST',
        data: { _method: 'PATCH', status: r.value },
        success: (res) => { simaToast('success', res.message); location.reload(); },
        error:   (xhr) => simaToast('error', xhr.responseJSON?.message || 'Gagal update status')
      });
    }
  });
}
</script>
@endpush
