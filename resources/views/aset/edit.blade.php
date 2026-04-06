@extends('layouts.app')
@section('title','Edit Aset')
@section('page-title','Edit Aset')
@section('breadcrumb','Aset › Edit')

@section('content')
<div style="max-width:900px">
<div class="ph">
  <div><h1>Edit Aset</h1><p>Perbarui informasi aset: <strong>{{ $aset->nama }}</strong></p></div>
  <div class="ph-right">
    <a href="{{ route('aset.show',$aset) }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div>

<form id="asetForm">
  @csrf
  <input type="hidden" name="_method" value="PUT"/>

  {{-- Identitas --}}
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Identitas Aset</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Kode Aset</label>
          <input type="text" name="kode" class="form-ctrl-sima"
                 value="{{ old('kode',$aset->kode) }}" style="text-transform:uppercase"/>
          <div id="err-kode" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Nama Aset <span style="color:var(--red)">*</span></label>
          <input type="text" name="nama" class="form-ctrl-sima"
                 value="{{ old('nama',$aset->nama) }}" required/>
          <div id="err-nama" class="invalid-feedback-sima"></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Merek / Vendor</label>
          <input type="text" name="merek" class="form-ctrl-sima" value="{{ old('merek',$aset->merek) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Nomor Seri</label>
          <input type="text" name="nomor_seri" class="form-ctrl-sima" value="{{ old('nomor_seri',$aset->nomor_seri) }}"/>
        </div>
      </div>
      <div>
        <label class="form-label-sima">Deskripsi / Spesifikasi</label>
        <textarea name="deskripsi" class="form-ctrl-sima" rows="2">{{ old('deskripsi',$aset->deskripsi) }}</textarea>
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
              <option value="{{ $k->id }}" {{ old('kategori_id',$aset->kategori_id)===$k->id?'selected':'' }}>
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
              <option value="{{ $l->id }}" {{ old('lokasi_id',$aset->lokasi_id)===$l->id?'selected':'' }}>{{ $l->nama }}</option>
            @endforeach
          </select>
          <div id="err-lokasi_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Kondisi <span style="color:var(--red)">*</span></label>
          <select name="kondisi_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Kondisi —</option>
            @foreach($kondisi as $c)
              <option value="{{ $c->id }}" {{ old('kondisi_id',$aset->kondisi_id)===$c->id?'selected':'' }}>{{ $c->label }}</option>
            @endforeach
          </select>
          <div id="err-kondisi_id" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Penanggung Jawab (PIC)</label>
          <select name="pic_id" class="form-ctrl-sima">
            <option value="">— Pilih PIC —</option>
            @foreach($pics as $p)
              <option value="{{ $p->id }}" {{ old('pic_id',$aset->pic_id)===$p->id?'selected':'' }}>{{ $p->name }}</option>
            @endforeach
          </select>
        </div>
      </div>
    </div>
  </div>

  {{-- Nilai --}}
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Nilai & Depresiasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
        <div>
          <label class="form-label-sima">Nilai Perolehan (Rp) <span style="color:var(--red)">*</span></label>
          <input type="number" name="nilai_perolehan" class="form-ctrl-sima" min="0" step="1000"
                 value="{{ old('nilai_perolehan',$aset->nilai_perolehan) }}" required/>
          <div id="err-nilai_perolehan" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Nilai Sisa (Rp)</label>
          <input type="number" name="nilai_sisa" class="form-ctrl-sima" min="0" step="1000"
                 value="{{ old('nilai_sisa',$aset->nilai_sisa ?? 0) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Tanggal Perolehan <span style="color:var(--red)">*</span></label>
          <input type="date" name="tanggal_perolehan" class="form-ctrl-sima"
                 value="{{ old('tanggal_perolehan',$aset->tanggal_perolehan?->format('Y-m-d')) }}" required/>
          <div id="err-tanggal_perolehan" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Umur Manfaat (Thn) <span style="color:var(--red)">*</span></label>
          <input type="number" name="umur_manfaat" class="form-ctrl-sima" min="1" max="50"
                 value="{{ old('umur_manfaat',$aset->umur_manfaat) }}" required/>
          <div id="err-umur_manfaat" class="invalid-feedback-sima"></div>
        </div>
      </div>
    </div>
  </div>

  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitEdit()">
      <i class="bi bi-floppy-fill"></i> Simpan Perubahan
    </button>
    <a href="{{ route('aset.show',$aset) }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
function submitEdit() {
  $('.invalid-feedback-sima').text('');
  $('.form-ctrl-sima').removeClass('is-invalid');

  $.ajax({
    url: '{{ route('aset.update',$aset) }}',
    type: 'POST',
    data: $('#asetForm').serialize(),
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
