<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Maintenance Aset</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #333; margin: 0; }
        .header { margin-bottom: 16px; text-align: center; }
        .header h1 { font-size: 20px; margin: 0 0 5px 0; color: #0f1729; }
        .header p { margin: 0; color: #4a5578; font-size: 12px; }
        
        .info-table { width: 100%; margin-bottom: 20px; font-size: 12px; }
        .info-table td { padding: 3px 0; }
        .info-table .label { font-weight: bold; width: 120px; color: #4a5578; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th, .data-table td { border: 1px solid #b8bfd6; padding: 8px 10px; text-align: left; vertical-align: top; }
        .data-table th { background-color: #f1f3f9; color: #4a5578; font-weight: bold; text-transform: uppercase; font-size: 10px; }
        
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; color: #fff; }
        
        /* Warna Badge Status Maintenance */
        .bg-upcoming { background-color: #5a67d8; }
        .bg-progress { background-color: #ed64a6; }
        .bg-done { background-color: #38a169; }
        .bg-cancel { background-color: #8993b0; }
    </style>
</head>
<body>

    {{-- Kop dari Pengaturan Situs; dompdf butuh jalur berkas logo, bukan URL. --}}
    @include('partials.kop', ['logoSrc' => $logoPath, 'border' => '#5a67d8'])

    <div class="header">
        <h1>LAPORAN MAINTENANCE ASET</h1>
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
                <th style="width:25px" class="text-center">No</th>
                <th style="width:160px">Aset & Kode</th>
                <th>Jenis Pekerjaan</th>
                <th>Teknisi / Vendor</th>
                <th>Jadwal & Selesai</th>
                <th class="text-center">Status</th>
                <th class="text-right">Est. Biaya (Rp)</th>
                <th class="text-right">Real. Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalEstimasi = 0; 
                $totalRealisasi = 0; 
            @endphp
            
            @forelse($maintenance as $index => $m)
                @php 
                    $totalEstimasi += $m->estimasi_biaya;
                    $totalRealisasi += $m->realisasi_biaya ?? 0;
                    
                    $bgClass = match($m->status) {
                        'Upcoming' => 'bg-upcoming',
                        'Dalam Proses' => 'bg-progress',
                        'Selesai' => 'bg-done',
                        default => 'bg-cancel'
                    };
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $m->aset?->nama ?? 'Aset Dihapus' }}</strong><br>
                        <span style="color: #8993b0; font-family: monospace; font-size: 10px">{{ $m->aset?->kode ?? '-' }}</span>
                    </td>
                    <td>{{ $m->jenis }}</td>
                    <td>{{ $m->teknisi?->name ?? '-' }}</td>
                    <td>
                        Jdw: {{ $m->jadwal?->format('d/m/Y') ?? '-' }}<br>
                        @if($m->selesai_pada)
                            <span style="color: #38a169; font-size: 10px">Sls: {{ $m->selesai_pada->format('d/m/Y') }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge {{ $bgClass }}">{{ $m->status }}</span>
                    </td>
                    <td class="text-right">{{ number_format($m->estimasi_biaya, 0, ',', '.') }}</td>
                    <td class="text-right">
                        {{ $m->realisasi_biaya ? number_format($m->realisasi_biaya, 0, ',', '.') : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px">Tidak ada riwayat jadwal pemeliharaan.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right" style="font-size: 11px; padding-top: 10px;">TOTAL KESELURUHAN:</th>
                <th class="text-right" style="font-size: 11px; padding-top: 10px; color: #4a5578;">
                    {{ number_format($totalEstimasi, 0, ',', '.') }}
                </th>
                <th class="text-right" style="font-size: 11px; padding-top: 10px; color: #38a169;">
                    {{ number_format($totalRealisasi, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 40px; text-align: right; font-size: 12px;">
        <p>___________________________</p>
        <p style="margin-top: 5px;"><strong>{{ $pembuat }}</strong></p>
        <p style="color: #8993b0;">Mengetahui</p>
    </div>

</body>
</html>