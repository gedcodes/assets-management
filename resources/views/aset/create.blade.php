@extends('layouts.app')
@section('title','Tambah Aset')
@section('page-title','Tambah Aset Baru')
@section('breadcrumb','Aset › Tambah')

@section('content')
<div style="max-width:900px">
<div class="ph">
  <div><h1>Tambah Aset Baru</h1><p>Daftarkan aset baru ke dalam sistem inventaris.</p></div>
  <div class="ph-right"><a href="{{ route('aset.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="asetForm">
  @csrf

  {{-- Identitas --}}
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Identitas Aset</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Kode Aset</label>
          <input type="text" name="kode" class="form-ctrl-sima" placeholder="Otomatis jika kosong"
                 value="{{ old('kode') }}" style="text-transform:uppercase"/>
          <div id="err-kode" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Nama Aset <span style="color:var(--red)">*</span></label>
          <input type="text" name="nama" class="form-ctrl-sima" placeholder="Nama lengkap aset"
                 value="{{ old('nama') }}" required/>
          <div id="err-nama" class="invalid-feedback-sima"></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Merek / Vendor</label>
          <input type="text" name="merek" class="form-ctrl-sima" placeholder="Dell, Toyota, dsb."
                 value="{{ old('merek') }}"/>
        </div>
        <div>
          <label class="form-label-sima">Nomor Seri</label>
          <input type="text" name="nomor_seri" class="form-ctrl-sima" placeholder="Serial Number"
                 value="{{ old('nomor_seri') }}"/>
        </div>
      </div>
      <div>
        <label class="form-label-sima">Deskripsi / Spesifikasi</label>
        <textarea name="deskripsi" class="form-ctrl-sima" rows="2"
                  placeholder="Spesifikasi teknis...">{{ old('deskripsi') }}</textarea>
      </div>
    </div>
  </div>

  {{-- Klasifikasi --}}
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Klasifikasi & Lokasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <label class="form-label-sima">Kategori <span style="color:var(--red)">*</span></label>
          <select name="kategori_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Kategori —</option>
            @foreach($kategori as $k)
              <option value="{{ $k->id }}" {{ old('kategori_id')===$k->id?'selected':'' }}>
                {{ $k->nama }} ({{ $k->metode_depresiasi === 'garis_lurus' ? 'GL' : 'SM' }})
              </option>
            @endforeach
          </select>
          <div id="err-kategori_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Lokasi <span style="color:var(--red)">*</span></label>
          <select name="lokasi_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Lokasi —</option>
            @foreach($lokasi as $l)
              <option value="{{ $l->id }}" {{ old('lokasi_id')===$l->id?'selected':'' }}>{{ $l->nama }}</option>
            @endforeach
          </select>
          <div id="err-lokasi_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Kondisi <span style="color:var(--red)">*</span></label>
          <select name="kondisi_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Kondisi —</option>
            @foreach($kondisi as $c)
              <option value="{{ $c->id }}" {{ old('kondisi_id')===$c->id?'selected':'' }}>{{ $c->label }}</option>
            @endforeach
          </select>
          <div id="err-kondisi_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Penanggung Jawab (PIC)</label>
          <select name="pic_id" class="form-ctrl-sima">
            <option value="">— Pilih PIC —</option>
            @foreach($pics as $p)
              <option value="{{ $p->id }}" {{ old('pic_id')===$p->id?'selected':'' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div style="display:flex; gap:20px; align-items:flex-start">
        {{-- Area Preview --}}
        <div style="width: 150px; height: 150px; flex-shrink: 0; border: 2px dashed var(--b1); border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; background: var(--s1); position: relative;">
          @if(isset($aset) && $aset->foto)
            <img id="img-preview" src="{{ asset('images/' . $aset->foto) }}" style="width: 100%; height: 100%; object-fit: cover;" />
            <span id="preview-text" style="display: none; color: var(--t3); font-size: 12px; text-align:center;">Belum ada foto</span>
          @else
            <img id="img-preview" src="" style="width: 100%; height: 100%; object-fit: cover; display: none;" />
            <span id="preview-text" style="color: var(--t3); font-size: 12px; text-align:center;">Belum ada foto</span>
          @endif
        </div>
        
        {{-- Input File --}}
        <div style="flex-grow: 1;">
          <label class="form-label-sima">Upload Foto (Opsional)</label>
          <input type="file" name="foto" id="foto" class="form-ctrl-sima" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event)"/>
          <div id="err-foto" class="invalid-feedback-sima"></div>
          <p style="margin-top: 8px; font-size: 12px; color: var(--t3);">
            <i class="bi bi-info-circle"></i> Format yang didukung: JPG, JPEG, PNG. Ukuran maksimal: 2MB.
          </p>
        </div>
      </div>
    </div>
  </div>

  {{-- Nilai & Depresiasi --}}
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Nilai & Depresiasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
        <div>
          <label class="form-label-sima">Nilai Perolehan (Rp) <span style="color:var(--red)">*</span></label>
          <input type="text" name="nilai_perolehan" class="form-ctrl-sima input-rupiah" placeholder="18.500.000"
                 value="{{ old('nilai_perolehan', isset($aset) ? $aset->nilai_perolehan : '') }}" required/>
          <div id="err-nilai_perolehan" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Nilai Sisa (Rp)</label>
          <input type="text" name="nilai_sisa" class="form-ctrl-sima input-rupiah" placeholder="0"
                 value="{{ old('nilai_sisa', isset($aset) ? $aset->nilai_sisa : 0) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Tanggal Perolehan <span style="color:var(--red)">*</span></label>
          <input type="date" name="tanggal_perolehan" class="form-ctrl-sima"
                 value="{{ old('tanggal_perolehan') }}" required/>
          <div id="err-tanggal_perolehan" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Umur Manfaat (Thn) <span style="color:var(--red)">*</span></label>
          <input type="number" name="umur_manfaat" class="form-ctrl-sima" placeholder="4"
                 min="1" max="50" value="{{ old('umur_manfaat',4) }}" required/>
          <div id="err-umur_manfaat" class="invalid-feedback-sima"></div>
        </div>
      </div>
      <div style="margin-top:12px;padding:10px 14px;background:var(--brand-dim);border-radius:8px;font-size:12.5px;color:var(--brand)">
        <i class="bi bi-info-circle-fill me-2"></i>
        Metode depresiasi ditentukan otomatis dari kategori. Kalkulasi dijalankan otomatis setelah aset disimpan.
      </div>
    </div>
  </div>

  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitAset()">
      <i class="bi bi-floppy-fill"></i> Daftarkan Aset
    </button>
    <a href="{{ route('aset.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. Inisialisasi Select2 untuk semua dropdown
    $('select').select2({
        width: '100%',
    });

    // 2. Format Rupiah saat mengetik
    $('.input-rupiah').on('keyup', function(){
        let val = $(this).val().replace(/[^0-9]/g, ''); // Hanya ambil angka
        $(this).val(val ? new Intl.NumberFormat('id-ID').format(val) : '');
    });

    // 3. (Jika di halaman edit, jalankan format rupiah sekali saat load)
    $('.input-rupiah').trigger('keyup');
});
// Tambahkan fungsi preview gambar ini di luar submit
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('img-preview');
        output.src = reader.result;
        output.style.display = 'block';
        document.getElementById('preview-text').style.display = 'none';
    };
    if(event.target.files[0]){
        reader.readAsDataURL(event.target.files[0]);
    }
}

