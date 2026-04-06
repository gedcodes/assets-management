@extends('layouts.app')
@section('title', $user->exists ? 'Edit User' : 'Tambah User')
@section('page-title', $user->exists ? 'Edit User' : 'Tambah User')
@section('breadcrumb', 'Administrasi › User › ' . ($user->exists ? 'Edit' : 'Tambah'))

@section('content')
<div style="max-width:560px">
<div class="ph">
  <div><h1>{{ $user->exists ? 'Edit' : 'Tambah' }} User</h1></div>
  <div class="ph-right"><a href="{{ route('users.index') }}" class="btn-out btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a></div>
</div>

<form id="userForm">
  @csrf
  @if($user->exists) <input type="hidden" name="_method" value="PUT"/> @endif
  <div class="card-sima" style="margin-bottom:18px">
    <div class="card-hd"><div class="card-title">Informasi Akun</div></div>
    <div class="card-body">
      <div style="display:grid;gap:16px">
        <div>
          <label class="form-label-sima">Nama Lengkap <span style="color:var(--red)">*</span></label>
          <input type="text" name="name" class="form-ctrl-sima" placeholder="Nama pengguna"
                 value="{{ old('name',$user->name) }}" required/>
          <div id="err-name" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Email <span style="color:var(--red)">*</span></label>
          <input type="email" name="email" class="form-ctrl-sima" placeholder="email@example.com"
                 value="{{ old('email',$user->email) }}" required/>
          <div id="err-email" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Role <span style="color:var(--red)">*</span></label>
          <select name="role" class="form-ctrl-sima" required>
            <option value="superadmin" {{ old('role',$user->role)==='superadmin'?'selected':'' }}>Super Administrator</option>
            <option value="user"       {{ old('role',$user->role??'user')==='user'?'selected':'' }}>User</option>
          </select>
          <div style="margin-top:8px;padding:10px 12px;background:var(--brand-dim);border-radius:8px;font-size:12.5px;color:var(--brand)">
            <i class="bi bi-info-circle me-1"></i>
            <strong>Super Admin</strong> dapat mengakses Master Data dan Manajemen User.
            <strong>User</strong> hanya dapat mengelola data aset dan transaksi.
          </div>
        </div>
        <div>
          <label class="form-label-sima">Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '' }} <span style="color:var(--red)">*</span></label>
          <input type="password" name="password" class="form-ctrl-sima"
                 placeholder="{{ $user->exists ? '••••••••' : 'Minimal 8 karakter' }}"
                 {{ $user->exists ? '' : 'required' }} minlength="8"/>
          <div id="err-password" class="invalid-feedback-sima"></div>
        </div>
        <div>
          <label class="form-label-sima">Konfirmasi Password</label>
          <input type="password" name="password_confirmation" class="form-ctrl-sima" placeholder="Ulangi password"/>
        </div>
      </div>
    </div>
  </div>
  <div style="display:flex;gap:10px">
    <button type="button" class="btn-brand" onclick="submitUser()">
      <i class="bi bi-floppy-fill"></i> {{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
    </button>
    <a href="{{ route('users.index') }}" class="btn-out">Batal</a>
  </div>
</form>
</div>
@endsection

@push('scripts')
<script>
function submitUser() {
  $('.invalid-feedback-sima').text(''); $('.form-ctrl-sima').removeClass('is-invalid');
  const url = '{{ $user->exists ? route('users.update',$user) : route('users.store') }}';
  $.ajax({
    url, type: 'POST', data: $('#userForm').serialize(),
    success: (res) => { simaToast('success', res.message); setTimeout(() => window.location = res.redirect, 800); },
    error: (xhr) => {
      if (xhr.status===422){ const e=xhr.responseJSON.errors; $.each(e,(f,m)=>{ $(`[name="${f}"]`).addClass('is-invalid'); $(`#err-${f}`).text(m[0]); }); simaToast('error','Periksa form'); }
      else simaToast('error','Terjadi kesalahan');
    }
  });
}
</script>
@endpush
