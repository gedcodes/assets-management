@extends('layouts.app')
@section('title', 'Pengaturan Situs')
@section('page-title', 'Pengaturan Situs')
@section('breadcrumb', 'Administrasi › Pengaturan Situs')

@php
    $logoFields = [
        ['field' => 'logo_on_light', 'key' => 'onLight', 'label' => 'Logo untuk latar terang', 'stage' => 'light',
         'hint' => 'Dipakai sidebar panel, halaman masuk, kop berita acara mutasi, dan laporan PDF.',
         'note' => 'Logo mendatar berlatar transparan (PNG), ± 600 × 150 px. Logo ini menggantikan lambang dan nama aplikasi di sidebar.'],
        ['field' => 'logo_on_dark', 'key' => 'onDark', 'label' => 'Logo untuk latar gelap', 'stage' => 'dark',
         'hint' => 'Dipakai header halaman publik aset (hasil scan QR).',
         'note' => 'Logo mendatar dengan teks terang, berlatar transparan (PNG), ± 600 × 150 px.'],
        ['field' => 'favicon', 'key' => 'favicon', 'label' => 'Ikon situs (favicon)', 'stage' => 'light',
         'hint' => 'Ikon pada tab peramban di semua halaman.',
         'note' => 'Harus persegi supaya tidak teregang; minimal 48 × 48 px.'],
    ];
@endphp

@section('content')
<div style="max-width:880px">
<div class="ph">
  <div><h1>Pengaturan Situs</h1><p>Identitas aplikasi, data perusahaan untuk kop dokumen, dan logo.</p></div>
</div>

