<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cetak Banyak QR Code — {{ $site['brand']['short'] }}</title>
<link rel="icon" href="{{ $favicon }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    :root { --brand:#5a67d8; --t1:#1a202c; --t2:#5f6b85; --b1:#e2e6f0; --green:#2f855a; --yellow:#b7791f; --red:#e53e3e; }
    * { box-sizing: border-box; }
    [hidden] { display: none !important; }
    body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: #f1f3f9; padding: 20px; margin: 0; color: var(--t1); }
    .print-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; max-width: 1000px; margin: 0 auto; }
    .qr-card { background: #fff; padding: 15px; border-radius: 8px; text-align: center; border: 1px solid #ccc; page-break-inside: avoid; }
    .qr-title { font-weight: bold; font-size: 14px; margin-top: 10px; }
    .qr-kode { font-family: monospace; font-size: 12px; color: #555; }

    /* ── Toolbar ── */
    .toolbar { max-width: 1000px; margin: 0 auto 20px; background: #fff; border: 1px solid var(--b1); border-radius: 10px; padding: 12px 14px; display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .toolbar .judul { font-weight: 700; margin-right: auto; }
    .toolbar .judul small { display: block; font-weight: 500; color: var(--t2); font-size: 12px; }
    .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 14px; font: inherit; font-weight: 600; font-size: 13.5px; border-radius: 7px; border: 1px solid transparent; cursor: pointer; background: #eef0f7; color: var(--t1); }
    .btn:disabled { opacity: .55; cursor: not-allowed; }
    .btn-primary { background: var(--brand); color: #fff; }
    .btn-ghost { background: transparent; border-color: var(--b1); }
    .btn-danger { color: var(--red); }
    .btn-sm { padding: 6px 10px; font-size: 12.5px; }
    .chip { display: inline-flex; align-items: center; gap: 6px; padding: 6px 11px; border-radius: 999px; font-size: 12.5px; font-weight: 600; border: 1px solid var(--b1); background: #f7f8fc; cursor: pointer; color: var(--t2); }
    .chip.hijau { background: #e6f4ec; border-color: #b7dfc7; color: var(--green); }
    .chip.kuning { background: #fdf3e1; border-color: #f2d59b; color: var(--yellow); }

    .progres { max-width: 1000px; margin: -10px auto 20px; display: none; align-items: center; gap: 12px; background: #eef0fd; border: 1px solid #cfd5f7; border-radius: 10px; padding: 10px 14px; font-size: 13.5px; }
    .progres.tampil { display: flex; }
    .progres .bar { flex: 1; height: 6px; background: #d9ddf6; border-radius: 3px; overflow: hidden; }
    .progres .bar > i { display: block; height: 100%; width: 0; background: var(--brand); transition: width .2s; }

    /* ── Panel printer ── */
    dialog { border: none; border-radius: 12px; padding: 0; width: min(460px, calc(100vw - 24px)); box-shadow: 0 20px 50px rgba(20,25,60,.25); }
    dialog::backdrop { background: rgba(20,25,60,.35); }
    .dlg-head { display: flex; align-items: center; justify-content: space-between; padding: 14px 18px; border-bottom: 1px solid var(--b1); font-weight: 700; }
    .dlg-head button { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--t2); }
    .dlg-body { padding: 16px 18px 18px; display: grid; gap: 16px; font-size: 13.5px; }
    .pesan { border-radius: 8px; padding: 10px 12px; line-height: 1.5; }
    .pesan-kuning { background: #fdf3e1; border: 1px solid #f2d59b; }
    .pesan ol { margin: 6px 0; padding-left: 20px; }
    .pesan code { background: rgba(0,0,0,.06); padding: 1px 4px; border-radius: 4px; font-size: 12px; word-break: break-all; }
    .status { display: flex; gap: 10px; align-items: flex-start; border-radius: 8px; padding: 10px 12px; background: #f7f8fc; border: 1px solid var(--b1); }
    .status i { font-size: 20px; }
    .status small { display: block; color: var(--t2); }
    .status.hijau { background: #e6f4ec; border-color: #b7dfc7; }
    .status.kuning { background: #fdf3e1; border-color: #f2d59b; }
    .aksi { display: flex; flex-wrap: wrap; gap: 8px; }
    .field-label { font-weight: 600; margin-bottom: 6px; display: block; }
    .field-help { color: var(--t2); font-size: 12px; margin-top: 4px; }
    .segmen { display: flex; flex-wrap: wrap; gap: 6px; }
    .segmen .btn[aria-checked="true"] { background: var(--brand); color: #fff; }
    .stepper { display: inline-flex; align-items: center; gap: 8px; }
    .stepper output { min-width: 28px; text-align: center; font-weight: 700; }
    .switch { display: flex; align-items: center; gap: 8px; cursor: pointer; }

    /* ── Toast ── */
    #toast { position: fixed; top: 16px; right: 16px; z-index: 50; display: grid; gap: 8px; }
    .toast { background: #1a202c; color: #fff; padding: 10px 14px; border-radius: 8px; font-size: 13px; max-width: 340px; box-shadow: 0 8px 24px rgba(0,0,0,.2); }
    .toast.galat { background: var(--red); }
    .toast.sukses { background: var(--green); }

    @media print {
        body { background: white; padding: 0; }
        .no-print { display: none !important; }
        .qr-card { border: 1px dashed #aaa; box-shadow: none; }
    }
</style>
</head>
<body>

<div class="toolbar no-print">
    <div class="judul">
        Cetak Stiker QR
        <small>{{ $aset->count() }} aset dipilih</small>
    </div>
    <button type="button" class="chip" id="chip-printer" title="Pengaturan printer">
        <i class="bi bi-printer"></i> <span>Printer: browser</span>
    </button>
    <button type="button" class="btn btn-primary" id="btn-cetak-bt">
        <i class="bi bi-bluetooth"></i> Cetak ke Printer Bluetooth
    </button>
    <button type="button" class="btn btn-ghost" onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak lewat Browser
    </button>
</div>

<div class="progres no-print" id="progres" role="status" aria-live="polite">
    <span id="progres-teks">Mencetak…</span>
    <div class="bar"><i id="progres-bar"></i></div>
    <button type="button" class="btn btn-sm btn-ghost" id="btn-hentikan">Hentikan</button>
</div>

<div class="print-container">
    @foreach($aset as $a)
    <div class="qr-card">
        {!! QrCode::size(120)->generate(route('aset.public', $a->kode)) !!}
        <div class="qr-title">{{ \Illuminate\Support\Str::limit($a->nama, 20) }}</div>
        <div class="qr-kode">{{ $a->kode }}</div>
    </div>
    @endforeach
</div>

<dialog id="dlg-printer" class="no-print" aria-labelledby="dlg-judul">
    <div class="dlg-head">
        <span id="dlg-judul">Printer stiker</span>
        <button type="button" data-tutup aria-label="Tutup">&times;</button>
    </div>
    <div class="dlg-body">
        {{-- HTTP biasa di alamat jaringan: Chrome mematikan Web Bluetooth. --}}
        <div class="pesan pesan-kuning" id="info-https" hidden>
            <p style="margin:0 0 6px">
                Printer Bluetooth hanya bisa dipakai di alamat <strong>HTTPS</strong> atau
                <strong>localhost</strong>. Alamat <code data-asal></code> masih HTTP biasa,
                jadi Chrome mematikan Bluetooth dan stiker dicetak lewat dialog browser.
            </p>
            <strong>Cara mengaktifkan di perangkat ini:</strong>
            <ol>
                <li>Buka <code>chrome://flags/#unsafely-treat-insecure-origin-as-secure</code> di tab baru.</li>
                <li>Isi kotaknya dengan <code data-asal></code>, lalu ubah menjadi <strong>Enabled</strong>.</li>
                <li>Tekan <strong>Relaunch</strong>, lalu buka lagi halaman ini.</li>
            </ol>
            <div class="aksi">
                <button type="button" class="btn btn-sm" data-salin="chrome://flags/#unsafely-treat-insecure-origin-as-secure">Salin alamat flags</button>
                <button type="button" class="btn btn-sm" data-salin-asal>Salin alamat ini</button>
            </div>
        </div>

        <p class="pesan pesan-kuning" id="info-tidak-didukung" hidden style="margin:0">
            Browser ini tidak mendukung Web Bluetooth, jadi stiker dicetak lewat dialog cetak
            browser. Untuk printer thermal Bluetooth, buka halaman ini di <strong>Chrome</strong>
            atau <strong>Edge</strong>.
        </p>

        <div id="panel-bt" hidden style="display:grid;gap:16px">
            <div class="status" id="status-printer">
                <i class="bi bi-printer"></i>
                <div><strong id="status-nama">Belum ada printer Bluetooth</strong><small id="status-ket">Stiker dicetak lewat dialog cetak browser.</small></div>
            </div>

            <div class="aksi">
                <button type="button" class="btn btn-primary" data-aksi="pilih" id="btn-pilih">Pilih printer Bluetooth</button>
                <button type="button" class="btn btn-primary" data-aksi="sambung" id="btn-sambung">Sambungkan</button>
                <button type="button" class="btn" data-aksi="uji" id="btn-uji">Cetak uji</button>
                <button type="button" class="btn" data-aksi="putuskan" id="btn-putuskan">Putuskan</button>
                <button type="button" class="btn btn-ghost" data-aksi="pilih" id="btn-ganti">Ganti printer</button>
                <button type="button" class="btn btn-ghost btn-danger" data-aksi="lupakan" id="btn-lupakan">Lupakan</button>
            </div>

            <div id="pengaturan" style="display:grid;gap:14px">
                <div>
                    <span class="field-label" id="lbl-lebar">Lebar kertas</span>
                    <div class="segmen" role="radiogroup" aria-labelledby="lbl-lebar" data-pilihan="lebar">
                        <button type="button" class="btn btn-sm" role="radio" data-nilai="32">58 mm · 32 kolom</button>
                        <button type="button" class="btn btn-sm" role="radio" data-nilai="48">80 mm · 48 kolom</button>
                    </div>
                </div>
                <div>
                    <span class="field-label" id="lbl-qr">Ukuran QR</span>
                    <div class="segmen" role="radiogroup" aria-labelledby="lbl-qr" data-pilihan="ukuranQr">
                        <button type="button" class="btn btn-sm" role="radio" data-nilai="kecil">Kecil ±2 cm</button>
                        <button type="button" class="btn btn-sm" role="radio" data-nilai="sedang">Sedang ±2,8 cm</button>
                        <button type="button" class="btn btn-sm" role="radio" data-nilai="besar">Besar ±3,6 cm</button>
                    </div>
                </div>
                <div>
                    <span class="field-label" id="lbl-umpan">Jarak sobek (kertas kosong di bawah stiker)</span>
                    <div class="stepper" role="group" aria-labelledby="lbl-umpan">
                        <button type="button" class="btn btn-sm" data-langkah="umpan" data-arah="-1" aria-label="Kurangi">−</button>
                        <output id="nilai-umpan">3</output>
                        <button type="button" class="btn btn-sm" data-langkah="umpan" data-arah="1" aria-label="Tambah">+</button>
                        <span style="color:var(--t2)">baris</span>
                    </div>
                    <div class="field-help">Setel dengan Cetak uji: baris "Jarak sobek" harus tepat lolos dari batas sobek.</div>
                </div>
                <div>
                    <span class="field-label" id="lbl-salinan">Salinan per aset</span>
                    <div class="stepper" role="group" aria-labelledby="lbl-salinan">
                        <button type="button" class="btn btn-sm" data-langkah="salinan" data-arah="-1" aria-label="Kurangi">−</button>
                        <output id="nilai-salinan">1</output>
                        <button type="button" class="btn btn-sm" data-langkah="salinan" data-arah="1" aria-label="Tambah">+</button>
                    </div>
                </div>
                <label class="switch">
                    <input type="checkbox" id="cek-lokasi"> Cetak nama lokasi di bawah kode
                </label>
            </div>
        </div>
    </div>
</dialog>

<div id="toast" class="no-print" aria-live="polite"></div>

<script>
    window.SIMA_STIKER = {
        judul: @json($site['brand']['short']),
        daftar: @json($stiker),
    };
</script>
<script src="{{ asset('js/sima-escpos.js') }}?v={{ filemtime(public_path('js/sima-escpos.js')) }}"></script>
<script src="{{ asset('js/sima-printer.js') }}?v={{ filemtime(public_path('js/sima-printer.js')) }}"></script>
<script>
(function () {
    'use strict';

    var P = window.SimaPrinter;
    var DATA = window.SIMA_STIKER;
    var $ = function (sel) { return document.querySelector(sel); };
    var $$ = function (sel) { return Array.prototype.slice.call(document.querySelectorAll(sel)); };

    /* ── Toast ── */
    function toast(jenis, teks) {
        var el = document.createElement('div');
        el.className = 'toast ' + jenis;
        el.textContent = teks;
        $('#toast').appendChild(el);
        setTimeout(function () { el.remove(); }, jenis === 'galat' ? 6000 : 3500);
    }

    var sibuk = false;
    async function jalankan(kerja, pesanSukses) {
        sibuk = true;
        render(P.keadaan());
        try {
            await kerja();
            if (pesanSukses) toast('sukses', pesanSukses);
        } catch (e) {
            toast('galat', e && e.message ? e.message : 'Printer tidak dapat digunakan.');
        } finally {
            sibuk = false;
            render(P.keadaan());
        }
    }

    /* ── Tampilan mengikuti keadaan printer ── */
    function render(s) {
        var warna = !s.dipasang ? '' : (s.status === 'tersambung' ? 'hijau' : 'kuning');
        var ikon = !s.dipasang ? 'bi-printer'
            : s.status === 'tersambung' ? 'bi-bluetooth'
            : s.status === 'menyambung' ? 'bi-arrow-repeat' : 'bi-exclamation-triangle';
        var label = !s.dipasang ? 'Printer: browser'
            : s.status === 'tersambung' ? s.nama
            : s.status === 'menyambung' ? 'Menyambung…' : s.nama + ' (terputus)';

        var chip = $('#chip-printer');
        chip.className = 'chip ' + warna;
        chip.innerHTML = '<i class="bi ' + ikon + '"></i> ';
        var span = document.createElement('span');
        span.textContent = label;
        chip.appendChild(span);

        $('#info-https').hidden = !( !s.didukung && s.butuhHttps );
        $('#info-tidak-didukung').hidden = !( !s.didukung && !s.butuhHttps );
        $('#panel-bt').hidden = !s.didukung;

        var st = $('#status-printer');
        st.className = 'status ' + warna;
        st.querySelector('i').className = 'bi ' + ikon;
        $('#status-nama').textContent = s.dipasang ? s.nama : 'Belum ada printer Bluetooth';
        $('#status-ket').textContent = !s.dipasang ? 'Stiker dicetak lewat dialog cetak browser.'
            : s.status === 'tersambung' ? 'Tersambung. Tombol Cetak langsung mencetak ke printer ini.'
            : s.status === 'menyambung' ? 'Menyambung…' : 'Terputus. Akan disambung lagi saat mencetak.';

        $('#btn-pilih').hidden = s.dipasang;
        $('#btn-sambung').hidden = !s.dipasang || s.status === 'tersambung';
        $('#btn-uji').hidden = !s.dipasang;
        $('#btn-putuskan').hidden = !s.dipasang || s.status !== 'tersambung';
        $('#btn-ganti').hidden = !s.dipasang;
        $('#btn-lupakan').hidden = !s.dipasang;

        $$('[data-pilihan]').forEach(function (grup) {
            var nilai = String(s[grup.dataset.pilihan]);
            grup.querySelectorAll('[data-nilai]').forEach(function (b) {
                b.setAttribute('aria-checked', b.dataset.nilai === nilai ? 'true' : 'false');
            });
        });
        $('#nilai-umpan').textContent = s.umpan;
        $('#nilai-salinan').textContent = s.salinan;
        $('#cek-lokasi').checked = s.lokasi;

        var kunci = sibuk || s.mencetak;
        $$('#dlg-printer [data-aksi], #dlg-printer [data-langkah], #dlg-printer [data-nilai], #cek-lokasi')
            .forEach(function (b) { b.disabled = kunci; });

        var btn = $('#btn-cetak-bt');
        btn.disabled = s.mencetak;
        btn.innerHTML = s.mencetak
            ? '<i class="bi bi-hourglass-split"></i> Mencetak…'
            : '<i class="bi bi-bluetooth"></i> ' + (s.dipasang ? 'Cetak ke Printer Bluetooth' : 'Pilih Printer & Cetak');
    }

    P.on(render);

    /* ── Panel printer ── */
    var dlg = $('#dlg-printer');
    $('#chip-printer').addEventListener('click', function () { dlg.showModal(); });
    dlg.querySelector('[data-tutup]').addEventListener('click', function () { dlg.close(); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });

    var AKSI = {
        pilih: function () { return jalankan(P.pilihPrinter, 'Printer tersambung. Stiker akan dicetak ke printer ini.'); },
        sambung: function () {
            return jalankan(async function () {
                if (!(await P.sambungUlang())) await P.pilihPrinter();
            }, 'Printer tersambung.');
        },
        uji: function () { return jalankan(function () { return P.cetakLembarUji(DATA.judul); }); },
        putuskan: function () { P.putuskan(); },
        lupakan: function () { return jalankan(P.lupakanPrinter, 'Printer dilupakan. Stiker kembali dicetak lewat dialog browser.'); },
    };
    $$('[data-aksi]').forEach(function (b) {
        b.addEventListener('click', function () { AKSI[b.dataset.aksi](); });
    });

    var ATUR = { lebar: P.aturLebar, ukuranQr: P.aturUkuranQr };
    $$('[data-pilihan]').forEach(function (grup) {
        grup.addEventListener('click', function (e) {
            var b = e.target.closest('[data-nilai]');
            if (b) ATUR[grup.dataset.pilihan](grup.dataset.pilihan === 'lebar' ? Number(b.dataset.nilai) : b.dataset.nilai);
        });
    });
    $$('[data-langkah]').forEach(function (b) {
        b.addEventListener('click', function () {
            var s = P.keadaan();
            var arah = Number(b.dataset.arah);
            if (b.dataset.langkah === 'umpan') P.aturUmpan(s.umpan + arah);
            else P.aturSalinan(s.salinan + arah);
        });
    });
    $('#cek-lokasi').addEventListener('change', function (e) { P.aturLokasi(e.target.checked); });

    /* Petunjuk HTTPS: chrome:// tidak boleh dibuka lewat tautan, jadi disalin. */
    $$('[data-asal]').forEach(function (el) { el.textContent = location.origin; });
    async function salin(teks) {
        try {
            await navigator.clipboard.writeText(teks);
            toast('sukses', 'Disalin. Tempelkan di kolom alamat Chrome.');
        } catch (e) {
            // Clipboard API juga butuh konteks aman; cadangan lama untuk HTTP.
            var el = document.createElement('textarea');
            el.value = teks;
            document.body.appendChild(el);
            el.select();
            var ok = document.execCommand('copy');
            el.remove();
            toast(ok ? 'sukses' : 'galat', ok ? 'Disalin. Tempelkan di kolom alamat Chrome.' : 'Salin manual: ' + teks);
        }
    }
    $$('[data-salin]').forEach(function (b) { b.addEventListener('click', function () { salin(b.dataset.salin); }); });
    $$('[data-salin-asal]').forEach(function (b) { b.addEventListener('click', function () { salin(location.origin); }); });

    /* ── Cetak stiker ke printer Bluetooth ── */
    var berhenti = false;
    $('#btn-hentikan').addEventListener('click', function () {
        berhenti = true;
        $('#progres-teks').textContent = 'Menghentikan setelah stiker ini…';
    });

    $('#btn-cetak-bt').addEventListener('click', async function () {
        var s = P.keadaan();
        if (!s.didukung) {
            // Penjelasannya (HTTPS / browser) ada di panel printer.
            dlg.showModal();
            return;
        }

        var lembar = P.susunStikerSemua(DATA.daftar, DATA.judul);
        var total = lembar.length;
        berhenti = false;
        $('#progres').classList.add('tampil');
        $('#progres-bar').style.width = '0%';
        $('#progres-teks').textContent = 'Menyambung ke printer…';

        try {
            var terkirim = await P.kirimKePrinter(lembar, {
                bolehMemilih: true,
                batal: function () { return berhenti; },
                kemajuan: function (n, t) {
                    $('#progres-teks').textContent = 'Mencetak ' + n + ' dari ' + t + ' stiker…';
                    $('#progres-bar').style.width = Math.round((n / t) * 100) + '%';
                },
            });
            if (terkirim < total) toast('', 'Dihentikan. ' + terkirim + ' dari ' + total + ' stiker sudah dicetak.');
            else toast('sukses', total + ' stiker terkirim ke printer.');
        } catch (e) {
            toast('galat', e && e.message ? e.message : 'Printer tidak dapat digunakan.');
        } finally {
            $('#progres').classList.remove('tampil');
        }
    });

    /* Sambung diam-diam ke printer yang pernah dipilih, supaya chip langsung hijau. */
    if (P.dipasang()) P.sambungUlang();
})();
</script>
</body>
</html>
