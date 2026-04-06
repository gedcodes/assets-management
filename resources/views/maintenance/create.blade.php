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
          <input type="number" name="estimasi_biaya" class="form-ctrl-sima" placeholder="500000" min="0"
                 value="{{ old('estimasi_biaya',0) }}" required/>
          <div id="err-estimasi_biaya" class="invalid-feedback-sima"></div>
        </div>
        <div style="grid-column:span 2">
          <label class="form-label-sima">Deskripsi / Catatan</label>
          <textarea name="catatan" class="form-ctrl-sima" rows="3" placeholder="Detail pekerjaan yang akan dilakukan...">{{ old('catatan') }}</textarea>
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
function submitMaint() {
  $('.invalid-feedback-sima').text('');
  $('.form-ctrl-sima').removeClass('is-invalid');
  $.ajax({
    url: '{{ route('maintenance.store') }}',
    type: 'POST',
    data: $('#maintForm').serialize(),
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