{{-- ── Identitas & kontak ─────────────────────────────────────────── --}}
<form id="form-settings" novalidate>
  @csrf
  <input type="hidden" name="_method" value="PUT"/>
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title"><i class="bi bi-building me-1"></i> Identitas</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;margin-bottom:16px">
        <div>
          <label class="form-label-sima" for="brand_name">Nama Perusahaan <span style="color:var(--red)">*</span></label>
          <input type="text" class="form-ctrl-sima" name="brand[name]" id="brand_name" maxlength="120" value="{{ $values['brand']['name'] }}"/>
          <div class="invalid-feedback-sima" data-error-for="brand.name"></div>
          <div class="settings-hint">Tampil di sidebar, kop berita acara mutasi, dan laporan PDF.</div>
        </div>
        <div>
          <label class="form-label-sima" for="brand_short">Nama Aplikasi <span style="color:var(--red)">*</span></label>
          <input type="text" class="form-ctrl-sima" name="brand[short]" id="brand_short" maxlength="20" value="{{ $values['brand']['short'] }}"/>
          <div class="invalid-feedback-sima" data-error-for="brand.short"></div>
          <div class="settings-hint">Nama singkat di tab peramban, sidebar, dan halaman masuk.</div>
        </div>
      </div>
      <div style="margin-bottom:16px">
        <label class="form-label-sima" for="brand_tagline">Slogan</label>
        <input type="text" class="form-ctrl-sima" name="brand[tagline]" id="brand_tagline" maxlength="160" value="{{ $values['brand']['tagline'] }}"/>
        <div class="invalid-feedback-sima" data-error-for="brand.tagline"></div>
        <div class="settings-hint">Tampil di bawah nama aplikasi pada halaman masuk dan di header halaman publik aset.</div>
      </div>
      <div>
        <label class="form-label-sima" for="labels_footer_copyright">Teks Hak Cipta</label>
        <input type="text" class="form-ctrl-sima" name="labels[footer_copyright]" id="labels_footer_copyright" maxlength="160" value="{{ $values['labels']['footer_copyright'] }}"/>
        <div class="invalid-feedback-sima" data-error-for="labels.footer_copyright"></div>
        <div class="settings-hint">
          Baris paling bawah halaman masuk dan halaman publik aset. Tulis <code>:year</code> untuk tahun berjalan.
          Bila dikosongkan: “© {{ now()->year }} {{ $values['brand']['name'] ?: 'Nama Perusahaan' }}”.
        </div>
      </div>
    </div>
  </div>

  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title"><i class="bi bi-telephone me-1"></i> Kontak Perusahaan</div></div>
    <div class="card-body">
      <div style="margin-bottom:16px">
        <label class="form-label-sima" for="contact_address">Alamat</label>
        {{-- Editor sederhana. Isi textarea = HTML hasil editor; server
             menyaringnya lagi sebelum disimpan. --}}
        <div class="rich-editor" data-rich-editor>
          <div class="rich-editor-toolbar">
            <button type="button" class="btn-out btn-sm btn-ic" data-command="bold" title="Tebal"><i class="bi bi-type-bold"></i></button>
            <button type="button" class="btn-out btn-sm btn-ic" data-command="italic" title="Miring"><i class="bi bi-type-italic"></i></button>
            <span class="rich-editor-divider"></span>
            <button type="button" class="btn-out btn-sm btn-ic" data-command="insertUnorderedList" title="Daftar berbutir"><i class="bi bi-list-ul"></i></button>
            <button type="button" class="btn-out btn-sm btn-ic" data-command="insertOrderedList" title="Daftar bernomor"><i class="bi bi-list-ol"></i></button>
            <span class="rich-editor-divider"></span>
            <button type="button" class="btn-out btn-sm btn-ic" data-command="removeFormat" title="Hapus format"><i class="bi bi-eraser"></i></button>
          </div>
          <div class="rich-editor-body form-ctrl-sima" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Alamat">{!! \App\Support\RichText::clean($values['contact']['address']) !!}</div>
          <textarea class="d-none" name="contact[address]" id="contact_address">{{ $values['contact']['address'] }}</textarea>
        </div>
        <div class="invalid-feedback-sima" data-error-for="contact.address"></div>
        <div class="settings-hint">Dicetak pada kop berita acara mutasi dan laporan PDF. Bila kantor lebih dari satu, gunakan daftar berbutir: satu butir untuk satu alamat.</div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <label class="form-label-sima" for="contact_email">Email</label>
          <input type="email" class="form-ctrl-sima" name="contact[email]" id="contact_email" maxlength="190" value="{{ $values['contact']['email'] }}"/>
          <div class="invalid-feedback-sima" data-error-for="contact.email"></div>
        </div>
        <div>
          <label class="form-label-sima" for="contact_phone">Telepon</label>
          <input type="text" class="form-ctrl-sima" name="contact[phone]" id="contact_phone" maxlength="40" value="{{ $values['contact']['phone'] }}"/>
          <div class="invalid-feedback-sima" data-error-for="contact.phone"></div>
        </div>
      </div>
      <div class="settings-hint" style="margin-top:8px">Email dan telepon ikut dicetak pada kop dokumen dan di kaki halaman publik aset.</div>
    </div>
  </div>

  <div style="display:flex;justify-content:flex-end;margin-bottom:28px">
    <button type="submit" class="btn-brand" id="btn-settings"><i class="bi bi-floppy-fill"></i> Simpan Pengaturan</button>
  </div>
</form>

{{-- ── Logo & ikon ─────────────────────────────────────────────────── --}}
<form id="form-logo" novalidate enctype="multipart/form-data">
  @csrf
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title"><i class="bi bi-image me-1"></i> Logo dan Ikon</div></div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px">
        @foreach ($logoFields as $logo)
          @php $current = $logos[$logo['key']]; @endphp
          <div>
            <label class="form-label-sima" for="{{ $logo['field'] }}">{{ $logo['label'] }}</label>
            <div class="logo-stage logo-stage-{{ $logo['stage'] }}" data-stage-for="{{ $logo['field'] }}">
              @if ($current['url'])
                <img src="{{ $current['url'] }}" alt="{{ $logo['label'] }}"/>
              @else
                <span class="logo-stage-default"><i class="bi bi-boxes"></i> {{ $site['brand']['short'] }}</span>
              @endif
            </div>
            <div style="margin:8px 0">
              <span class="bdg {{ $current['custom'] ? 'bdg-done' : 'bdg-upcoming' }}">{{ $current['custom'] ? 'Unggahan sendiri' : 'Bawaan' }}</span>
            </div>
            <input type="file" class="form-ctrl-sima" id="{{ $logo['field'] }}" name="{{ $logo['field'] }}" accept=".png,.jpg,.jpeg,.webp" data-logo-input/>
            <div class="invalid-feedback-sima" data-error-for="{{ $logo['field'] }}"></div>
            <div class="settings-hint">{{ $logo['hint'] }}</div>
            <div class="settings-hint" style="color:var(--t3)">{{ $logo['note'] }}</div>
            @if ($current['custom'])
              <label class="settings-check">
                <input type="checkbox" value="1" name="reset_{{ $logo['field'] }}"/> Kembalikan ke bawaan
              </label>
            @endif
          </div>
        @endforeach
      </div>
      <div class="settings-hint" style="margin-top:16px">
        Format <code>png</code>, <code>jpg</code>, atau <code>webp</code>. Logo maksimal <code>2 MB</code> dengan lebar minimal
        <code>120 piksel</code>; ikon maksimal <code>1 MB</code>. Berkas <code>svg</code> tidak diterima.
      </div>
    </div>
  </div>
  <div style="display:flex;justify-content:flex-end;margin-bottom:28px">
    <button type="submit" class="btn-brand" id="btn-logo"><i class="bi bi-upload"></i> Simpan Logo</button>
  </div>
