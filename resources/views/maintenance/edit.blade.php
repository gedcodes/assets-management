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
          <input type="number" name="estimasi_biaya" class="form-ctrl-sima" value="{{ $maintenance->estimasi_biaya }}" min="0"/>
        </div>
        <div>
          <label class="form-label-sima">Realisasi Biaya (Rp)</label>
          <input type="number" name="realisasi_biaya" class="form-ctrl-sima" value="{{ $maintenance->realisasi_biaya }}" min="0"/>
        </div>
        <div style="grid-column:span 2">
          <label class="form-label-sima">Catatan</label>
          <textarea name="catatan" class="form-ctrl-sima" rows="3">{{ $maintenance->catatan }}</textarea>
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
function submitEdit() {
  $('.invalid-feedback-sima').text(''); $('.form-ctrl-sima').removeClass('is-invalid');
  $.ajax({
    url: '{{ route('maintenance.update',$maintenance) }}', type: 'POST',
    data: $('#editMaintForm').serialize(),
    success: (res) => { simaToast('success', res.message); setTimeout(() => window.location = res.redirect, 800); },
    error: (xhr) => {
      if (xhr.status===422){ const e=xhr.responseJSON.errors; $.each(e,(f,m)=>{$(`[name="${f}"]`).addClass('is-invalid');$(`#err-${f}`).text(m[0]);}); simaToast('error','Periksa form'); }
      else simaToast('error','Terjadi kesalahan');
    }
  });
}
</script>
@endpush
