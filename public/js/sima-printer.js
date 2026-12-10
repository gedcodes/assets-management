/**
 * Printer thermal Bluetooth lewat Web Bluetooth (Chrome / Edge, desktop
 * maupun Android).
 *
 * Tanpa aplikasi perantara: browser menulis perintah ESC/POS (dari
 * sima-escpos.js) langsung ke karakteristik BLE printer. Pilihan printer,
 * lebar kertas, ukuran QR, dan jarak sobek diingat PER PERANGKAT di
 * localStorage, karena tiap meja punya printernya sendiri; tidak disimpan
 * di server.
 *
 * Perangkat yang belum memasang printer Bluetooth tetap mencetak lewat
 * dialog cetak browser (`window.print()`).
 *
 * Diadaptasi dari modul cetak struk proyek POS (printer.ts). Tersedia sebagai
 * window.SimaPrinter; perubahan keadaan diumumkan lewat SimaPrinter.on(fn).
 */
(function (global) {
    'use strict';

    var EP = global.SimaEscPos;

    function bluetooth() {
        return global.navigator && global.navigator.bluetooth;
    }

    /**
     * Layanan BLE yang lazim dipakai printer thermal untuk menerima ESC/POS.
     * Urutan = prioritas. Karakteristik tulisnya dicari otomatis.
     */
    var LAYANAN_PRINTER = [
        'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
        '49535343-fe7d-4ae5-8fa9-9fafd205e455',
        0xff00,
        0x18f0,
        0xff10,
    ];

    /** Ukuran paket per tulisan; 100 byte teruji lancar di printer 58 mm. */
    var UKURAN_POTONGAN = 100;
    /** Jeda antarpaket tanpa balasan, supaya buffer printer tidak meluap. */
    var JEDA_POTONGAN_MS = 15;
    var BATAS_SAMBUNG_MS = 10000;

    /* ------------------------------------------------------------ keadaan */

    var KUNCI = 'sima:printer';

    function bacaTersimpan() {
        var bawaan = {
            id: null,
            nama: null,
            lebar: 32,
            umpan: EP.UMPAN_BAWAAN,
            ukuranQr: 'sedang',
            lokasi: false,
            salinan: 1,
        };
        try {
            var isi = JSON.parse(global.localStorage.getItem(KUNCI) || 'null') || {};
            return {
                id: typeof isi.id === 'string' ? isi.id : null,
                nama: typeof isi.nama === 'string' ? isi.nama : null,
                lebar: EP.rapikanLebar(isi.lebar),
                umpan: EP.rapikanUmpan(isi.umpan),
                ukuranQr: EP.rapikanUkuranQr(isi.ukuranQr),
                lokasi: isi.lokasi === true,
                salinan: rapikanSalinan(isi.salinan),
            };
        } catch (e) {
            return bawaan;
        }
    }

    function rapikanSalinan(n) {
        var angka = typeof n === 'number' && isFinite(n) ? n : 1;
        return Math.max(1, Math.min(10, Math.round(angka)));
    }

    /**
     * Chrome hanya membuka Web Bluetooth di konteks aman (HTTPS, localhost,
     * atau 127.0.0.1). Di http://192.168.x.x `navigator.bluetooth` tidak ada
     * walau browsernya Chrome, jadi penyebabnya dibedakan dari browser yang
     * memang tidak mendukung.
     */
    function butuhHttps() {
        return global.isSecureContext === false;
    }

    var awal = bacaTersimpan();

    var state = {
        didukung: bluetooth() !== undefined,
        butuhHttps: butuhHttps(),
        status: 'terputus', // 'terputus' | 'menyambung' | 'tersambung'
        id: awal.id,
        nama: awal.nama,
        lebar: awal.lebar,
        umpan: awal.umpan,
        ukuranQr: awal.ukuranQr,
        lokasi: awal.lokasi,
        salinan: awal.salinan,
        mencetak: false,
    };

    var pendengar = [];

    function umumkan() {
        var salinan = Object.assign({ dipasang: dipasang() }, state);
        pendengar.forEach(function (fn) {
            try {
                fn(salinan);
            } catch (e) {
                // Pendengar yang rusak tidak boleh menghentikan yang lain.
            }
        });
    }

    /** Daftarkan fungsi yang dipanggil setiap keadaan berubah (dan sekali sekarang). */
    function on(fn) {
        pendengar.push(fn);
        fn(Object.assign({ dipasang: dipasang() }, state));
        return function () {
            pendengar = pendengar.filter(function (f) {
                return f !== fn;
            });
        };
    }

    /** Perangkat ini sudah memasang printer Bluetooth (walau belum tersambung). */
    function dipasang() {
        return state.didukung && state.nama !== null;
    }

    function simpanPilihan() {
        try {
            global.localStorage.setItem(
                KUNCI,
                JSON.stringify({
                    id: state.id,
                    nama: state.nama,
                    lebar: state.lebar,
                    umpan: state.umpan,
                    ukuranQr: state.ukuranQr,
                    lokasi: state.lokasi,
                    salinan: state.salinan,
                })
            );
        } catch (e) {
            // Penyimpanan diblokir (mode privat): pilihan berlaku sesi ini saja.
        }
        umumkan();
    }

    function aturLebar(lebar) {
        state.lebar = EP.rapikanLebar(lebar);
        simpanPilihan();
    }

    function aturUmpan(baris) {
        state.umpan = EP.rapikanUmpan(baris);
        simpanPilihan();
    }

    function aturUkuranQr(ukuran) {
        state.ukuranQr = EP.rapikanUkuranQr(ukuran);
        simpanPilihan();
    }

    function aturLokasi(aktif) {
        state.lokasi = aktif === true;
        simpanPilihan();
    }

    function aturSalinan(n) {
        state.salinan = rapikanSalinan(n);
        simpanPilihan();
    }

    /* ------------------------------------------------------------ koneksi */

    var perangkat = null;
    var karakter = null;

    function padaTerputus() {
        karakter = null;
        state.status = 'terputus';
        umumkan();
    }

    function denganBatasWaktu(janji, ms, pesan) {
        return new Promise(function (selesai, gagal) {
            var t = setTimeout(function () {
                gagal(new Error(pesan));
            }, ms);
            janji.then(
                function (v) {
                    clearTimeout(t);
                    selesai(v);
                },
                function (e) {
                    clearTimeout(t);
                    gagal(e);
                }
            );
        });
    }

    async function cariKarakteristik(server) {
        for (var i = 0; i < LAYANAN_PRINTER.length; i++) {
            var layanan;
            try {
                layanan = await server.getPrimaryService(LAYANAN_PRINTER[i]);
            } catch (e) {
                continue;
            }
            var daftar = await layanan.getCharacteristics();
            for (var j = 0; j < daftar.length; j++) {
                var k = daftar[j];
                if (k.properties.write || k.properties.writeWithoutResponse) return k;
            }
        }
        return null;
    }

    async function sambungKe(p) {
        if (!p.gatt) throw new Error('Perangkat ini tidak mendukung Bluetooth LE.');

        if (perangkat !== p) {
            if (perangkat) perangkat.removeEventListener('gattserverdisconnected', padaTerputus);
            p.addEventListener('gattserverdisconnected', padaTerputus);
            perangkat = p;
        }

        state.status = 'menyambung';
        umumkan();
        try {
            var server = await denganBatasWaktu(
                p.gatt.connect(),
                BATAS_SAMBUNG_MS,
                'Printer tidak menjawab. Pastikan printer menyala dan tidak tersambung ke perangkat lain.'
            );
            var k = await cariKarakteristik(server);
            if (k === null) {
                server.disconnect();
                throw new Error('Perangkat ini bukan printer thermal yang didukung.');
            }
            karakter = k;
            state.status = 'tersambung';
            umumkan();
        } catch (e) {
            padaTerputus();
            throw e;
        }
    }

    function pesanGalat(e) {
        if (e && e.name === 'NotFoundError') return new Error('Pemilihan printer dibatalkan.');
        if (e && e.name === 'SecurityError') return new Error('Pilih printer lewat tombol Printer terlebih dahulu.');
        if (e && e.name === 'NetworkError') {
            return new Error('Koneksi ke printer gagal. Matikan lalu nyalakan printer, kemudian coba lagi.');
        }
        return e instanceof Error ? e : new Error('Printer tidak dapat digunakan.');
    }

    /**
     * Tampilkan dialog pemilihan perangkat Bluetooth dari Chrome.
     * HARUS dipanggil dari klik pengguna, aturan Web Bluetooth.
     */
    async function pilihPrinter() {
        var bt = bluetooth();
        if (!bt) throw new Error('Browser ini tidak mendukung Web Bluetooth. Gunakan Chrome atau Edge.');

        try {
            // Semua perangkat ditampilkan: banyak printer tidak mengiklankan
            // UUID layanannya, sehingga penyaring layanan justru menyembunyikannya.
            var p = await bt.requestDevice({ acceptAllDevices: true, optionalServices: LAYANAN_PRINTER });
            await sambungKe(p);
            state.id = p.id;
            state.nama = p.name || 'Printer Bluetooth';
            simpanPilihan();
        } catch (e) {
            throw pesanGalat(e);
        }
    }

    /**
     * Sambung lagi ke printer yang pernah dipilih, TANPA dialog. Berhasil bila
     * perangkatnya masih dipegang sejak halaman dibuka, atau bila browser
     * mendukung `getDevices()` (izin yang sudah diberikan sebelumnya).
     */
    async function sambungUlang() {
        if (state.status === 'tersambung' && karakter) return true;

        var p = perangkat;
        var bt = bluetooth();
        if (!p && state.id && bt && bt.getDevices) {
            var daftar = await bt.getDevices().catch(function () {
                return [];
            });
            p = daftar.find(function (d) {
                return d.id === state.id;
            }) || null;
        }
        if (!p) return false;

        try {
            await sambungKe(p);
            return true;
        } catch (e) {
            return false;
        }
    }

    function putuskan() {
        if (perangkat && perangkat.gatt) perangkat.gatt.disconnect();
        padaTerputus();
    }

    /** Hapus printer dari perangkat ini; berikutnya kembali ke cetak browser. */
    async function lupakanPrinter() {
        var p = perangkat;
        putuskan();
        if (p) p.removeEventListener('gattserverdisconnected', padaTerputus);
        perangkat = null;
        state.id = null;
        state.nama = null;
        simpanPilihan();
        if (p && p.forget) await p.forget().catch(function () {});
    }

    /* ----------------------------------------------------------- mencetak */

    function tidur(ms) {
        return new Promise(function (r) {
            setTimeout(r, ms);
        });
    }

    /* Satu pekerjaan cetak dalam satu waktu: dua kiriman yang bersamaan akan
       saling menyela di kertas. */
    var antrean = Promise.resolve();

    async function tulis(data) {
        var k = karakter;
        if (!k) throw new Error('Printer belum tersambung.');

        var tanpaBalasan = k.properties.writeWithoutResponse;
        for (var i = 0; i < data.length; i += UKURAN_POTONGAN) {
            var potong = data.slice(i, i + UKURAN_POTONGAN);
            if (tanpaBalasan) {
                await k.writeValueWithoutResponse(potong);
                await tidur(JEDA_POTONGAN_MS);
            } else {
                await k.writeValueWithResponse(potong);
            }
        }
    }

    /**
     * Kirim beberapa lembar byte ESC/POS ke printer, menyambung dulu bila
     * perlu. Lembar dikirim berurutan dalam satu pekerjaan, jadi tidak
     * tersela kiriman lain.
     *
     * @param {Uint8Array[]} lembar
     * @param {{bolehMemilih?: boolean, kemajuan?: function(number, number), batal?: function(): boolean}} opsi
     *   bolehMemilih: tampilkan dialog pemilihan bila sambung ulang gagal;
     *     hanya boleh true bila dipanggil dari klik pengguna.
     *   kemajuan(selesai, total): dipanggil setelah tiap lembar.
     *   batal(): bila mengembalikan true, sisa lembar tidak dikirim.
     * @returns {Promise<number>} jumlah lembar yang terkirim.
     */
    function kirimKePrinter(lembar, opsi) {
        opsi = opsi || {};
        var kerja = antrean.then(async function () {
            state.mencetak = true;
            umumkan();
            try {
                if (!(await sambungUlang())) {
                    if (opsi.bolehMemilih === false) throw new Error('Printer belum tersambung.');
                    await pilihPrinter();
                }
                var terkirim = 0;
                for (var i = 0; i < lembar.length; i++) {
                    if (opsi.batal && opsi.batal()) break;
                    await tulis(lembar[i]);
                    terkirim++;
                    if (opsi.kemajuan) opsi.kemajuan(terkirim, lembar.length);
                }
                return terkirim;
            } catch (e) {
                throw pesanGalat(e);
            } finally {
                state.mencetak = false;
                umumkan();
            }
        });
        antrean = kerja.catch(function () {});
        return kerja;
    }

    /**
     * Susun stiker untuk daftar aset sesuai pengaturan perangkat ini,
     * termasuk jumlah salinan per aset.
     */
    function susunStikerSemua(daftar, judul) {
        var lembar = [];
        daftar.forEach(function (s) {
            var data = EP.susunStiker(s, {
                kolom: state.lebar,
                judul: judul,
                ukuranQr: state.ukuranQr,
                lokasi: state.lokasi,
                umpan: state.umpan,
            });
            for (var i = 0; i < state.salinan; i++) lembar.push(data);
        });
        return lembar;
    }

    function cetakLembarUji(judul) {
        return kirimKePrinter([EP.susunLembarUji(state.lebar, judul, state.umpan)]);
    }

    global.SimaPrinter = {
        LAYANAN_PRINTER: LAYANAN_PRINTER,
        on: on,
        keadaan: function () {
            return Object.assign({ dipasang: dipasang() }, state);
        },
        dipasang: dipasang,
        aturLebar: aturLebar,
        aturUmpan: aturUmpan,
        aturUkuranQr: aturUkuranQr,
        aturLokasi: aturLokasi,
        aturSalinan: aturSalinan,
        pilihPrinter: pilihPrinter,
        sambungUlang: sambungUlang,
        putuskan: putuskan,
        lupakanPrinter: lupakanPrinter,
        kirimKePrinter: kirimKePrinter,
        susunStikerSemua: susunStikerSemua,
        cetakLembarUji: cetakLembarUji,
    };
})(window);