</form>

{{-- ── Latar halaman masuk ─────────────────────────────────────────── --}}
@php $bg = $loginBackground; @endphp
<form id="form-login-bg" novalidate enctype="multipart/form-data">
  @csrf
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title"><i class="bi bi-palette me-1"></i> Latar Halaman Masuk</div></div>
    <div class="card-body">
      <div class="login-bg-grid">
        <div>
          <label class="form-label-sima">Jenis Latar</label>
          <div class="bg-mode-switch">
            <label><input type="radio" name="mode" value="gradient" @checked($loginMode !== 'image')/> <i class="bi bi-circle-half"></i> Gradient</label>
            <label><input type="radio" name="mode" value="image" @checked($loginMode === 'image')/> <i class="bi bi-image"></i> Gambar</label>
          </div>
          <div class="invalid-feedback-sima" data-error-for="mode"></div>

          <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px">
            @foreach (['from' => 'Warna Awal', 'to' => 'Warna Akhir'] as $field => $label)
              <div>
                <label class="form-label-sima" for="bg_{{ $field }}">{{ $label }}</label>
                <div class="color-field">
                  <input type="color" value="{{ $bg[$field] }}" data-color-picker="{{ $field }}" aria-label="{{ $label }}"/>
                  <input type="text" class="form-ctrl-sima mono" name="{{ $field }}" id="bg_{{ $field }}" value="{{ $bg[$field] }}" maxlength="7" data-color-text="{{ $field }}"/>
                </div>
                <div class="invalid-feedback-sima" data-error-for="{{ $field }}"></div>
              </div>
            @endforeach
          </div>

          <div style="margin-top:14px">
            <label class="form-label-sima" for="bg_angle">Arah Gradient</label>
            <select class="form-ctrl-sima" name="angle" id="bg_angle">
              @foreach (\App\Support\LoginBackground::ANGLES as $value => $label)
                <option value="{{ $value }}" @selected((string) $bg['angle'] === (string) $value)>{{ $label }}</option>
              @endforeach
            </select>
            <div class="invalid-feedback-sima" data-error-for="angle"></div>
          </div>

          <div style="margin-top:14px">
            <div class="settings-hint" style="margin-bottom:6px">Contoh cepat:</div>
            <div class="bg-presets">
              @foreach ([
                  ['#eef1fc', '#c7cff5', 'Lembut'],
                  ['#5a67d8', '#805ad5', 'Indigo'],
                  ['#0f172a', '#334155', 'Malam'],
                  ['#0ea5e9', '#22c55e', 'Segar'],
                  ['#f97316', '#db2777', 'Senja'],
              ] as [$presetFrom, $presetTo, $presetName])
                <button type="button" class="bg-preset" title="{{ $presetName }}" data-from="{{ $presetFrom }}" data-to="{{ $presetTo }}"
                  style="background:linear-gradient(135deg,{{ $presetFrom }},{{ $presetTo }})"></button>
              @endforeach
            </div>
          </div>

          <div data-image-only style="margin-top:18px;padding-top:16px;border-top:1px dashed var(--b2)">
            <label class="form-label-sima" for="bg_image">Gambar Latar</label>
            <input type="file" class="form-ctrl-sima" id="bg_image" name="image" accept=".jpg,.jpeg,.png,.webp"/>
            <div class="invalid-feedback-sima" data-error-for="image"></div>
            <div class="settings-hint">Format jpg, png, atau webp; maksimal <code>4 MB</code>, lebar minimal <code>1280 px</code>. Disarankan foto lanskap ± 1920 × 1080 px.</div>
            @if ($bg['image'])
              <label class="settings-check"><input type="checkbox" name="reset_image" value="1"/> Hapus gambar tersimpan</label>
            @endif

            <label class="form-label-sima" for="bg_overlay" style="margin-top:14px">Kepekatan Lapisan Gradient: <span data-overlay-value>{{ $bg['overlay'] }}</span>%</label>
            <input type="range" name="overlay" id="bg_overlay" min="0" max="90" step="5" value="{{ $bg['overlay'] }}" style="width:100%"/>
            <div class="settings-hint">Warna gradient di atas dilapiskan ke gambar supaya logo dan teks tetap terbaca. 0% = gambar polos.</div>
          </div>
        </div>

        <div>
          <label class="form-label-sima">Pratinjau</label>
          <div class="login-preview {{ $bg['dark'] ? 'is-dark' : '' }}" id="login-preview"
               data-image="{{ $bg['image'] }}" style="background: {{ $bg['css'] }}">
            <div class="lp-logo">{{ $site['brand']['short'] }}</div>
            <div class="lp-sub">{{ $site['brand']['tagline'] }}</div>
            <div class="lp-card">
              <div class="lp-line" style="width:60%"></div>
              <div class="lp-line" style="width:85%;opacity:.5"></div>
              <div class="lp-input"></div>
              <div class="lp-input"></div>
              <div class="lp-btn"></div>
            </div>
            <div class="lp-sub" style="margin-top:10px">{{ \App\Support\Settings::copyright() }}</div>
          </div>
          <div class="settings-hint">Bila latar gelap, teks di luar kartu otomatis menjadi putih dan halaman masuk memakai <strong>logo untuk latar gelap</strong> (bila sudah diunggah).</div>
        </div>
      </div>
    </div>
  </div>
  <div style="display:flex;justify-content:flex-end">
    <button type="submit" class="btn-brand" id="btn-login-bg"><i class="bi bi-floppy-fill"></i> Simpan Latar</button>
  </div>
