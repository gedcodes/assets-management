@extends('layouts.app')
@section('title','Laporan')
@section('page-title','Laporan & Ekspor')
@section('breadcrumb','Laporan')

@section('content')
<div class="ph">
  <div><h1>Laporan & Ekspor</h1><p>Unduh laporan dalam berbagai format yang dibutuhkan.</p></div>
</div>

{{-- Export Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;margin-bottom:24px">
  @foreach([
    ['Inventaris','PDF','bi-file-earmark-pdf-fill','red','Ringkasan lengkap semua aset siap cetak'],
    ['Inventaris','XLSX','bi-file-earmark-excel-fill','green','Semua aset dalam format spreadsheet'],
    ['Maintenance','PDF','bi-tools','brand','Jadwal & riwayat pemeliharaan aset'],
    ['Depresiasi','XLSX','bi-graph-down-arrow','amber','Kalkulasi depresiasi seluruh aset'],
  ] as [$tipe,$fmt,$icon,$color,$desc])
  <div class="card-sima" style="padding:24px;text-align:center;cursor:pointer;transition:transform 200ms,box-shadow 200ms"
       onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--sh3)'"
       onmouseout="this.style.transform='';this.style.boxShadow=''"
       onclick="exportLaporan('{{ $tipe }}','{{ $fmt }}')">
    <i class="bi {{ $icon }}" style="font-size:40px;color:var(--{{ $color }});display:block;margin-bottom:14px"></i>
    <div style="font-weight:800;font-size:14px;margin-bottom:5px">{{ $tipe }} ({{ $fmt }})</div>
    <div style="font-size:12px;color:var(--t2);margin-bottom:16px;line-height:1.5">{{ $desc }}</div>
    <button type="button" class="btn-out btn-sm" style="width:100%;justify-content:center">
      <i class="bi bi-download"></i> Export {{ $fmt }}
    </button>
  </div>
  @endforeach
</div>

{{-- Riwayat --}}
<div class="card-sima">
  <div class="card-hd"><div class="card-title">Riwayat Unduhan</div></div>
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Nama Laporan</th><th>Tipe</th><th>Format</th><th>Tanggal</th><th>Oleh</th><th>Unduh</th></tr></thead>
      <tbody>
        @forelse($riwayat as $r)
        <tr>
          <td style="font-weight:700">{{ $r->judul }}</td>
          <td><span class="bdg bdg-upcoming">{{ $r->tipe }}</span></td>
          <td>
            <span class="bdg {{ $r->format==='PDF'?'bdg-damage':'bdg-done' }}">{{ $r->format }}</span>
          </td>
          <td class="mono" style="font-size:11.5px">{{ $r->created_at?->format('d M Y H:i') }}</td>
          <td style="color:var(--t2)">{{ $r->pembuat?->name ?? '—' }}</td>
          <td>
            @if($r->file_path)
              <a href="{{ route('laporan.download',$r) }}" class="btn-out btn-sm btn-ic" title="Unduh">
                <i class="bi bi-download" style="font-size:11px"></i>
              </a>
            @else
              <span style="color:var(--t4);font-size:12px">—</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;padding:48px;color:var(--t3)">
          <i class="bi bi-file-earmark-x" style="font-size:32px;display:block;margin-bottom:10px;opacity:.4"></i>
          Belum ada riwayat laporan
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($riwayat->hasPages())
  <div class="card-foot">{{ $riwayat->links() }}</div>
  @endif
</div>
@endsection

@push('scripts')
<script>
function exportLaporan(tipe, format) {
  Swal.fire({
    title: `Export ${tipe}`,
    html: `Generate laporan <strong>${tipe}</strong> dalam format <strong>${format}</strong>?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: '<i class="bi bi-download"></i> Ya, Export',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#5a67d8',
  }).then(r => {
    if (!r.isConfirmed) return;
    $.ajax({
      url: '{{ route('laporan.export') }}', type: 'POST',
      data: { tipe, format },
      success: (res) => { simaToast('success', res.message); location.reload(); },
      error:   (xhr) => simaToast('error', xhr.responseJSON?.message || 'Gagal export')
    });
  });
}
</script>
@endpush
