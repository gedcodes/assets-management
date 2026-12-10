{{--
    Kop dokumen dari Pengaturan Situs: logo latar terang, nama perusahaan,
    alamat, telepon, dan email. Dipakai berita acara mutasi (cetak peramban)
    dan laporan PDF (dompdf).

    Parameter:
      $logoSrc  URL logo (cetak peramban) atau jalur berkas (dompdf); null =
                tanpa logo
      $border   warna garis bawah kop

    Memakai tabel, bukan flexbox: dompdf tidak mendukung flexbox.
--}}
@php
    $border = $border ?? '#000';
    $address = $site['contact']['address'];
    $lines = array_filter([
        $site['contact']['phone'] !== '' ? 'Telp: '.$site['contact']['phone'] : null,
        $site['contact']['email'] !== '' ? 'Email: '.$site['contact']['email'] : null,
    ]);
@endphp
<style>
    .kop-address p, .kop-address ul, .kop-address ol { margin: 0; }
    .kop-address ul, .kop-address ol { padding-left: 18px; }
</style>
<table style="width:100%;border-collapse:collapse;border-bottom:3px solid {{ $border }};margin-bottom:24px">
    <tr>
        @if ($logoSrc)
            <td style="width:150px;padding:0 16px 12px 0;vertical-align:middle;border:none">
                <img src="{{ $logoSrc }}" alt="{{ $site['brand']['name'] }}" style="max-width:150px;max-height:60px">
            </td>
        @endif
        <td style="padding:0 0 12px 0;vertical-align:middle;border:none;{{ $logoSrc ? 'text-align:left' : 'text-align:center' }}">
            <div style="font-size:16pt;font-weight:bold;margin:0">{{ $site['brand']['name'] }}</div>
            @if ($address !== '')
                {{-- Sudah disaring App\Support\RichText: hanya p, br, ul, ol, li, strong, em. --}}
                <div class="kop-address" style="font-size:9.5pt;margin-top:4px;line-height:1.4">{!! $address !!}</div>
            @endif
            @if ($lines)
                <div style="font-size:9.5pt;margin-top:2px">{{ implode('  |  ', $lines) }}</div>
            @endif
        </td>
    </tr>
</table>
