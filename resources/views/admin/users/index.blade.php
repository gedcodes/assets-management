@extends('layouts.app')
@section('title','Manajemen User')
@section('page-title','Manajemen User')
@section('breadcrumb','Administrasi › User')

@section('content')
<div class="ph">
  <div><h1>Manajemen User</h1><p>Kelola akun pengguna dan hak akses sistem.</p></div>
  <div class="ph-right">
    <a href="{{ route('users.create') }}" class="btn-brand"><i class="bi bi-person-plus-fill"></i> Tambah User</a>
  </div>
</div>

<div class="card-sima">
  <div class="tbl-wrap">
    <table class="tbl">
      <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        @forelse($users as $u)
        <tr id="user-row-{{ $u->id }}">
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#5a67d8,#805ad5);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#fff;flex-shrink:0">
                {{ strtoupper(substr($u->name,0,2)) }}
              </div>
              <div>
                <div style="font-weight:700">{{ $u->name }}</div>
                @if($u->id === auth()->id())
                  <div style="font-size:10px;color:var(--brand)">(Akun Anda)</div>
                @endif
              </div>
            </div>
          </td>
          <td style="color:var(--t2)">{{ $u->email }}</td>
          <td>
            <span class="bdg {{ $u->isSuperAdmin() ? 'bdg-super' : 'bdg-user' }}">
              {{ $u->isSuperAdmin() ? 'Super Admin' : 'User' }}
            </span>
          </td>
          <td>
            <span class="bdg {{ $u->is_active ? 'bdg-done' : 'bdg-cancelled' }}">
              {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td>
            <div style="display:flex;gap:4px">
              <a href="{{ route('users.edit',$u) }}" class="btn-out btn-sm btn-ic" title="Edit">
                <i class="bi bi-pencil-fill" style="font-size:11px"></i>
              </a>
              @if($u->id !== auth()->id())
              <button type="button" class="btn-{{ $u->is_active ? 'del' : 'suc' }} btn-sm btn-ic" title="{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                onclick="toggleStatus('{{ $u->id }}','{{ $u->name }}',{{ $u->is_active?'true':'false' }})">
                <i class="bi bi-{{ $u->is_active ? 'lock' : 'unlock' }}" style="font-size:11px"></i>
              </button>
              <button type="button" class="btn-del btn-sm btn-ic" title="Hapus"
                onclick="confirmDelete('{{ route('users.destroy',$u) }}','user {{ $u->name }}')">
                <i class="bi bi-trash3" style="font-size:11px"></i>
              </button>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;padding:48px;color:var(--t3)">Belum ada user</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($users->hasPages())
  <div class="card-foot">{{ $users->links() }}</div>
  @endif
</div>
@endsection

@push('scripts')
<script>
function toggleStatus(id, nama, isActive) {
  const action = isActive ? 'Nonaktifkan' : 'Aktifkan';
  Swal.fire({
    title: `${action} User?`,
    html: `${action} akun <strong>${nama}</strong>?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: action,
    cancelButtonText: 'Batal',
    confirmButtonColor: isActive ? '#e53e3e' : '#38a169',
  }).then(r => {
    if (!r.isConfirmed) return;
    $.ajax({
      url: `/users/${id}/toggle-status`, type: 'POST', data: { _method: 'PATCH' },
      success: (res) => { simaToast('success', res.message); location.reload(); },
      error:   ()    => simaToast('error', 'Gagal update status')
    });
  });
}
</script>
@endpush
