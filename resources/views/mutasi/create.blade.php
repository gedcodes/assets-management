@extends('layouts.app')
@section('title','Catat Mutasi')
@section('page-title','Catat Mutasi Aset')
@section('breadcrumb','Mutasi › Catat')

@section('content')
<div style="max-width:760px">
<div class="ph">
  <div><h1>Catat Mutasi Aset</h1><p>Rekam perpindahan aset dari satu lokasi ke lokasi lain.</p></div>
  <div class="ph-right"><a href="{{ route('mutasi.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="mutasiForm">
  @csrf
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Detail Mutasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div style="grid-column:span 2">
          <label class="form-label-sima">Aset yang Dipindah <span style="color:var(--red)">*</span></label>
          <select name="aset_id" id="asetSelect" class="form-ctrl-sima" required>
            <option value="">— Pilih Aset —</option>
            @foreach($aset as $a)
              <option value="{{ $a->id }}" data-lokasi="{{ $a->lokasi_id }}"
                {{ (old('aset_id') ?? optional($selectedAset)->id) === $a->id ? 'selected' : '' }}>
                {{ $a->kode }} — {{ $a->nama }}
              </option>
            @endforeach
          </select>
          <div id="err-aset_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Lokasi Asal <span style="color:var(--red)">*</span></label>
          {{-- Select ini hanya untuk tampilan (disabled) agar user tidak bisa ubah --}}
          <select id="dariLokasi" class="form-ctrl-sima" disabled>
            <option value="">— Pilih Lokasi Asal —</option>
            @foreach($lokasi as $l)
              <option value="{{ $l->id }}" {{ old('dari_lokasi_id')===$l->id?'selected':'' }}>{{ $l->nama }}</option>
            @endforeach
          </select>
          
          {{-- Input hidden ini yang akan mengirimkan data sebenarnya ke server --}}
          <input type="hidden" name="dari_lokasi_id" id="hiddenDariLokasi" value="{{ old('dari_lokasi_id') }}">
          
          <div id="err-dari_lokasi_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Lokasi Tujuan <span style="color:var(--red)">*</span></label>
          <select name="ke_lokasi_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Lokasi Tujuan —</option>
            @foreach($lokasi as $l)
              <option value="{{ $l->id }}" {{ old('ke_lokasi_id')===$l->id?'selected':'' }}>{{ $l->nama }}</option>
            @endforeach
          </select>
          <div id="err-ke_lokasi_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Jenis Mutasi <span style="color:var(--red)">*</span></label>
          <select name="jenis_mutasi" class="form-ctrl-sima" required>
            <option value="relokasi" {{ old('jenis_mutasi','relokasi')==='relokasi'?'selected':'' }}>Relokasi</option>
            <option value="serah_terima" {{ old('jenis_mutasi')==='serah_terima'?'selected':'' }}>Serah Terima</option>
            <option value="peminjaman" {{ old('jenis_mutasi')==='peminjaman'?'selected':'' }}>Peminjaman</option>
            <option value="pengembalian" {{ old('jenis_mutasi')==='pengembalian'?'selected':'' }}>Pengembalian</option>
          </select>
        </div>
        <div>
          <label class="form-label-sima">Tanggal <span style="color:var(--red)">*</span></label>
          <input type="date" name="tanggal" class="form-ctrl-sima" value="{{ old('tanggal', date('Y-m-d')) }}" required/>
          <div id="err-tanggal" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">PIC / Pelaksana</label>
          <select name="pic_id" class="form-ctrl-sima">
            <option value="">— Pilih PIC —</option>
            @foreach($pics as $p)
              <option value="{{ $p->id }}" {{ old('pic_id')===$p->id?'selected':'' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>
        <div style="grid-column:span 2">
          <label class="form-label-sima">Keterangan</label>
          <textarea name="keterangan" class="form-ctrl-sima" rows="2" placeholder="Catatan tambahan...">{{ old('keterangan') }}</textarea>
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitMutasi()">
      <i class="bi bi-check-lg"></i> Simpan Mutasi
    </button>
    <a href="{{ route('mutasi.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. Inisialisasi Select2
    $('select').select2({ width: '100%' });

    // 2. BUG FIX: Auto-isi lokasi asal
    $('#asetSelect').on('change', function() {
        const lokasiId = $(this).find(':selected').data('lokasi');
        if (lokasiId) {
            // Ubah tampilan Select2
            $('#dariLokasi').val(lokasiId).trigger('change'); 
            
            // Masukkan nilai ke hidden input agar bisa di-submit
            $('#hiddenDariLokasi').val(lokasiId); 
        } else {
            // Kosongkan jika user memilih "— Pilih Aset —"
            $('#dariLokasi').val('').trigger('change');
            $('#hiddenDariLokasi').val('');
        }
    });
});

function submitMutasi() {
  $('.invalid-feedback-sima').text('');
  $('.form-ctrl-sima').removeClass('is-invalid');

  $.ajax({
    url: '{{ route('mutasi.store') }}',
    type: 'POST',
    data: $('#mutasiForm').serialize(),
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