function submitAset() {
  $('.invalid-feedback-sima').text('');
  $('.form-ctrl-sima').removeClass('is-invalid');

  // Ambil form element murni
  let formElement = document.getElementById('asetForm');
  // Gunakan FormData agar file bisa ikut terkirim
  let formData = new FormData(formElement);

  // Bersihkan format titik Rupiah sebelum dikirim
  let perolehan = formData.get('nilai_perolehan');
  if (perolehan) formData.set('nilai_perolehan', perolehan.replace(/\./g, ''));
  
  let sisa = formData.get('nilai_sisa');
  if (sisa) formData.set('nilai_sisa', sisa.replace(/\./g, ''));

  $.ajax({
    url: '{{ route('aset.store') }}', // Ganti aset.update($aset) jika di edit.blade.php
    type: 'POST',
    data: formData, // Kirim objek FormData
    processData: false, // Wajib false untuk file upload
    contentType: false, // Wajib false untuk file upload
    success: function(res) {
      simaToast('success', res.message);
      setTimeout(() => window.location = res.redirect, 800);
    },
    error: function(xhr) {
      if (xhr.status === 422) {
        const errors = xhr.responseJSON.errors;
        $.each(errors, function(field, msgs) {
          $(`[name="${field}"]`).addClass('is-invalid');
          $(`#err-${field}`).text(msgs[0]);
        });
        simaToast('error', 'Periksa kembali form di atas');
      } else {
        simaToast('error', xhr.responseJSON?.message || 'Terjadi kesalahan');
      }
    }
  });
}
</script>
@endpush
