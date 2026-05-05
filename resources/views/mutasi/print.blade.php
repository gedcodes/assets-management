<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara {{ ucfirst(str_replace('_', ' ', $mutasi->jenis_mutasi)) }} - {{ $mutasi->aset?->kode }}</title>
    <style>
        /* Standarisasi Kertas A4 */
        @page { size: A4; margin: 20mm; }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12pt; 
            line-height: 1.5; 
            color: #000; 
            background: #fff;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        
        /* Table Style */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-bordered th, .table-bordered td { 
            border: 1px solid #000; 
            padding: 8px 12px; 
            vertical-align: top;
        }
        
        /* Layout Tanda Tangan */
        .signature-container { display: flex; justify-content: space-between; margin-top: 50px; }
        .signature-box { width: 33%; text-align: center; }
        .signature-space { height: 80px; }
        
        /* Hilangkan elemen yang tidak perlu saat diprint */
        @media print {
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Kop Surat -->
    <!-- <div class="text-center" style="border-bottom: 3px solid #000; padding-bottom: 15px; margin-bottom: 30px;">
        <h2 style="margin: 0; font-size: 18pt;">NAMA PERUSAHAAN / INSTANSI ANDA</h2>
        <p style="margin: 5px 0 0 0;">Jl. Contoh Alamat Lengkap No. 123, Kota, Kode Pos 12345</p>
        <p style="margin: 0;">Telp: (021) 1234567 | Email: info@perusahaan.com</p>
    </div> -->

    <!-- Judul -->
    <div class="text-center" style="margin-bottom: 30px;">
        <h3 style="margin: 0; text-decoration: underline; font-size: 14pt;">BERITA ACARA {{ strtoupper(str_replace('_', ' ', $mutasi->jenis_mutasi)) }} ASET</h3>
        <p style="margin: 5px 0 0 0;">Nomor: BA/MUT/{{ date('Y/m') }}/{{ str_pad($mutasi->id, 4, '0', STR_PAD_LEFT) }}</p>
    </div>

    <p style="text-align: justify;">Pada hari ini, tanggal <strong>{{ $mutasi->tanggal->format('d F Y') }}</strong>, telah dilakukan pencatatan {{ str_replace('_', ' ', $mutasi->jenis_mutasi) }} barang inventaris perusahaan dengan rincian sebagai berikut:</p>

    <!-- Detail Aset -->
    <h4 style="margin-bottom: 8px;">A. Rincian Aset</h4>
    <table class="table-bordered">
        <tr><td style="width: 30%;">Kode Aset</td><td class="fw-bold">{{ $mutasi->aset?->kode }}</td></tr>
        <tr><td>Nama Aset</td><td>{{ $mutasi->aset?->nama }}</td></tr>
        <tr><td>Merek / Serial</td><td>{{ $mutasi->aset?->merek ?? '-' }} / {{ $mutasi->aset?->nomor_seri ?? '-' }}</td></tr>
    </table>

    <!-- Detail Mutasi -->
    <h4 style="margin-bottom: 8px;">B. Detail Perpindahan</h4>
    <table class="table-bordered">
        <tr><td style="width: 30%;">Lokasi Asal</td><td>{{ $mutasi->dariLokasi?->nama }}</td></tr>
        <tr><td>Lokasi Tujuan</td><td class="fw-bold">{{ $mutasi->keLokasi?->nama }}</td></tr>
        <tr><td>PIC / Pelaksana</td><td>{{ $mutasi->pic?->name ?? '.......................................' }}</td></tr>
        <tr><td>Keterangan</td><td>{{ $mutasi->keterangan ?? '-' }}</td></tr>
    </table>

    <p style="text-align: justify; margin-top: 30px;">Demikian Berita Acara ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya dan sebagai bukti pencatatan perpindahan aset yang sah.</p>

    <!-- Tanda Tangan -->
    <div class="signature-container">
        <div class="signature-box">
            <p>Pihak Menyerahkan,</p>
            <div class="signature-space"></div>
            <p class="fw-bold">( ........................................ )</p>
            <p>Admin / PIC Lokasi Asal</p>
        </div>
        <div class="signature-box">
            <p>Pihak Menerima,</p>
            <div class="signature-space"></div>
            <p class="fw-bold">( ........................................ )</p>
            <p>PIC Lokasi Tujuan</p>
        </div>
    </div>

</body>
</html>