</form>
</div>
@endsection

@push('styles')
<style>
.settings-hint{font-size:12px;color:var(--t2);margin-top:5px;line-height:1.5}
.settings-hint code{font-size:11.5px;background:var(--s1);padding:1px 5px;border-radius:4px;color:var(--brand)}
.settings-check{display:flex;align-items:center;gap:6px;margin-top:10px;font-size:12.5px;color:var(--t2);cursor:pointer}
.logo-stage{display:flex;align-items:center;justify-content:center;height:110px;padding:16px;border-radius:10px;border:1px solid var(--b2)}
.logo-stage img{max-width:100%;max-height:100%;object-fit:contain}
.logo-stage-light{background:#fff}
.logo-stage-dark{background:var(--brand)}
.logo-stage-default{display:flex;align-items:center;gap:8px;font-weight:800;font-size:18px;color:var(--t1)}
.logo-stage-dark .logo-stage-default{color:#fff}
.rich-editor-toolbar{display:flex;align-items:center;gap:6px;margin-bottom:6px}
.rich-editor-toolbar .btn-ic.active{background:var(--brand-dim);color:var(--brand);border-color:var(--brand)}
.rich-editor-divider{width:1px;height:20px;margin:0 4px;background:var(--b2)}
.rich-editor-body{min-height:110px;max-height:320px;overflow-y:auto;line-height:1.55}
.rich-editor-body p{margin-bottom:6px}
.rich-editor-body ul,.rich-editor-body ol{margin-bottom:6px;padding-left:22px}
.rich-editor-body li + li{margin-top:4px}
.rich-editor-body > :last-child{margin-bottom:0}
.login-bg-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
@media (max-width:760px){.login-bg-grid{grid-template-columns:1fr}}
.bg-mode-switch{display:flex;gap:8px}
.bg-mode-switch label{flex:1;display:flex;align-items:center;gap:8px;padding:10px 12px;border:1.5px solid var(--b2);border-radius:8px;cursor:pointer;font-weight:600;font-size:13px;color:var(--t2)}
.bg-mode-switch label:has(input:checked){border-color:var(--brand);background:var(--brand-dim);color:var(--brand)}
.color-field{display:flex;gap:8px;align-items:center}
.color-field input[type=color]{width:42px;height:38px;padding:2px;border:1.5px solid var(--b2);border-radius:8px;background:#fff;cursor:pointer;flex-shrink:0}
.bg-presets{display:flex;gap:8px;flex-wrap:wrap}
.bg-preset{width:34px;height:34px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px var(--b2);cursor:pointer}
.bg-preset:hover{box-shadow:0 0 0 2px var(--brand)}
.login-preview{border-radius:12px;border:1px solid var(--b2);padding:22px 18px;min-height:300px;display:flex;flex-direction:column;align-items:center;justify-content:center;background-size:cover!important;background-position:center!important}
.lp-logo{font-weight:800;font-size:17px;color:#0f1729}
.lp-sub{font-size:10px;color:#8993b0;text-transform:uppercase;letter-spacing:.04em;margin-top:2px;text-align:center}
.login-preview.is-dark .lp-logo{color:#fff}
.login-preview.is-dark .lp-sub{color:rgba(255,255,255,.82)}
.lp-card{width:72%;background:#fff;border-radius:10px;padding:14px;margin-top:12px;box-shadow:0 4px 18px rgba(15,23,42,.12)}
.lp-line{height:7px;border-radius:4px;background:#0f1729;margin-bottom:6px}
.lp-input{height:14px;border-radius:5px;background:#f1f3f9;margin-top:8px}
.lp-btn{height:16px;border-radius:5px;background:#5a67d8;margin-top:10px}
</style>
@endpush

@push('scripts')
<script>
$(function () {
  /* Galat validasi Laravel memakai titik (brand.name); isian memakai
     kurung (brand[name]). Tempat pesannya ditandai data-error-for. */
  function clearErrors(form) {
    $(form).find('[data-error-for]').text('');
    $(form).find('.is-invalid').removeClass('is-invalid');
  }

  function showErrors(form, errors) {
    $.each(errors, function (key, messages) {
      var name = key.replace(/\.(\w+)/g, '[$1]');
      $(form).find('[name="' + name + '"]').addClass('is-invalid');
      $(form).find('[data-error-for="' + key + '"]').text(messages[0]);
    });
  }

  function submitForm(form, button, url, onDone) {
    clearErrors(form);
    var $button = $(button).prop('disabled', true);

    $.ajax({
      url: url, type: 'POST', data: new FormData(form),
      processData: false, contentType: false,
      success: onDone,
      error: function (xhr) {
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
          showErrors(form, xhr.responseJSON.errors);
          simaToast('error', 'Periksa kembali isian form');
        } else {
          simaToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan');
        }
      },
      complete: function () { $button.prop('disabled', false); }
    });
  }

  /* ── Editor sederhana untuk alamat: tebal, miring, daftar. Isi area
       sunting disalin ke textarea tersembunyi yang ikut terkirim. ── */
  $('[data-rich-editor]').each(function () {
    var $editor = $(this);
    var $body = $editor.find('.rich-editor-body');
    var $field = $editor.find('textarea');

    function sync() {
      $field.val($.trim($body.text()) === '' ? '' : $body.html());
      $editor.find('[data-command]').each(function () {
        var command = $(this).data('command');
        var active = false;
        if (command !== 'removeFormat') {
          try { active = document.queryCommandState(command); } catch (e) { active = false; }
        }
        $(this).toggleClass('active', active && $body.is(':focus'));
      });
    }

    try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (e) { /* server mengubah <div> ke <p> */ }

    // Jangan sampai tombol merebut fokus dan menghilangkan seleksi teks.
    $editor.on('mousedown', '[data-command]', function (e) { e.preventDefault(); });
    $editor.on('click', '[data-command]', function () {
      if (document.activeElement !== $body[0]) $body.trigger('focus');
      document.execCommand($(this).data('command'), false, null);
      sync();
    });

    // Tempelan dari Word atau situs lain masuk sebagai teks polos.
    $body.on('paste', function (e) {
      var clipboard = (e.originalEvent || e).clipboardData;
      if (!clipboard) return;
      e.preventDefault();
      document.execCommand('insertText', false, clipboard.getData('text/plain'));
    });

    $body.on('input keyup mouseup focus blur', sync);
    $('#form-settings').on('submit', sync);
  });

  $('#form-settings').on('submit', function (e) {
    e.preventDefault();
    submitForm(this, '#btn-settings', @json(route('settings.update')), function (res) {
      simaToast('success', res.message);
      // Nama aplikasi dan perusahaan dipakai sidebar dan judul tab.
      setTimeout(function () { window.location.reload(); }, 900);
    });
  });

  /* Pratinjau berkas yang dipilih sebelum disimpan. */
  $('[data-logo-input]').on('change', function () {
    var file = this.files && this.files[0];
    var $stage = $('[data-stage-for="' + this.name + '"]');
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function (ev) {
      $stage.empty().append($('<img>', { src: ev.target.result, alt: 'Pratinjau' }));
    };
    reader.readAsDataURL(file);
  });

  /* ── Latar halaman masuk: pratinjau langsung. Rumus gelap/terang sama
       dengan App\Support\LoginBackground::isDark(). ── */
  var $bgForm = $('#form-login-bg');
  var $preview = $('#login-preview');
  var previewImage = $preview.data('image') || null;

  function validHex(value) { return /^#[0-9a-fA-F]{6}$/.test(value); }

  function rgb(hex) {
    return [parseInt(hex.substr(1, 2), 16), parseInt(hex.substr(3, 2), 16), parseInt(hex.substr(5, 2), 16)];
  }

  function brightness(hex) {
    var c = rgb(hex);
    return 0.299 * c[0] + 0.587 * c[1] + 0.114 * c[2];
  }

  function renderPreview() {
    var mode = $bgForm.find('[name="mode"]:checked').val();
    var from = $bgForm.find('[name="from"]').val();
    var to = $bgForm.find('[name="to"]').val();
    var angle = $bgForm.find('[name="angle"]').val();
    var overlay = parseInt($bgForm.find('[name="overlay"]').val(), 10) / 100;

    $bgForm.find('[data-image-only]').toggle(mode === 'image');
    $('[data-overlay-value]').text(Math.round(overlay * 100));

    if (!validHex(from) || !validHex(to)) return;

    var css;
    if (mode === 'image' && previewImage) {
      var a = rgb(from), b = rgb(to);
      css = 'linear-gradient(' + angle + 'deg, rgba(' + a.join(',') + ',' + overlay + '), rgba(' + b.join(',') + ',' + overlay + ')), url("' + previewImage + '") center / cover no-repeat';
    } else {
      css = 'linear-gradient(' + angle + 'deg, ' + from + ', ' + to + ')';
    }

    $preview.css('background', css);
    $preview.toggleClass('is-dark', (brightness(from) + brightness(to)) / 2 < 150);
  }

  // Pemilih warna dan isian teks heksadesimal saling menyalin.
  $bgForm.on('input', '[data-color-picker]', function () {
    $bgForm.find('[data-color-text="' + $(this).data('color-picker') + '"]').val(this.value);
    renderPreview();
  });
  $bgForm.on('input', '[data-color-text]', function () {
    if (validHex(this.value)) $bgForm.find('[data-color-picker="' + $(this).data('color-text') + '"]').val(this.value);
    renderPreview();
  });
  $bgForm.on('click', '.bg-preset', function () {
    var from = $(this).data('from'), to = $(this).data('to');
    $bgForm.find('[name="from"], [data-color-picker="from"]').val(from);
    $bgForm.find('[name="to"], [data-color-picker="to"]').val(to);
    renderPreview();
  });
  $bgForm.on('change input', '[name="mode"], [name="angle"], [name="overlay"]', renderPreview);
  $bgForm.on('change', '[name="image"]', function () {
    var file = this.files && this.files[0];
    if (file) previewImage = URL.createObjectURL(file);
    renderPreview();
  });
  renderPreview();

  $bgForm.on('submit', function (e) {
    e.preventDefault();
    submitForm(this, '#btn-login-bg', @json(route('settings.login-background.update')), function (res) {
      simaToast('success', res.message);
      setTimeout(function () { window.location.reload(); }, 900);
    });
  });

  $('#form-logo').on('submit', function (e) {
    e.preventDefault();
    submitForm(this, '#btn-logo', @json(route('settings.logo.update')), function (res) {
      simaToast(res.changed ? 'success' : 'info', res.message);
      // Logo baru juga dipakai sidebar dan favicon, jadi halaman dimuat ulang.
      if (res.changed) setTimeout(function () { window.location.reload(); }, 900);
    });
  });
});
</script>
@endpush
