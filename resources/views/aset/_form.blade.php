{{-- resources/views/aset/create.blade.php --}}
@extends('layouts.app')
@section('title','Tambah Aset')
@section('page-title','Tambah Aset Baru')
@section('breadcrumb','Aset › Tambah')
@section('content')
@include('aset._form', ['aset' => new App\Models\Aset, 'action' => route('aset.store'), 'method' => 'POST'])
@endsection

---

{{-- resources/views/aset/edit.blade.php --}}
@extends('layouts.app')
@section('title','Edit Aset')
@section('page-title','Edit Aset')
@section('breadcrumb','Aset › Edit')
@section('content')
@include('aset._form', ['action' => route('aset.update',$aset), 'method' => 'PUT'])
@endsection

---

{{-- resources/views/aset/_form.blade.php --}}
<div style="max-width:860px">
<div class="ph">
  <div>
    <h1>{{ $aset->exists ? 'Edit Aset' : 'Tambah Aset Baru' }}</h1>
    <p>{{ $aset->exists ? 'Perbarui informasi aset di bawah.' : 'Isi data aset yang akan diregistrasi.' }}</p>
  </div>
  <div class="ph-right"><a href="{{ route('aset.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
  @csrf
  @if(isset($method) && $method !== 'POST') @method($method) @endif

  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Identitas Aset</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Kode Aset</label>
          <input type="text" name="kode" class="form-ctrl-sima" placeholder="AST-001 (otomatis jika kosong)"
                 value="{{ old('kode',$aset->kode) }}" style="text-transform:uppercase"/>
          @error('kode')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="form-label-sima">Nama Aset <span style="color:var(--red)">*</span></label>
          <input type="text" name="nama" class="form-ctrl-sima" placeholder="Nama lengkap aset"
                 value="{{ old('nama',$aset->nama) }}" required/>
          @error('nama')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima">Merek / Vendor</label>
          <input type="text" name="merek" class="form-ctrl-sima" placeholder="Dell, Toyota, dsb."
                 value="{{ old('merek',$aset->merek) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Nomor Seri</label>
          <input type="text" name="nomor_seri" class="form-ctrl-sima" placeholder="SN/Serial Number"
                 value="{{ old('nomor_seri',$aset->nomor_seri) }}"/>
        </div>
      </div>
      <div>
        <label class="form-label-sima">Deskripsi / Spesifikasi</label>
        <textarea name="deskripsi" class="form-ctrl-sima" rows="3"
                  placeholder="Deskripsi teknis atau spesifikasi aset...">{{ old('deskripsi',$aset->deskripsi) }}</textarea>
      </div>
    </div>
  </div>

  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Klasifikasi & Lokasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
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
          @error('kategori_id')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="form-label-sima">Lokasi <span style="color:var(--red)">*</span></label>
          <select name="lokasi_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Lokasi —</option>
            @foreach($lokasi as $l)
              <option value="{{ $l->id }}" {{ old('lokasi_id',$aset->lokasi_id)===$l->id?'selected':'' }}>{{ $l->nama }}</option>
            @endforeach
          </select>
          @error('lokasi_id')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="form-label-sima">Kondisi <span style="color:var(--red)">*</span></label>
          <select name="kondisi_id" class="form-ctrl-sima" required>
            <option value="">— Pilih Kondisi —</option>
            @foreach($kondisi as $c)
              <option value="{{ $c->id }}" {{ old('kondisi_id',$aset->kondisi_id)===$c->id?'selected':'' }}>{{ $c->label }}</option>
            @endforeach
          </select>
          @error('kondisi_id')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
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

  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Nilai & Depresiasi</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
        <div>
          <label class="form-label-sima">Nilai Perolehan (Rp) <span style="color:var(--red)">*</span></label>
          <input type="number" name="nilai_perolehan" class="form-ctrl-sima" placeholder="18500000" min="0" step="1000"
                 value="{{ old('nilai_perolehan',$aset->nilai_perolehan) }}" required/>
          @error('nilai_perolehan')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="form-label-sima">Nilai Sisa / Residu (Rp)</label>
          <input type="number" name="nilai_sisa" class="form-ctrl-sima" placeholder="0" min="0" step="1000"
                 value="{{ old('nilai_sisa',$aset->nilai_sisa ?? 0) }}"/>
        </div>
        <div>
          <label class="form-label-sima">Tanggal Perolehan <span style="color:var(--red)">*</span></label>
          <input type="date" name="tanggal_perolehan" class="form-ctrl-sima"
                 value="{{ old('tanggal_perolehan', $aset->tanggal_perolehan?->format('Y-m-d')) }}" required/>
          @error('tanggal_perolehan')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="form-label-sima">Umur Manfaat (Tahun) <span style="color:var(--red)">*</span></label>
          <input type="number" name="umur_manfaat" class="form-ctrl-sima" placeholder="4" min="1" max="50"
                 value="{{ old('umur_manfaat',$aset->umur_manfaat ?? 4) }}" required/>
          @error('umur_manfaat')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
      </div>
      <div style="margin-top:12px;padding:10px 14px;background:var(--brand-dim);border-radius:8px;font-size:12.5px;color:var(--brand)">
        <i class="bi bi-info-circle-fill me-2"></i>
        Metode depresiasi ditentukan otomatis berdasarkan kategori yang dipilih. Kalkulasi dijalankan otomatis setelah aset disimpan.
      </div>
    </div>
  </div>

  <div style="display:flex;gap:10px">
    <button type="submit" class="btn-brand"><i class="bi bi-floppy-fill"></i> {{ $aset->exists ? 'Simpan Perubahan' : 'Daftarkan Aset' }}</button>
    <a href="{{ route('aset.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
