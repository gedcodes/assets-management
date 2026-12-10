<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Login — {{ $site['brand']['short'] }}</title>
<link rel="icon" href="{{ $favicon }}"/>
<link rel="apple-touch-icon" href="{{ $favicon }}"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{min-height:100%;background-color:#f1f3f9}
body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background-attachment:fixed;background-size:cover}
/* Latar gelap (Pengaturan Situs): teks di luar kartu jadi terang. */
.login-dark .logo-name{color:#fff}
.login-dark .logo-sub,.login-dark .login-footer{color:rgba(255,255,255,.82)}
.login-wrap{width:100%;max-width:420px}
.login-logo{text-align:center;margin-bottom:32px}
.logo-icon{width:52px;height:52px;background:linear-gradient(135deg,#5a67d8,#805ad5);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;color:#fff;margin:0 auto 12px;box-shadow:0 8px 24px rgba(90,103,216,.35)}
.logo-name{font-size:22px;font-weight:800;letter-spacing:-.03em;color:#0f1729}
.logo-sub{font-size:12px;color:#8993b0;margin-top:2px;letter-spacing:.04em;text-transform:uppercase}
.login-card{background:#fff;border-radius:16px;border:1px solid rgba(0,0,0,.06);padding:32px;box-shadow:0 4px 24px rgba(15,23,42,.08)}
.login-card h2{font-size:18px;font-weight:800;color:#0f1729;margin-bottom:6px}
.login-card p{font-size:13px;color:#8993b0;margin-bottom:24px}
.fld{margin-bottom:18px}
.flbl{display:block;font-size:11.5px;font-weight:700;color:#4a5578;margin-bottom:7px;letter-spacing:.02em;text-transform:uppercase}
.finp{width:100%;background:#f1f3f9;border:1.5px solid rgba(0,0,0,.08);border-radius:8px;padding:10px 14px;color:#0f1729;font-size:14px;font-family:inherit;outline:none;transition:all 180ms}
.finp:focus{border-color:#5a67d8;box-shadow:0 0 0 3px rgba(90,103,216,.12);background:#fff}
.finp.err{border-color:#e53e3e}
.err-msg{font-size:12px;color:#e53e3e;margin-top:5px;display:flex;align-items:center;gap:4px}
.btn-login{width:100%;background:#5a67d8;color:#fff;border:none;border-radius:8px;padding:11px;font-size:14px;font-weight:700;cursor:pointer;transition:all 160ms;font-family:inherit;box-shadow:0 4px 12px rgba(90,103,216,.3)}
.btn-login:hover{background:#6c75e0;box-shadow:0 6px 20px rgba(90,103,216,.4);transform:translateY(-1px)}
.btn-login:active{transform:scale(.98)}
.remember-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;font-size:13px}
.remember-row label{display:flex;align-items:center;gap:6px;color:#4a5578;cursor:pointer}
.logo-img{max-height:56px;max-width:280px;object-fit:contain;margin:0 auto 10px;display:block}
.login-footer{text-align:center;margin-top:24px;font-size:12px;color:#8993b0}
</style>
</head>
{{-- Latar dari Pengaturan Situs; nilainya disaring App\Support\LoginBackground. --}}
<body class="{{ $loginBackground['dark'] ? 'login-dark' : '' }}" style="background: {{ $loginBackground['css'] }}; background-attachment: fixed;">
<div class="login-wrap">
  <div class="login-logo">
    {{-- Latar gelap memakai logo untuk latar gelap bila ada. --}}
    @php $loginLogo = $loginBackground['dark'] ? ($branding['onDark'] ?? $branding['onLight']) : $branding['onLight']; @endphp
    @if($loginLogo)
      <img src="{{ $loginLogo }}" alt="{{ $site['brand']['name'] }}" class="logo-img"/>
    @else
      <div class="logo-icon"><i class="bi bi-boxes"></i></div>
      <div class="logo-name">{{ $site['brand']['short'] }}</div>
    @endif
    @if($site['brand']['tagline'] !== '')
      <div class="logo-sub">{{ $site['brand']['tagline'] }}</div>
    @endif
  </div>

  <div class="login-card">
    <h2>Selamat datang kembali</h2>
    <p>Masuk ke akun {{ $site['brand']['short'] }} Anda untuk melanjutkan</p>

    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="fld">
        <label class="flbl" for="email">Alamat Email</label>
        <input type="email" id="email" name="email" class="finp {{ $errors->has('email') ? 'err' : '' }}"
               placeholder="admin@example.com" value="{{ old('email') }}" required autofocus/>
        @error('email')
          <div class="err-msg"><i class="bi bi-exclamation-circle-fill" style="font-size:12px"></i>{{ $message }}</div>
        @enderror
      </div>

      <div class="fld">
        <label class="flbl" for="password">Password</label>
        <input type="password" id="password" name="password" class="finp" placeholder="••••••••" required/>
      </div>

      <div class="remember-row">
        <label>
          <input type="checkbox" name="remember"/>
          Ingat saya
        </label>
      </div>

      <button type="submit" class="btn-login">
        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke {{ $site['brand']['short'] }}
      </button>
    </form>
  </div>

  <div class="login-footer">
    {{ \App\Support\Settings::copyright() }}
  </div>
</div>
</body>
</html>
