@extends('layouts.app')
@section('title','Detail Mutasi')
@section('page-title','Detail Mutasi Aset')
@section('breadcrumb','Mutasi › Detail')

@section('content')
<div style="max-width:640px">
<div class="ph">
  <div><h1>Detail Mutasi</h1></div>
  <div class="ph-right"><a href="{{ route('mutasi.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<div class="card-sima">
  <div class="card-hd">
    <div><div class="card-title">{{ $mutasi->aset?->nama }}</div><div class="card-sub">{{ $mutasi->aset?->kode }}</div></div>
    <span class="bdg bdg-upcoming">{{ ucfirst(str_replace('_',' ',$mutasi->jenis_mutasi)) }}</span>
  </div>
  <div class="card-body">
    <table style="width:100%;font-size:13.5px;border-collapse:collapse">
      @php
      $rows = [
        ['Jenis Mutasi', ucfirst(str_replace('_',' ',$mutasi->jenis_mutasi))], // <--- Baris Baru
        ['Dari Lokasi',  $mutasi->dariLokasi?->nama ?? '—'],
        ['Ke Lokasi',    $mutasi->keLokasi?->nama ?? '—'],
        ['Tanggal',      $mutasi->tanggal?->format('d F Y')],
        ['PIC',          $mutasi->pic?->name ?? '—'],
        ['Keterangan',   $mutasi->keterangan ?? '—'],
        ['Dicatat Oleh', $mutasi->creator?->name ?? '—'],
      ];
      @endphp
      @foreach($rows as [$label, $val])
      <tr style="border-bottom:1px solid var(--b1)">
        <td style="padding:11px 0;color:var(--t3);font-weight:600;width:40%">{{ $label }}</td>
        <td style="padding:11px 0;font-weight:500">{{ $val }}</td>
      </tr>
      @endforeach
    </table>
  </div>
  <div class="card-foot" style="display:flex;justify-content:flex-end;gap:8px">
    <a href="{{ route('mutasi.print', $mutasi) }}" target="_blank" class="btn-brand btn-sm" style="background: var(--brand); color: #fff;">
      <i class="bi bi-printer"></i> Cetak Surat Mutasi
    </a>
    <a href="{{ route('aset.show',$mutasi->aset) }}" class="btn-out btn-sm">
      <i class="bi bi-box-seam"></i> Lihat Aset
    </a>
  </div>
</div>
</div>
@endsection
