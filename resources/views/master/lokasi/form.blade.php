@extends('layouts.app')
@section('title', $lokasi->exists ? 'Edit Lokasi' : 'Tambah Lokasi')
@section('page-title', $lokasi->exists ? 'Edit Lokasi' : 'Tambah Lokasi')
@section('breadcrumb', 'Master Data › Lokasi › ' . ($lokasi->exists ? 'Edit' : 'Tambah'))

@section('content')
<div style="max-width:640px">
<div class="ph">
  <div><h1>{{ $lokasi->exists ? 'Edit' : 'Tambah' }} Lokasi</h1></div>
  <div class="ph-right"><a href="{{ route('master.lokasi.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="lokasiForm">
  @csrf
  @if($lokasi->exists) <input type="hidden" name="_method" value="PUT"/> @endif
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Data Lokasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Kode <span style="color:var(--red)">*</span></label>
          <input type="text" name="kode" class="form-ctrl-sima" placeholder="GDG-A1" maxlength="10"
                 value="{{ old('kode',$lokasi->kode) }}" required style="text-transform:uppercase"/>
          <div id="err-kode" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Nama Lokasi <span style="color:var(--red)">*</span></label>
          <input type="text" name="nama" class="form-ctrl-sima" placeholder="Gedung A Lantai 1"
                 value="{{ old('nama',$lokasi->nama) }}" required/>
          <div id="err-nama" class="invalid-feedback-sima"></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
        <div>
          <label class="form-label-sima">Gedung</label>
          <input type="text" name="gedung" class="form-ctrl-sima" placeholder="Gedung A"
                 value="{{ old('gedung',$lokasi->gedung) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Lantai</label>
          <input type="text" name="lantai" class="form-ctrl-sima" placeholder="Lantai 2"
                 value="{{ old('lantai',$lokasi->lantai) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Ruangan</label>
          <input type="text" name="ruangan" class="form-ctrl-sima" placeholder="Ruang Kerja"
                 value="{{ old('ruangan',$lokasi->ruangan) }}"/>
        </div>
      </div>
      <div style="margin-top:16px">
        <label class="form-label-sima">Alamat Lengkap</label>
        <textarea name="alamat" class="form-ctrl-sima" rows="2" placeholder="Alamat detail jika diperlukan...">{{ old('alamat',$lokasi->alamat) }}</textarea>
      </div>
    </div>
  </div>
  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitLokasi()">
      <i class="bi bi-floppy-fill"></i> {{ $lokasi->exists ? 'Simpan Perubahan' : 'Tambah Lokasi' }}
    </button>
    <a href="{{ route('master.lokasi.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
function submitLokasi() {
  $('.invalid-feedback-sima').text(''); $('.form-ctrl-sima').removeClass('is-invalid');
  const url = '{{ $lokasi->exists ? route('master.lokasi.update',$lokasi) : route('master.lokasi.store') }}';
  $.ajax({
    url, type: 'POST', data: $('#lokasiForm').serialize(),
    success: (res) => { simaToast('success', res.message); setTimeout(() => window.location = res.redirect, 800); },
    error: (xhr) => {
      if (xhr.status===422){ const e=xhr.responseJSON.errors; $.each(e,(f,m)=>{ $(`[name="${f}"]`).addClass('is-invalid'); $(`#err-${f}`).text(m[0]); }); simaToast('error','Periksa form'); }
      else simaToast('error','Terjadi kesalahan');
    }
  });
}
</script>
@endpush
