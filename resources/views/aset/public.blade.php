<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Aset - {{ $aset->kode }} — {{ $site['brand']['short'] }}</title>
    <link rel="icon" href="{{ $favicon }}">
    <link rel="apple-touch-icon" href="{{ $favicon }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        :root {
            --brand: #5a67d8; --brand-dim: #ebedf9;
            --t1: #1a202c; --t2: #4a5568; --t3: #718096;
            --b1: #e2e8f0; --s1: #f7fafc;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #edf2f7; margin: 0; padding: 0; color: var(--t1); }
        .container { max-width: 480px; margin: 0 auto; background: #fff; min-height: 100vh; box-shadow: 0 0 20px rgba(0,0,0,0.05); }
        .header { background: var(--brand); color: #fff; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 16px; font-weight: 700; }
        .header p { margin: 4px 0 0; font-size: 12px; opacity: 0.8; }
        .header img { max-height: 40px; max-width: 220px; object-fit: contain; display: block; margin: 0 auto; }
        .site-foot a { color: inherit; text-decoration: none; }
        .img-container { width: 100%; height: 260px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        .section { padding: 24px 20px; border-bottom: 8px solid #edf2f7; }
        .section-title { font-size: 15px; font-weight: 800; margin: 0 0 16px; display: flex; align-items: center; gap: 8px; color: var(--brand); text-transform: uppercase; letter-spacing: 0.5px;}
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .info-item label { font-size: 10.5px; color: var(--t3); text-transform: uppercase; font-weight: 700; display: block; margin-bottom: 4px; }
        .info-item div { font-size: 13.5px; font-weight: 600; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .bg-good { background: #e6fffa; color: #234e52; border: 1px solid #38a169; }
        .bg-damage { background: #fff5f5; color: #742a2a; border: 1px solid #e53e3e; }
        .bg-lost { background: #fffff0; color: #744210; border: 1px solid #d69e2e; }
        .tl-item { position: relative; padding-left: 20px; padding-bottom: 16px; border-left: 2px solid var(--b1); margin-left: 8px; }
        .tl-item:last-child { border-left-color: transparent; padding-bottom: 0; }
        .tl-dot { position: absolute; left: -6px; top: 0; width: 10px; height: 10px; border-radius: 50%; background: var(--brand); border: 2px solid #fff; }
        .tl-date { font-size: 11px; color: var(--t3); font-weight: 700; margin-bottom: 4px; }
        .tl-title { font-size: 13px; font-weight: 700; margin-bottom: 2px; }
        .tl-desc { font-size: 12px; color: var(--t2); line-height: 1.4; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @if($branding['onDark'])
                <img src="{{ $branding['onDark'] }}" alt="{{ $site['brand']['name'] }}">
            @else
                <h1>{{ $site['brand']['name'] }}</h1>
            @endif
            <p>{{ $site['brand']['tagline'] !== '' ? $site['brand']['tagline'] : 'Verifikasi Aset via QR Code' }}</p>
        </div>

        <!-- Bagian Foto -->
        <div class="img-container">
            @if($aset->foto)
                <img src="{{ asset('images/' . $aset->foto) }}" alt="Foto {{ $aset->nama }}">
            @else
                <div style="text-align: center; color: #a0aec0;">
                    <i class="bi bi-image" style="font-size: 40px;"></i>
                    <div style="font-size: 12px; margin-top: 8px; font-weight: 600;">Tidak ada foto</div>
                </div>
            @endif
        </div>

        <!-- Detail Informasi Aset -->
        <div class="section">
            <h2 class="section-title"><i class="bi bi-info-circle-fill"></i> Detail Informasi</h2>
            <div style="margin-bottom: 20px;">
                <div style="font-size: 22px; font-weight: 800; color: var(--t1); margin-bottom: 4px; line-height: 1.2;">{{ $aset->nama }}</div>
                <div style="font-family: monospace; background: var(--brand-dim); color: var(--brand); display: inline-block; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 14px;">{{ $aset->kode }}</div>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <label>Kategori</label>
                    <div>{{ $aset->kategori?->nama ?? '-' }}</div>
                </div>
                <div class="info-item">
                    <label>Kondisi Saat Ini</label>
                    <div>
                        @php $k = $aset->kondisi?->kode @endphp
                        <span class="badge {{ $k==='BAIK'?'bg-good':($k==='RUSAK'?'bg-damage':'bg-lost') }}">
                            {{ $aset->kondisi?->label ?? '-' }}
                        </span>
                    </div>
                </div>
                <div class="info-item" style="grid-column: span 2;">
                    <label>Lokasi Sekarang</label>
                    <div><i class="bi bi-geo-alt-fill" style="color: var(--brand); margin-right: 4px;"></i> {{ $aset->lokasi?->nama ?? '-' }}</div>
                </div>
                <div class="info-item" style="grid-column: span 2;">
                    <label>Penanggung Jawab (PIC)</label>
                    <div><i class="bi bi-person-fill" style="color: var(--t3); margin-right: 4px;"></i> {{ $aset->pic?->name ?? 'Belum ada PIC' }}</div>
                </div>
                <div class="info-item" style="grid-column: span 2; margin-top: 8px; padding-top: 16px; border-top: 1px dashed var(--b1);">
                    <label>Deskripsi / Spesifikasi</label>
                    <div style="font-size: 13px; font-weight: 500; line-height: 1.6; color: var(--t2);">{{ $aset->deskripsi ?: 'Tidak ada catatan spesifikasi khusus.' }}</div>
                </div>
            </div>
        </div>

        <!-- History Mutasi -->
        <div class="section">
            <h2 class="section-title"><i class="bi bi-arrow-left-right"></i> History Mutasi</h2>
            @if($aset->mutasi->isEmpty())
                <div style="font-size: 13px; color: var(--t3); text-align: center; padding: 10px 0;">Belum ada riwayat perpindahan lokasi.</div>
            @else
                <div style="margin-top: 16px;">
                    @foreach($aset->mutasi as $m)
                        <div class="tl-item">
                            <div class="tl-dot"></div>
                            <div class="tl-date">{{ $m->tanggal?->format('d M Y') }} • {{ ucfirst(str_replace('_', ' ', $m->jenis_mutasi)) }}</div>
                            <div class="tl-desc">
                                <span>{{ $m->dariLokasi?->nama }}</span> 
                                <i class="bi bi-arrow-right" style="margin: 0 4px; color: var(--brand); font-weight: 800;"></i> 
                                <span style="font-weight: 700; color: var(--t1);">{{ $m->keLokasi?->nama }}</span>
                            </div>
                            <div class="tl-desc" style="margin-top: 4px;"><i class="bi bi-person"></i> PIC: {{ $m->pic?->name ?? '-' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- History Maintenance -->
        <!-- History Maintenance -->
        <div class="section" style="border-bottom: none;">
            <h2 class="section-title"><i class="bi bi-tools"></i> History Maintenance</h2>
            @if($aset->maintenance->isEmpty())
                <div style="font-size: 13px; color: var(--t3); text-align: center; padding: 10px 0;">Belum ada riwayat perbaikan/maintenance.</div>
            @else
                <div style="margin-top: 16px;">
                    @foreach($aset->maintenance as $m)
                        <div class="tl-item">
                            <div class="tl-dot" style="background: {{ $m->status === 'Selesai' ? '#38a169' : '#d69e2e' }};"></div>
                            <div class="tl-date">{{ $m->jadwal?->format('d M Y') }} • <span style="color: {{ $m->status === 'Selesai' ? '#38a169' : '#d69e2e' }};">{{ $m->status }}</span></div>
                            <div class="tl-title">{{ $m->jenis }}</div>
                            <div class="tl-desc" style="margin-top: 4px;"><i class="bi bi-person-gear"></i> PIC: {{ $m->teknisi?->name ?? '-' }}</div>
                            
                            {{-- Menampilkan Dokumen Pendukung --}}
                            @if($m->dokumen)
                                @php
                                    $ext = strtolower(pathinfo($m->dokumen, PATHINFO_EXTENSION));
                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
                                    $docUrl = asset('dokumen/maintenance/' . $m->dokumen);
                                @endphp
                                
                                <div style="margin-top: 10px;">
                                    @if($isImage)
                                        <a href="{{ $docUrl }}" target="_blank" style="display: inline-block; border: 1px solid var(--b1); border-radius: 6px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                            <img src="{{ $docUrl }}" alt="Dokumen Maintenance" style="width: 70px; height: 70px; object-fit: cover; display: block;">
                                        </a>
                                    @else
                                        <a href="{{ $docUrl }}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; background: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 700; border: 1px solid #f87171;">
                                            <i class="bi bi-file-earmark-pdf-fill" style="font-size: 14px;"></i> Lihat Dokumen PDF
                                        </a>
                                    @endif
                                </div>
                            @endif
                            
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
        <div class="site-foot" style="text-align: center; padding: 20px; font-size: 11px; color: var(--t3); background: var(--s1); line-height: 1.7;">
            @if($site['contact']['phone'] !== '' || $site['contact']['email'] !== '')
                <div>
                    @if($site['contact']['phone'] !== '')
                        <i class="bi bi-telephone"></i> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['contact']['phone']) }}">{{ $site['contact']['phone'] }}</a>
                    @endif
                    @if($site['contact']['phone'] !== '' && $site['contact']['email'] !== '') &nbsp;·&nbsp; @endif
                    @if($site['contact']['email'] !== '')
                        <i class="bi bi-envelope"></i> <a href="mailto:{{ $site['contact']['email'] }}">{{ $site['contact']['email'] }}</a>
                    @endif
                </div>
            @endif
            <div>{{ \App\Support\Settings::copyright() }}</div>
        </div>
    </div>
</body>
</html>