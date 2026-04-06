@extends('layouts.app')
@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page-title', $kategori->exists ? 'Edit Kategori Aset' : 'Tambah Kategori Aset')
@section('breadcrumb', 'Master Data › Kategori Aset › ' . ($kategori->exists ? 'Edit' : 'Tambah'))

@section('content')
<div style="max-width:760px">

<div class="ph">
  <div>
    <h1>{{ $kategori->exists ? 'Edit' : 'Tambah' }} Kategori Aset</h1>
    <p>Tentukan juga metode depresiasi yang digunakan untuk kategori ini.</p>
  </div>
  <div class="ph-right">
    <a href="{{ route('master.kategori.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div>

<form method="POST" action="{{ $kategori->exists ? route('master.kategori.update',$kategori) : route('master.kategori.store') }}">
  @csrf
  @if($kategori->exists) @method('PUT') @endif

  <div class="card-sima" style="margin-bottom:20px">
    <div class="card-hd"><div class="card-title">Informasi Kategori</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:16px">
        <div>
          <label class="form-label-sima">Kode Kategori <span style="color:var(--red)">*</span></label>
          <input type="text" name="kode" class="form-ctrl-sima" placeholder="ELK" maxlength="10"
                 value="{{ old('kode',$kategori->kode) }}" required style="text-transform:uppercase"/>
          @error('kode')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="form-label-sima">Nama Kategori <span style="color:var(--red)">*</span></label>
          <input type="text" name="nama" class="form-ctrl-sima" placeholder="Elektronik"
                 value="{{ old('nama',$kategori->nama) }}" required/>
          @error('nama')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
        </div>
      </div>
      <div style="margin-top:16px">
        <label class="form-label-sima">Keterangan</label>
        <textarea name="keterangan" class="form-ctrl-sima" rows="2"
                  placeholder="Deskripsi singkat kategori aset ini...">{{ old('keterangan',$kategori->keterangan) }}</textarea>
      </div>
    </div>
  </div>

  {{-- Depresiasi Section --}}
  <div class="card-sima" style="margin-bottom:20px">
    <div class="card-hd">
      <div><div class="card-title">Metode Depresiasi</div><div class="card-sub">Pilih metode yang sesuai untuk kategori ini</div></div>
    </div>
    <div class="card-body">

      {{-- Method selector cards --}}
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:20px" id="methodCards">

        {{-- Garis Lurus --}}
        <label for="m_gl" style="cursor:pointer">
          <input type="radio" name="metode_depresiasi" id="m_gl" value="garis_lurus" style="display:none"
                 {{ old('metode_depresiasi',$kategori->metode_depresiasi ?? 'garis_lurus') === 'garis_lurus' ? 'checked' : '' }}
                 onchange="updateMethodCard()"/>
          <div class="method-card" id="card_gl">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px">
              <div style="width:38px;height:38px;background:var(--green-dim);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--green)">
                <i class="bi bi-dash-lg"></i>
              </div>
              <span class="bdg bdg-done method-badge">Dipilih</span>
            </div>
            <div style="font-weight:800;font-size:14px;margin-bottom:5px">Garis Lurus</div>
            <div style="font-size:11.5px;color:var(--t2);margin-bottom:10px;font-style:italic">Straight-Line Method</div>
            <div style="font-size:12.5px;color:var(--t2);line-height:1.6;margin-bottom:12px">
              Beban depresiasi <strong>sama setiap tahun</strong> sepanjang umur manfaat aset.
            </div>
            <div style="background:var(--s1);border-radius:8px;padding:10px;font-family:'JetBrains Mono',monospace;font-size:11.5px;color:var(--t2);line-height:1.8">
              Beban = (Nilai − Sisa) ÷ Umur<br>
              <span style="color:var(--green);font-weight:700">Tarif = 100% ÷ Umur Manfaat</span>
            </div>
            <div style="margin-top:10px;font-size:12px;color:var(--t3)">
              <i class="bi bi-check-circle-fill" style="color:var(--green)"></i>
              Cocok untuk: <strong>Furniture, Bangunan, Peralatan</strong>
            </div>
          </div>
        </label>

        {{-- Saldo Menurun --}}
        <label for="m_sm" style="cursor:pointer">
          <input type="radio" name="metode_depresiasi" id="m_sm" value="saldo_menurun" style="display:none"
                 {{ old('metode_depresiasi',$kategori->metode_depresiasi) === 'saldo_menurun' ? 'checked' : '' }}
                 onchange="updateMethodCard()"/>
          <div class="method-card" id="card_sm">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px">
              <div style="width:38px;height:38px;background:var(--brand-dim);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;color:var(--brand)">
                <i class="bi bi-arrow-down-right"></i>
              </div>
              <span class="bdg bdg-upcoming method-badge" style="display:none">Dipilih</span>
            </div>
            <div style="font-weight:800;font-size:14px;margin-bottom:5px">Saldo Menurun</div>
            <div style="font-size:11.5px;color:var(--t2);margin-bottom:10px;font-style:italic">Declining Balance Method</div>
            <div style="font-size:12.5px;color:var(--t2);line-height:1.6;margin-bottom:12px">
              Beban depresiasi <strong>besar di awal, makin kecil</strong> seiring waktu.
            </div>
            <div style="background:var(--s1);border-radius:8px;padding:10px;font-family:'JetBrains Mono',monospace;font-size:11.5px;color:var(--t2);line-height:1.8">
              Beban = Nilai Buku × Tarif %<br>
              <span style="color:var(--brand);font-weight:700">Nilai buku ↓ setiap tahun</span>
            </div>
            <div style="margin-top:10px;font-size:12px;color:var(--t3)">
              <i class="bi bi-check-circle-fill" style="color:var(--brand)"></i>
              Cocok untuk: <strong>Elektronik, Kendaraan, Teknologi</strong>
            </div>
          </div>
        </label>

      </div>

      {{-- Tarif --}}
      <div id="tarifSection">
        <label class="form-label-sima">
          Tarif Depresiasi (%) <span style="color:var(--red)">*</span>
          <span id="tarifHint" style="font-weight:400;letter-spacing:0;text-transform:none;color:var(--t3);margin-left:6px"></span>
        </label>
        <div style="display:flex;align-items:center;gap:12px">
          <input type="number" name="tarif_depresiasi" id="tarifInput" class="form-ctrl-sima"
                 min="1" max="100" step="0.5" style="max-width:160px"
                 value="{{ old('tarif_depresiasi',$kategori->tarif_depresiasi ?? 25) }}" required/>
          <span style="font-size:13px;color:var(--t2)">% per tahun</span>
          <button type="button" onclick="setTarif()" class="btn-out btn-sm" id="btnAutoTarif" style="display:none">
            <i class="bi bi-magic"></i> Hitung otomatis
          </button>
        </div>
        <div id="tarifInfo" style="margin-top:8px;font-size:12.5px;color:var(--t3)"></div>
        @error('tarif_depresiasi')<div style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</div>@enderror
      </div>

    </div>
  </div>

  <div style="display:flex;gap:10px">
    <button type="submit" class="btn-brand"><i class="bi bi-floppy-fill"></i> {{ $kategori->exists ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
    <a href="{{ route('master.kategori.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>

<style>
.method-card{
  border:2px solid var(--b1);border-radius:12px;padding:18px;
  transition:all 200ms;background:var(--s0);
}
.method-card.selected-gl{border-color:var(--green);background:rgba(56,161,105,.04);box-shadow:0 0 0 3px rgba(56,161,105,.12)}
.method-card.selected-sm{border-color:var(--brand);background:rgba(90,103,216,.04);box-shadow:0 0 0 3px var(--brand-dim)}
</style>

@push('scripts')
<script>
function updateMethodCard() {
  const isGL = document.getElementById('m_gl').checked;
  const cardGL = document.getElementById('card_gl');
  const cardSM = document.getElementById('card_sm');
  const badgeGL = cardGL.querySelector('.method-badge');
  const badgeSM = cardSM.querySelector('.method-badge');
  const hint    = document.getElementById('tarifHint');
  const info    = document.getElementById('tarifInfo');
  const btnAuto = document.getElementById('btnAutoTarif');

  cardGL.className = 'method-card' + (isGL ? ' selected-gl' : '');
  cardSM.className = 'method-card' + (!isGL ? ' selected-sm' : '');
  badgeGL.style.display = isGL ? '' : 'none';
  badgeSM.style.display = !isGL ? '' : 'none';

  if (isGL) {
    hint.textContent = '— untuk garis lurus: 100 ÷ umur manfaat (contoh: 4 thn = 25%)';
    info.textContent = 'Contoh: aset umur 4 tahun → tarif = 25% → beban Rp 4.625.000/thn dari Rp 18.5jt';
    btnAuto.style.display = '';
  } else {
    hint.textContent = '— untuk saldo menurun: umumnya 2× tarif garis lurus (contoh: 25% → 50%)';
    info.textContent = 'Contoh: Laptop Rp 18.5jt, tarif 50% → thn 1: Rp 9.25jt, thn 2: Rp 4.625jt, dst.';
    btnAuto.style.display = 'none';
  }
}

function setTarif() {
  // Untuk garis lurus, contoh umur default 4 thn = 25%
  const common = [4, 5, 8, 10, 20];
  const v = prompt('Masukkan umur manfaat (tahun) untuk menghitung tarif otomatis:','4');
  if (v && !isNaN(v) && v > 0) {
    document.getElementById('tarifInput').value = (100/v).toFixed(2);
  }
}

// Init on load
updateMethodCard();
// Handle card click
document.querySelectorAll('.method-card').forEach((card,i) => {
  card.addEventListener('click', () => {
    document.querySelectorAll('input[name="metode_depresiasi"]')[i].checked = true;
    updateMethodCard();
  });
});
</script>
@endpush
@endsection
