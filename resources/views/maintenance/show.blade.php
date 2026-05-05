@extends('layouts.app')
@section('title','Detail Maintenance')
@section('page-title','Detail Maintenance')
@section('breadcrumb','Maintenance › Detail')

@section('content')
<div style="max-width:640px">
<div class="ph">
  <div>
    <h1>{{ $maintenance->jenis }}</h1>
    <p>{{ $maintenance->aset?->nama }}</p>
  </div>
  <div class="ph-right">
    <a href="{{ route('maintenance.edit',$maintenance) }}" class="btn-out btn-sm"><i class="bi bi-pencil-fill"></i> Edit</a>
    <a href="{{ route('maintenance.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
  </div>
</div>

<div class="card-sima">
  <div class="card-hd">
    <div><div class="card-title">{{ $maintenance->aset?->kode }}</div></div>
    @php $bc = match($maintenance->status){'Upcoming'=>'bdg-upcoming','Selesai'=>'bdg-done','Dalam Proses'=>'bdg-progress',default=>'bdg-cancelled'} @endphp
    <span class="bdg {{ $bc }}">{{ $maintenance->status }}</span>
  </div>
  <div class="card-body">
    <table style="width:100%;font-size:13.5px;border-collapse:collapse">
      @php 
        // Tambahkan logika rendering link di sini
        $dokumenHtml = '—';
        if($maintenance->dokumen) {
            $url = asset('dokumen/maintenance/' . $maintenance->dokumen);
            $ext = strtolower(pathinfo($maintenance->dokumen, PATHINFO_EXTENSION));
            $icon = in_array($ext, ['jpg','jpeg','png']) ? 'bi-image' : 'bi-file-earmark-pdf-fill';
            $color = $icon == 'bi-image' ? 'var(--brand)' : '#dc2626';
            $dokumenHtml = '<a href="'.$url.'" target="_blank" style="color:'.$color.'; font-weight:600; text-decoration:none;"><i class="bi '.$icon.'"></i> Lihat Dokumen</a>';
        }

        $rows = [
          ['Aset',          $maintenance->aset?->nama ?? '—'],
          ['Jenis',         $maintenance->jenis],
          ['Jadwal',        $maintenance->jadwal?->format('d F Y')],
          ['Selesai Pada',  $maintenance->selesai_pada?->format('d F Y') ?? '—'],
          ['Teknisi',       $maintenance->teknisi?->name ?? '—'],
          ['Est. Biaya',    'Rp '.number_format($maintenance->estimasi_biaya,0,',','.')],
          ['Real. Biaya',   $maintenance->realisasi_biaya ? 'Rp '.number_format($maintenance->realisasi_biaya,0,',','.') : '—'],
          ['Dokumen',       $dokumenHtml], // Baris Dokumen baru ditambahkan
          ['Catatan',       $maintenance->catatan ?? '—'],
        ]; 
      @endphp
      @foreach($rows as [$label,$val])
      <tr style="border-bottom:1px solid var(--b1)">
        <td style="padding:11px 0;color:var(--t3);font-weight:600;width:40%">{{ $label }}</td>
        <td style="padding:11px 0">{!! $val !!}</td>
      </tr>
      @endforeach
    </table>
  </div>
  <div class="card-foot" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
    <div style="display:flex;gap:6px;flex-wrap:wrap">
      @foreach(['Upcoming','Dalam Proses','Selesai'] as $st)
        @if($maintenance->status !== $st)
        <button type="button" class="btn-out btn-sm" onclick="quickStatus('{{ $st }}')">
          Tandai: {{ $st }}
        </button>
        @endif
      @endforeach
    </div>
    <button type="button" class="btn-del btn-sm"
      onclick="confirmDelete('{{ route('maintenance.destroy',$maintenance) }}','{{ $maintenance->jenis }}')">
      <i class="bi bi-trash3"></i> Hapus
    </button>
  </div>
</div>
</div>
@endsection

@push('scripts')
<script>
function quickStatus(status) {
  $.ajax({
    url: '{{ route('maintenance.status', $maintenance) }}',
    type: 'POST',
    data: { _method: 'PATCH', status },
    success: (res) => { simaToast('success', res.message); location.reload(); },
    error:   ()    => simaToast('error', 'Gagal update status')
  });
}
</script>
@endpush
