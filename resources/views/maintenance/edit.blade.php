@extends('layouts.app')
@section('title','Edit Maintenance')
@section('page-title','Edit Maintenance')
@section('breadcrumb','Maintenance › Edit')

@section('content')
<div style="max-width:760px">
<div class="ph">
  <div><h1>Edit Maintenance</h1></div>
  <div class="ph-right"><a href="{{ route('maintenance.show',$maintenance) }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="editMaintForm">
  @csrf
  <input type="hidden" name="_method" value="PUT"/>
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Edit Detail</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div style="grid-column:span 2">
          <label class="form-label-sima">Aset</label>
          <select name="aset_id" class="form-ctrl-sima" required>
            @foreach($aset as $a)
              <option value="{{ $a->id }}" {{ $maintenance->aset_id===$a->id?'selected':'' }}>{{ $a->kode }} — {{ $a->nama }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label-sima">Jenis Maintenance</label>
          <input type="text" name="jenis" class="form-ctrl-sima" value="{{ $maintenance->jenis }}" required/>
          <div id="err-jenis" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Status</label>
          <select name="status" class="form-ctrl-sima" required>
            @foreach(['Upcoming','Dalam Proses','Selesai','Dibatalkan'] as $s)
              <option value="{{ $s }}" {{ $maintenance->status===$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label-sima">Jadwal</label>
          <input type="date" name="jadwal" class="form-ctrl-sima" value="{{ $maintenance->jadwal?->format('Y-m-d') }}" required/>
        </div>
        <div>
          <label class="form-label-sima">Selesai Pada</label>
          <input type="date" name="selesai_pada" class="form-ctrl-sima" value="{{ $maintenance->selesai_pada?->format('Y-m-d') }}"/>
        </div>
        <div>
          <label class="form-label-sima">Teknisi</label>
          <select name="teknisi_id" class="form-ctrl-sima">
            <option value="">— Pilih Teknisi —</option>
            @foreach($teknisi as $t)
              <option value="{{ $t->id }}" {{ $maintenance->teknisi_id===$t->id?'selected':'' }}>{{ $t->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label-sima">Estimasi Biaya (Rp)</label>
          <input type="text" name="estimasi_biaya" class="form-ctrl-sima input-rupiah" value="{{ $maintenance->estimasi_biaya }}"/>
        </div>
        <div>
          <label class="form-label-sima">Realisasi Biaya (Rp)</label>
          <input type="text" name="realisasi_biaya" class="form-ctrl-sima input-rupiah" value="{{ $maintenance->realisasi_biaya }}"/>
        </div>
        <div style="grid-column:span 2">
          <label class="form-label-sima">Catatan</label>
          <textarea name="catatan" class="form-ctrl-sima" rows="3">{{ $maintenance->catatan }}</textarea>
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
    <button type="button" class="btn-brand" onclick="submitEdit()"><i class="bi bi-floppy-fill"></i> Simpan</button>
    <a href="{{ route('maintenance.show',$maintenance) }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('select').select2({ width: '100%' });

    $('.input-rupiah').on('keyup', function(){
        let val = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(val ? new Intl.NumberFormat('id-ID').format(val) : '');
    }).trigger('keyup'); // Jalankan sekali saat load untuk memformat nilai dari database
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
function submitEdit() {
  $('.invalid-feedback-sima').text('');
  $('.form-ctrl-sima').removeClass('is-invalid');

  let formElement = document.getElementById('editMaintForm'); // ubah ke editMaintForm jika di edit
  let formData = new FormData(formElement);

  let est = formData.get('estimasi_biaya');
  if (est) formData.set('estimasi_biaya', est.replace(/\./g, ''));
  
  // (Tambahan KHUSUS EDIT):
  let real = formData.get('realisasi_biaya');
  if (real) formData.set('realisasi_biaya', real.replace(/\./g, ''));

  $.ajax({
    url: '{{ route('maintenance.update', $maintenance) }}',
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
