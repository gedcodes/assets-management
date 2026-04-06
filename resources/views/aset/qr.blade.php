@extends('layouts.app')
@section('title','QR Code - '.$aset->kode)
@section('page-title','QR Code Aset')
@section('breadcrumb','Aset › QR Code')

@section('content')
<div style="max-width:480px;margin:0 auto;text-align:center">
<div class="ph">
  <div><h1>QR Code Aset</h1><p>{{ $aset->nama }}</p></div>
  <div class="ph-right"><a href="{{ route('aset.show',$aset) }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<div class="card-sima">
  <div class="card-body" style="padding:32px">
    {{-- QR Code placeholder — gunakan library seperti simplesoftwareio/simple-qrcode --}}
    <div style="width:220px;height:220px;margin:0 auto 24px;background:var(--s1);border-radius:12px;display:flex;align-items:center;justify-content:center;border:2px dashed var(--b2)">
      <div style="text-align:center;color:var(--t3)">
        <i class="bi bi-qr-code" style="font-size:64px;display:block;margin-bottom:8px"></i>
        <div style="font-size:12px">Install: simplesoftwareio/simple-qrcode</div>
        {{-- Setelah install: {!! QrCode::size(200)->generate(route('aset.show',$aset)) !!} --}}
      </div>
    </div>

    <div class="mono" style="font-size:18px;font-weight:800;color:var(--brand);margin-bottom:8px">
      {{ $aset->kode }}
    </div>
    <div style="font-weight:700;font-size:15px;margin-bottom:4px">{{ $aset->nama }}</div>
    <div style="font-size:12.5px;color:var(--t2)">{{ $aset->lokasi?->nama }}</div>

    <div style="margin-top:20px;display:flex;gap:8px;justify-content:center">
      <button type="button" class="btn-out btn-sm" onclick="window.print()">
        <i class="bi bi-printer"></i> Cetak
      </button>
      <a href="{{ route('aset.show',$aset) }}" class="btn-brand btn-sm">
        <i class="bi bi-box-seam"></i> Lihat Aset
      </a>
    </div>
  </div>
</div>
</div>
@endsection
