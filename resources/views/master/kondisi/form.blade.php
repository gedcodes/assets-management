@extends('layouts.app')
@section('title', $kondisi->exists ? 'Edit Kondisi' : 'Tambah Kondisi')
@section('page-title', $kondisi->exists ? 'Edit Kondisi' : 'Tambah Kondisi')
@section('breadcrumb', 'Master Data › Kondisi › ' . ($kondisi->exists ? 'Edit' : 'Tambah'))

@section('content')
<div style="max-width:520px">
<div class="ph">
  <div><h1>{{ $kondisi->exists ? 'Edit' : 'Tambah' }} Kondisi Aset</h1></div>
  <div class="ph-right"><a href="{{ route('master.kondisi.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="kondisiForm">
  @csrf
  @if($kondisi->exists) <input type="hidden" name="_method" value="PUT"/> @endif
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Data Kondisi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Kode <span style="color:var(--red)">*</span></label>
          <input type="text" name="kode" class="form-ctrl-sima" placeholder="BAIK" maxlength="10"
                 value="{{ old('kode',$kondisi->kode) }}" required style="text-transform:uppercase"/>
          <div id="err-kode" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Label <span style="color:var(--red)">*</span></label>
          <input type="text" name="label" class="form-ctrl-sima" placeholder="Baik"
                 value="{{ old('label',$kondisi->label) }}" required/>
          <div id="err-label" class="invalid-feedback-sima"></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <label class="form-label-sima">Kelas Warna</label>
          <select name="warna" class="form-ctrl-sima">
            @foreach(['bg-success','bg-danger','bg-warning','bg-info','bg-secondary'] as $w)
              <option value="{{ $w }}" {{ old('warna',$kondisi->warna)===$w?'selected':'' }}>{{ $w }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="form-label-sima">Urutan Tampil <span style="color:var(--red)">*</span></label>
          <input type="number" name="urutan" class="form-ctrl-sima" min="0"
                 value="{{ old('urutan',$kondisi->urutan ?? 0) }}" required/>
          <div id="err-urutan" class="invalid-feedback-sima"></div>
        </div>
      </div>
    </div>
  </div>
  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitKondisi()">
      <i class="bi bi-floppy-fill"></i> {{ $kondisi->exists ? 'Simpan Perubahan' : 'Tambah Kondisi' }}
    </button>
    <a href="{{ route('master.kondisi.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
function submitKondisi() {
  $('.invalid-feedback-sima').text(''); $('.form-ctrl-sima').removeClass('is-invalid');
  const url = '{{ $kondisi->exists ? route('master.kondisi.update',$kondisi) : route('master.kondisi.store') }}';
  $.ajax({
    url, type:'POST', data:$('#kondisiForm').serialize(),
    success:(res)=>{ simaToast('success',res.message); setTimeout(()=>window.location=res.redirect,800); },
    error:(xhr)=>{
      if(xhr.status===422){const e=xhr.responseJSON.errors;$.each(e,(f,m)=>{$(`[name="${f}"]`).addClass('is-invalid');$(`#err-${f}`).text(m[0]);});simaToast('error','Periksa form');}
      else simaToast('error','Terjadi kesalahan');
    }
  });
}
</script>
@endpush
