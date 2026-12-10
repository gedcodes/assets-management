<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Aset</title>
    <style>
        /* Gaya klasik khusus untuk cetak PDF */
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #333; margin: 0; }
        .header { margin-bottom: 16px; text-align: center; }
        .header h1 { font-size: 20px; margin: 0 0 5px 0; color: #0f1729; }
        .header p { margin: 0; color: #4a5578; font-size: 12px; }
        
        .info-table { width: 100%; margin-bottom: 20px; font-size: 12px; }
        .info-table td { padding: 3px 0; }
        .info-table .label { font-weight: bold; width: 120px; color: #4a5578; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #b8bfd6; padding: 8px 10px; text-align: left; }
        .data-table th { background-color: #f1f3f9; color: #4a5578; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; color: #fff; }
        .bg-baik { background-color: #38a169; }
        .bg-rusak { background-color: #e53e3e; }
        .bg-hilang { background-color: #d69e2e; }
        .bg-default { background-color: #8993b0; }
    </style>
</head>
<body>

    {{-- Kop dari Pengaturan Situs; dompdf butuh jalur berkas logo, bukan URL. --}}
    @include('partials.kop', ['logoSrc' => $logoPath, 'border' => '#5a67d8'])

    <div class="header">
        <h1>DAFTAR INVENTARIS ASET</h1>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Dicetak Pada</td>
            <td>: {{ $tanggal }}</td>
            <td class="label text-right">Dicetak Oleh</td>
            <td>: {{ $pembuat }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:30px" class="text-center">No</th>
                <th>Kode</th>
                <th>Nama Aset & Merek</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th class="text-right">Nilai Perolehan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalNilai = 0; @endphp
            @forelse($aset as $index => $a)
                @php 
                    $totalNilai += $a->nilai_perolehan; 
                    $kdKondisi = $a->kondisi?->kode ?? '';
                    $bgClass = match($kdKondisi) {
                        'BAIK' => 'bg-baik',
                        'RUSAK' => 'bg-rusak',
                        'HILANG' => 'bg-hilang',
                        default => 'bg-default'
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td style="font-family: monospace;">{{ $a->kode }}</td>
                    <td>
                        <strong>{{ $a->nama }}</strong><br>
                        <span style="color: #8993b0; font-size: 10px">{{ $a->merek ?? 'Tidak ada merek' }}</span>
                    </td>
                    <td>{{ $a->kategori?->nama ?? '-' }}</td>
                    <td>{{ $a->lokasi?->nama ?? '-' }}</td>
                    <td class="text-center">
                        <span class="badge {{ $bgClass }}">{{ $a->kondisi?->label ?? '-' }}</span>
                    </td>
                    <td class="text-right">{{ number_format($a->nilai_perolehan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px">Tidak ada data aset aktif.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right" style="font-size: 12px; padding-top: 10px;">TOTAL NILAI ASET KESELURUHAN:</th>
                <th class="text-right" style="font-size: 12px; padding-top: 10px; color: #38a169;">
                    {{ number_format($totalNilai, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px; text-align: right; font-size: 12px;">
        <p>___________________________</p>
        <p style="margin-top: 5px;"><strong>{{ $pembuat }}</strong></p>
        <p style="color: #8993b0;">Tanda Tangan & Nama Terang</p>
    </div>

</body>
</html>