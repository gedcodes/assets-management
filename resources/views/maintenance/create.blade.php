@extends('layouts.app')
@section('title','Jadwalkan Maintenance')
@section('page-title','Jadwalkan Maintenance')
@section('breadcrumb','Maintenance › Jadwalkan')

@section('content')
<div style="max-width:760px">
<div class="ph">
  <div><h1>Jadwalkan Maintenance</h1><p>Buat jadwal pemeliharaan untuk aset.</p></div>
  <div class="ph-right"><a href="{{ route('maintenance.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="maintForm">
  @csrf
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Detail Jadwal</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div style="grid-column:span 2">
          <label class="form-label-sima">Aset <span style="color:var(--red)">*</span></label>
          <select name="aset_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Aset —</option>
            @foreach($aset as $a)
              <option value="{{ $a->id }}" {{ (old('aset_id') ?? optional($selected)->id)===$a->id?'selected':'' }}>
                {{ $a->kode }} — {{ $a->nama }}
              </option>
            @endforeach
          </select>
          <div id="err-aset_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Jenis Maintenance <span style="color:var(--red)">*</span></label>
          <input type="text" name="jenis" class="form-ctrl-sima" placeholder="Service berkala, perbaikan, dll."
                 value="{{ old('jenis') }}" required/>
          <div id="err-jenis" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Jadwal <span style="color:var(--red)">*</span></label>
          <input type="date" name="jadwal" class="form-ctrl-sima" value="{{ old('jadwal') }}" required/>
          <div id="err-jadwal" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Teknisi / Vendor</label>
          <select name="teknisi_id" class="form-ctrl-sima">
            <option value="">— Pilih Teknisi —</option>
            @foreach($teknisi as $t)
              <option value="{{ $t->id }}" {{ old('teknisi_id')===$t->id?'selected':'' }}>{{ $t->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label-sima">Estimasi Biaya (Rp) <span style="color:var(--red)">*</span></label>
          {{-- Ubah type="number" menjadi text, tambahkan class input-rupiah, hapus min="0" --}}
          <input type="text" name="estimasi_biaya" class="form-ctrl-sima input-rupiah" placeholder="500.000"
                 value="{{ old('estimasi_biaya') }}" required/>
          <div id="err-estimasi_biaya" class="invalid-feedback-sima"></div>
        </div>
        <div style="grid-column:span 2">
          <label class="form-label-sima">Deskripsi / Catatan</label>
          <textarea name="catatan" class="form-ctrl-sima" rows="3" placeholder="Detail pekerjaan yang akan dilakukan...">{{ old('catatan') }}</textarea>
        </div>
      </div>
      <div style="grid-column:span 2">
        <label class="form-label-sima">Dokumen / Bukti (Opsional)</label>
        <div style="display:flex; gap:20px; align-items:flex-start; margin-top:8px;">
          {{-- Area Preview --}}
          <div style="width: 150px; height: 150px; flex-shrink: 0; border: 2px dashed var(--b1); border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: var(--s1); position: relative;">
            
            {{-- Deteksi ekstensi file saat Edit --}}
            @php
              $dokumenUrl = isset($maintenance) && $maintenance->dokumen ? asset('dokumen/maintenance/' . $maintenance->dokumen) : null;
              $ext = isset($maintenance) && $maintenance->dokumen ? pathinfo($maintenance->dokumen, PATHINFO_EXTENSION) : '';
              $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png']);
              $isPdf = strtolower($ext) === 'pdf';
            @endphp

            <img id="img-preview" src="{{ $isImage ? $dokumenUrl : '' }}" style="width: 100%; height: 100%; object-fit: cover; display: {{ $isImage ? 'block' : 'none' }};" />
            
            <div id="pdf-preview" style="display: {{ $isPdf ? 'flex' : 'none' }}; flex-direction: column; align-items: center; justify-content: center; width: 100%; height: 100%; background: #fee2e2;">
              <i class="bi bi-file-earmark-pdf-fill" style="font-size: 40px; color: #dc2626;"></i>
              <span style="font-size: 11px; font-weight: 600; color: #dc2626; margin-top: 8px;">Dokumen PDF</span>
            </div>

            <span id="preview-text" style="color: var(--t3); font-size: 12px; text-align:center; display: {{ ($isImage || $isPdf) ? 'none' : 'block' }};">Belum ada dokumen</span>
          </div>
          
          {{-- Input File --}}
          <div style="flex-grow: 1;">
            <input type="file" name="dokumen" id="dokumen" class="form-ctrl-sima" accept=".pdf, image/png, image/jpeg, image/jpg" onchange="previewDokumen(event)"/>
            <div id="err-dokumen" class="invalid-feedback-sima"></div>
            <p style="margin-top: 8px; font-size: 12px; color: var(--t3);">
              <i class="bi bi-info-circle"></i> Format yang didukung: JPG, PNG, PDF. Ukuran maksimal: 2MB.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitMaint()">
      <i class="bi bi-calendar-plus"></i> Simpan Jadwal
    </button>
    <a href="{{ route('maintenance.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi Select2
    $('select').select2({ width: '100%' });

    // Format Rupiah otomatis saat mengetik
    $('.input-rupiah').on('keyup', function(){
        let val = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(val ? new Intl.NumberFormat('id-ID').format(val) : '');
    });
});

function previewDokumen(event) {
    var file = event.target.files[0];
    if(!file) return;

    var reader = new FileReader();
    var outputImg = document.getElementById('img-preview');
    var outputPdf = document.getElementById('pdf-preview');
    var text = document.getElementById('preview-text');

    if(file.type.match('image.*')) {
        reader.onload = function(){
            outputImg.src = reader.result;
            outputImg.style.display = 'block';
            outputPdf.style.display = 'none';
            text.style.display = 'none';
        };
        reader.readAsDataURL(file);
    } else if(file.type === 'application/pdf') {
        outputImg.style.display = 'none';
        outputPdf.style.display = 'flex';
        text.style.display = 'none';
    }
}

// Untuk form CREATE (submitMaint) & EDIT (submitEdit)
function submitMaint() { // ganti nama jadi submitEdit untuk edit.blade.php
  $('.invalid-feedback-sima').text('');
  $('.form-ctrl-sima').removeClass('is-invalid');

  let formElement = document.getElementById('maintForm'); // ubah ke editMaintForm jika di edit
  let formData = new FormData(formElement);

  let est = formData.get('estimasi_biaya');
  if (est) formData.set('estimasi_biaya', est.replace(/\./g, ''));
  
  // (Tambahan KHUSUS EDIT):
  let real = formData.get('realisasi_biaya');
  if (real) formData.set('realisasi_biaya', real.replace(/\./g, ''));

  $.ajax({
    url: '{{ route('maintenance.store') }}', // Sesuaikan route store / update
    type: 'POST',
    data: formData,
    processData: false, // WAJIB untuk file
    contentType: false, // WAJIB untuk file
    success: (res) => { simaToast('success', res.message); setTimeout(() => window.location = res.redirect, 800); },
    error: (xhr) => {
      if (xhr.status === 422) {
        const errs = xhr.responseJSON.errors;
        $.each(errs, (f, m) => { $(`[name="${f}"]`).addClass('is-invalid'); $(`#err-${f}`).text(m[0]); });
        simaToast('error','Periksa kembali form');
      } else simaToast('error','Terjadi kesalahan');
    }
  });
}
</script>
@endpush
