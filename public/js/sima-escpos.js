/**
 * Penyusun perintah ESC/POS untuk printer thermal (stiker QR aset).
 *
 * Printer thermal tidak membaca HTML: ia menerima teks polos yang diselingi
 * perintah biner (rata tengah, huruf tebal, gambar raster, potong kertas).
 * Berkas ini murni menyusun byte tanpa menyentuh Bluetooth, sehingga dapat
 * diuji tanpa printer. Pengiriman ke printer ada di sima-printer.js.
 *
 * Diadaptasi dari modul cetak struk proyek POS (escpos.ts), ditambah gambar
 * raster (GS v 0) untuk QR Code.
 *
 * Tersedia sebagai window.SimaEscPos (dan module.exports untuk Node).
 */
(function (global) {
    'use strict';

    var ESC = 0x1b;
    var GS = 0x1d;

    /** Titik per baris kepala cetak: 58 mm = 384, 80 mm = 576 (8 titik/mm). */
    var TITIK_PER_KOLOM = { 32: 384, 48: 576 };

    /**
     * Baris kosong setelah stiker, supaya stiker melewati batas sobek.
     * Dapat disetel dari panel printer.
     */
    var UMPAN_BAWAAN = 3;
    var UMPAN_MAKS = 12;

    /** Sisi QR yang dituju (titik); 8 titik = 1 mm. */
    var UKURAN_QR = { kecil: 160, sedang: 224, besar: 288 };

    /** Tinggi satu pita raster. Pita kecil mencegah buffer printer meluap. */
    var TINGGI_PITA = 64;

    function rapikanLebar(n) {
        return Number(n) === 48 ? 48 : 32;
    }

    function rapikanUmpan(n) {
        var angka = typeof n === 'number' && isFinite(n) ? n : UMPAN_BAWAAN;
        return Math.max(0, Math.min(UMPAN_MAKS, Math.round(angka)));
    }

    function rapikanUkuranQr(u) {
        return Object.prototype.hasOwnProperty.call(UKURAN_QR, u) ? u : 'sedang';
    }

    /**
     * Printer murah memakai code page lama (CP437), bukan UTF-8. Huruf
     * beraksen dilepas aksennya, tanda yang lazim diganti padanan ASCII, dan
     * sisanya menjadi "?" alih-alih mencetak sampah.
     */
    var PENGGANTI = {
        '×': 'x', // ×
        '−': '-', // −
        '–': '-', // –
        '—': '-', // —
        '·': '-', // ·
        '•': '*', // •
        '…': '...', // …
        '‘': "'",
        '’': "'",
        '“': '"',
        '”': '"',
        '›': '>', // ›
    };

    function keAscii(teks) {
        return String(teks == null ? '' : teks)
            .normalize('NFD')
            .replace(/[̀-ͯ]/g, '')
            // Spasi tak-putus dan sejenisnya (Intl suka memakainya).
            .replace(/[  -​ 　]/g, ' ')
            .replace(/[^\x20-\x7e\n]/g, function (c) {
                return PENGGANTI[c] !== undefined ? PENGGANTI[c] : '?';
            });
    }

    /**
     * Pecah teks menjadi baris selebar `lebar` kolom, memotong di spasi bila
     * bisa. Kata yang lebih panjang dari satu baris dipotong paksa.
     */
    function bungkus(teks, lebar) {
        var hasil = [];
        keAscii(teks).split('\n').forEach(function (paragraf) {
            var baris = '';
            paragraf.split(/\s+/).filter(Boolean).forEach(function (kata) {
                while (kata.length > lebar) {
                    if (baris) {
                        hasil.push(baris);
                        baris = '';
                    }
                    hasil.push(kata.slice(0, lebar));
                    kata = kata.slice(lebar);
                }
                if (!kata) return;
                if (!baris) baris = kata;
                else if (baris.length + 1 + kata.length <= lebar) baris += ' ' + kata;
                else {
                    hasil.push(baris);
                    baris = kata;
                }
            });
            hasil.push(baris);
        });
        return hasil;
    }

    /** Seperti bungkus(), tetapi paling banyak `maks` baris; sisanya "...". */
    function bungkusTerbatas(teks, lebar, maks) {
        var baris = bungkus(teks, lebar);
        if (baris.length <= maks) return baris;
        baris = baris.slice(0, maks);
        var akhir = baris[maks - 1];
        baris[maks - 1] = (akhir.length + 3 > lebar ? akhir.slice(0, lebar - 3) : akhir) + '...';
        return baris;
    }

    /* ---------------------------------------------------------------- QR */

    /**
     * Bitmap 1-bit dari matriks QR (baris '0'/'1', dari App\Support\QrMatrix).
     *
     * Tiap modul diperbesar menjadi `skala` x `skala` titik bulat, jadi
     * tepinya tajam. Bitmap diberi bantalan kiri supaya QR berada di tengah
     * kertas tanpa bergantung pada perintah rata-tengah, yang tidak dihormati
     * semua printer untuk gambar raster.
     */
    function bitmapQr(baris, skala, titikKertas) {
        var n = baris.length;
        var sisi = n * skala;
        var kiri = Math.max(0, Math.floor((titikKertas - sisi) / 2));
        var lebar = kiri + sisi;
        var bytePerBaris = Math.ceil(lebar / 8);
        var data = new Uint8Array(bytePerBaris * sisi);

        for (var y = 0; y < sisi; y++) {
            var modul = baris[Math.floor(y / skala)];
            var awalBaris = y * bytePerBaris;
            for (var x = 0; x < sisi; x++) {
                if (modul.charCodeAt(Math.floor(x / skala)) === 49 /* '1' */) {
                    var px = kiri + x;
                    data[awalBaris + (px >> 3)] |= 0x80 >> (px & 7);
                }
            }
        }

        return { bytePerBaris: bytePerBaris, tinggi: sisi, data: data };
    }

    /**
     * Skala modul agar QR mendekati ukuran yang dituju, minimal 2 titik per
     * modul (lebih kecil tidak terbaca kamera) dan tidak melebihi kertas.
     */
    function skalaQr(jumlahModul, ukuran, titikKertas) {
        var target = UKURAN_QR[rapikanUkuranQr(ukuran)];
        var skala = Math.floor(target / jumlahModul);
        skala = Math.min(skala, Math.floor(titikKertas / jumlahModul));
        return Math.max(2, skala);
    }

    /* ------------------------------------------------------------ EscPos */

    function EscPos(kolom) {
        this.kolom = rapikanLebar(kolom);
        this.titik = TITIK_PER_KOLOM[this.kolom];
        this.b = [ESC, 0x40]; // ESC @ : setel ulang printer
    }

    EscPos.prototype.teks = function (s) {
        var t = keAscii(s);
        for (var i = 0; i < t.length; i++) this.b.push(t.charCodeAt(i));
        return this;
    };

    EscPos.prototype.baris = function (s) {
        return this.teks(s === undefined ? '' : s).teks('\n');
    };

    /** Teks panjang dibungkus ke beberapa baris. */
    EscPos.prototype.paragraf = function (s, lebar) {
        var self = this;
        bungkus(s, lebar || this.kolom).forEach(function (b) {
            self.baris(b);
        });
        return this;
    };

    EscPos.prototype.rata = function (posisi) {
        this.b.push(ESC, 0x61, { kiri: 0, tengah: 1, kanan: 2 }[posisi] || 0);
        return this;
    };

    EscPos.prototype.tebal = function (aktif) {
        this.b.push(ESC, 0x45, aktif ? 1 : 0);
        return this;
    };

    /**
     * Ukuran huruf. `lebar` ganda memangkas kolom menjadi separuh, jadi
     * pemanggil harus membungkus teksnya dengan `kolom / 2`.
     */
    EscPos.prototype.ukuran = function (opsi) {
        opsi = opsi || {};
        this.b.push(GS, 0x21, (opsi.lebar ? 0x10 : 0) | (opsi.tinggi ? 0x01 : 0));
        return this;
    };

    EscPos.prototype.garis = function (karakter) {
        return this.baris(new Array(this.kolom + 1).join(karakter || '-'));
    };

    /** "Label ........ nilai": label di kiri, nilai rata kanan. */
    EscPos.prototype.kiriKanan = function (kiri, kanan) {
        var k = keAscii(kiri);
        var n = keAscii(kanan);
        var sisa = this.kolom - n.length - 1;
        if (k.length > sisa) {
            this.paragraf(k);
            return this.baris(n.padStart(this.kolom));
        }
        return this.baris(k.padEnd(this.kolom - n.length) + n);
    };

    /**
     * Gambar raster 1-bit (GS v 0), dikirim per pita TINGGI_PITA baris.
     * Gambar sudah berisi bantalan kiri, jadi dicetak rata kiri.
     */
    EscPos.prototype.gambar = function (bitmap) {
        var bpb = bitmap.bytePerBaris;
        this.rata('kiri');
        for (var awal = 0; awal < bitmap.tinggi; awal += TINGGI_PITA) {
            var tinggi = Math.min(TINGGI_PITA, bitmap.tinggi - awal);
            this.b.push(GS, 0x76, 0x30, 0x00, bpb & 0xff, (bpb >> 8) & 0xff, tinggi & 0xff, (tinggi >> 8) & 0xff);
            var mulai = awal * bpb;
            var akhir = mulai + tinggi * bpb;
            for (var i = mulai; i < akhir; i++) this.b.push(bitmap.data[i]);
        }
        return this;
    };

    /** QR Code dari matriks modul, di tengah kertas. */
    EscPos.prototype.qr = function (barisModul, ukuran) {
        var skala = skalaQr(barisModul.length, ukuran, this.titik);
        return this.gambar(bitmapQr(barisModul, skala, this.titik));
    };

    EscPos.prototype.maju = function (baris) {
        var n = Math.max(0, Math.min(255, Math.round(baris)));
        if (n > 0) this.b.push(ESC, 0x64, n);
        return this;
    };

    /**
     * Potong sebagian DI POSISI SEKARANG (GS V 1), tanpa memajukan kertas.
     * Diabaikan printer yang tidak berpisau. Sengaja bukan `GS V 66 n`, yang
     * memajukan kertas sendiri sehingga jarak kosong menjadi dobel.
     */
    EscPos.prototype.potong = function () {
        this.b.push(GS, 0x56, 0x01);
        return this;
    };

    /** Penutup lembar: majukan `umpan` baris lalu potong. */
    EscPos.prototype.tutup = function (umpan) {
        return this.maju(rapikanUmpan(umpan)).potong();
    };

    EscPos.prototype.hasil = function () {
        return Uint8Array.from(this.b);
    };

    /* ----------------------------------------------------------- stiker */

    /**
     * Satu stiker aset:
     *
     *       SIMA            (judul aplikasi, tebal)
     *     [ QR Code ]       (menuju halaman publik aset)
     *   Laptop Dell XPS     (nama, maks 2 baris)
     *    AST-8F2K1Q         (kode, tebal)
     *     Ruang Server      (lokasi, opsional)
     *
     * @param {{kode:string, nama:string, lokasi?:string|null, qr:string[]}} s
     * @param {{kolom?:number, judul?:string, ukuranQr?:string, lokasi?:boolean, umpan?:number}} opsi
     */
    function susunStiker(s, opsi) {
        opsi = opsi || {};
        var p = new EscPos(opsi.kolom);

        if (opsi.judul) {
            p.rata('tengah').tebal(true).paragraf(opsi.judul).tebal(false);
        }

        p.qr(s.qr, opsi.ukuranQr);

        p.rata('tengah');
        bungkusTerbatas(s.nama, p.kolom, 2).forEach(function (b) {
            p.baris(b);
        });
        p.tebal(true).paragraf(s.kode).tebal(false);
        if (opsi.lokasi && s.lokasi) p.paragraf(s.lokasi);

        return p.rata('kiri').tutup(opsi.umpan).hasil();
    }

    /** Lembar uji dari panel printer: memastikan lebar kertas sudah benar. */
    function susunLembarUji(kolom, judul, umpan) {
        var p = new EscPos(kolom);
        p.rata('tengah').tebal(true).paragraf(judul || 'SIMA').tebal(false);
        p.baris('Uji cetak printer');
        p.baris(keAscii(new Date().toLocaleString('id-ID')));
        p.rata('kiri').garis();
        p.baris('1234567890'.repeat(Math.ceil(p.kolom / 10)).slice(0, p.kolom));
        p.kiriKanan('Kiri', 'Kanan');
        p.garis('=');
        p.rata('tengah').baris('Lebar ' + p.kolom + ' kolom');
        p.baris('Baris angka di atas harus');
        p.baris('pas satu baris penuh.');
        // Penanda untuk menyetel jarak sobek: harus tepat lolos batas sobek.
        p.baris('Jarak sobek ' + rapikanUmpan(umpan) + ' baris');
        p.garis('=');
        return p.rata('kiri').tutup(umpan).hasil();
    }

    var api = {
        EscPos: EscPos,
        TITIK_PER_KOLOM: TITIK_PER_KOLOM,
        UKURAN_QR: UKURAN_QR,
        UMPAN_BAWAAN: UMPAN_BAWAAN,
        UMPAN_MAKS: UMPAN_MAKS,
        rapikanLebar: rapikanLebar,
        rapikanUmpan: rapikanUmpan,
        rapikanUkuranQr: rapikanUkuranQr,
        keAscii: keAscii,
        bungkus: bungkus,
        bungkusTerbatas: bungkusTerbatas,
        bitmapQr: bitmapQr,
        skalaQr: skalaQr,
        susunStiker: susunStiker,
        susunLembarUji: susunLembarUji,
    };

    global.SimaEscPos = api;
    if (typeof module !== 'undefined' && module.exports) module.exports = api;
})(typeof window !== 'undefined' ? window : globalThis);
