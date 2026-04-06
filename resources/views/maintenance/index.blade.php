@extends('layouts.app')
@section('title','Maintenance')
@section('page-title','Manajemen Maintenance')
@section('breadcrumb','Maintenance')

@section('content')
<div class="ph">
  <div><h1>Manajemen Pemeliharaan</h1><p>Jadwal dan riwayat maintenance aset perusahaan.</p></div>
  <div class="ph-right">
    <a href="{{ route('maintenance.create') }}" class="btn-brand"><i class="bi bi-plus-lg"></i> Jadwalkan</a>
  </div>
</div>

{{-- Filter --}}
<div class="card-sima" style="margin-bottom:16px">
  <form method="GET">
    <div style="display:flex;align-items:center;gap:10px;padding:14px 20px;flex-wrap:wrap">
      <select name="status" class="form-ctrl-sima" style="width:auto;padding:7px 12px" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach(['Upcoming','Dalam Proses','Selesai','Dibatalkan'] as $s)
          <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ $s }}</option>
        @endforeach
      </select>
      <select name="aset_id" class="form-ctrl-sima" style="width:auto;padding:7px 12px" onchange="this.form.submit()">
        <option value="">Semua Aset</option>
        @foreach($asetList as $a)
          <option value="{{ $a->id }}" {{ request('aset_id')===$a->id?'selected':'' }}>{{ $a->nama }}</option>
        @endforeach
      </select>
      @if(request()->hasAny(['status','aset_id']))
        <a href="{{ route('maintenance.index') }}" class="btn-out btn-sm">Reset</a>
      @endif
      <span style="margin-left:auto;font-size:12px;color:var(--t3);font-weight:600">{{ $maintenance->total() }} jadwal</span>
    </div>
  </form>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead>
        <tr><th>Aset</th><th>Jenis</th><th>Jadwal</th><th>Teknisi</th><th>Estimasi</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
        @forelse($maintenance as $m)
        @php
          $badgeClass = match($m->status) {
            'Upcoming'     => 'bdg-upcoming',
            'Selesai'      => 'bdg-done',
            'Dalam Proses' => 'bdg-progress',
            default        => 'bdg-cancelled'
          };
        @endphp
        <tr id="maint-row-{{ $m->id }}">
          <td>
            <div style="font-weight:700">{{ $m->aset?->nama }}</div>
            <div style="font-size:11.5px;color:var(--t3)">{{ $m->aset?->kode }}</div>
          </td>
          <td style="color:var(--t2);font-size:12.5px">{{ $m->jenis }}</td>
          <td class="mono" style="font-size:11.5px">{{ $m->jadwal?->format('d M Y') }}</td>
          <td style="color:var(--t2);font-size:12.5px">{{ $m->teknisi?->name ?? '—' }}</td>
          <td class="mono" style="font-size:12px">Rp {{ number_format($m->estimasi_biaya,0,',','.') }}</td>
          <td>
            <div class="dropdown">
              <button class="bdg {{ $badgeClass }}" style="cursor:pointer;border:none;background:inherit"
                data-bs-toggle="dropdown">
                {{ $m->status }} <i class="bi bi-chevron-down" style="font-size:8px"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end" style="font-size:13px;border-radius:10px;border:1px solid var(--b2);box-shadow:var(--sh2);min-width:160px">
                @foreach(['Upcoming','Dalam Proses','Selesai','Dibatalkan'] as $st)
                <li><a class="dropdown-item" href="#" onclick="updateStatus('{{ $m->id }}','{{ $st }}');return false">
                  {{ $st }}
                </a></li>
                @endforeach
              </ul>
            </div>
          </td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('maintenance.show',$m) }}" class="btn-out btn-sm btn-ic" title="Detail">
                <i class="bi bi-eye" style="font-size:11px"></i>
              </a>
              <a href="{{ route('maintenance.edit',$m) }}" class="btn-out btn-sm btn-ic" title="Edit">
                <i class="bi bi-pencil-fill" style="font-size:11px"></i>
              </a>
              <button type="button" class="btn-del btn-sm btn-ic" title="Hapus"
                onclick="confirmDelete('{{ route('maintenance.destroy',$m) }}','maintenance {{ $m->aset?->nama }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="7" style="text-align:center;padding:56px;color:var(--t3)">
          <i class="bi bi-calendar-x" style="font-size:32px;display:block;margin-bottom:12px;opacity:.4"></i>
          <div style="font-weight:700;font-size:14px;margin-bottom:4px">Belum ada jadwal</div>
          <a href="{{ route('maintenance.create') }}" style="color:var(--brand)">Jadwalkan maintenance pertama</a>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($maintenance->hasPages())
  <div class="card-foot">{{ $maintenance->links() }}</div>
  @endif
</div>
@endsection

@push('scripts')
<script>
function updateStatus(id, status) {
  Swal.fire({
    title: 'Update Status?',
    html: `Ubah status maintenance menjadi <strong>${status}</strong>?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, Update',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#5a67d8',
  }).then(r => {
    if (!r.isConfirmed) return;
    $.ajax({
      url: `/maintenance/${id}/status`,
      type: 'POST',
      data: { _method: 'PATCH', status },
      success: (res) => { simaToast('success', res.message); location.reload(); },
      error:   (xhr) => simaToast('error', xhr.responseJSON?.message || 'Gagal update status')
    });
  });
}
</script>
@endpush
