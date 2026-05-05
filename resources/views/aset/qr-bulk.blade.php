<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Banyak QR Code</title>
<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f3f9; padding: 20px; }
    .print-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; max-width: 1000px; margin: 0 auto; }
    .qr-card { background: #fff; padding: 15px; border-radius: 8px; text-align: center; border: 1px solid #ccc; page-break-inside: avoid; }
    .qr-title { font-weight: bold; font-size: 14px; margin-top: 10px; }
    .qr-kode { font-family: monospace; font-size: 12px; color: #555; }
    .no-print { text-align: center; margin-bottom: 20px; }
    button { padding: 10px 20px; font-weight: bold; background: #5a67d8; color: white; border: none; border-radius: 5px; cursor: pointer; }
    
    @media print {
        body { background: white; padding: 0; }
        .no-print { display: none; }
        .qr-card { border: 1px dashed #aaa; box-shadow: none; }
    }
</style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()">🖨️ Cetak Sekarang</button>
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

</body>
</html>