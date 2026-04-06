<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>@yield('title','Dashboard') — SIMA</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
@stack('styles')
<style>
:root{
  --brand:#5a67d8;--brand-lt:#7c86e8;--brand-dim:rgba(90,103,216,.12);--brand-glow:rgba(90,103,216,.28);
  --bg:#f7f8fc;--s0:#fff;--s1:#f1f3f9;--s2:#e8ecf5;
  --t1:#0f1729;--t2:#4a5578;--t3:#8993b0;--t4:#b8bfd6;
  --b1:rgba(0,0,0,.06);--b2:rgba(0,0,0,.10);--b3:rgba(0,0,0,.16);
  --green:#38a169;--green-dim:rgba(56,161,105,.12);
  --red:#e53e3e;--red-dim:rgba(229,62,62,.12);
  --amber:#d69e2e;--amber-dim:rgba(214,158,46,.12);
  --pink:#ed64a6;--pink-dim:rgba(237,100,166,.12);
  --sw:256px;--th:62px;
  --sh1:0 1px 3px rgba(15,23,42,.07),0 1px 2px rgba(15,23,42,.05);
  --sh2:0 4px 16px rgba(15,23,42,.08),0 2px 4px rgba(15,23,42,.04);
  --sh3:0 12px 40px rgba(15,23,42,.12),0 4px 12px rgba(15,23,42,.06);
  --spring:cubic-bezier(.34,1.56,.64,1);
  --ease:cubic-bezier(.16,1,.3,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-size:14px}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--t1);-webkit-font-smoothing:antialiased}
::selection{background:var(--brand-dim);color:var(--brand)}
::-webkit-scrollbar{width:5px;height:5px}
::-webkit-scrollbar-track{background:transparent}
::-webkit-scrollbar-thumb{background:var(--s2);border-radius:8px}
.mono{font-family:'JetBrains Mono',monospace}

/* ── SHELL ── */
.shell{display:flex;height:100vh;overflow:hidden}

/* ── SIDEBAR ── */
.sidebar{
  width:var(--sw);min-width:var(--sw);background:var(--s0);
  border-right:1px solid var(--b1);display:flex;flex-direction:column;
  overflow:hidden;position:relative;z-index:200;
  transition:transform 280ms var(--ease);box-shadow:var(--sh1);
}
.sb-brand{height:var(--th);display:flex;align-items:center;gap:12px;padding:0 20px;border-bottom:1px solid var(--b1);flex-shrink:0}
.sb-logo{width:34px;height:34px;background:linear-gradient(135deg,var(--brand) 0%,#805ad5 100%);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;color:#fff;flex-shrink:0;box-shadow:0 4px 12px var(--brand-glow)}
.sb-name{font-size:15px;font-weight:800;letter-spacing:-.02em;color:var(--t1)}
.sb-sub{font-size:10px;color:var(--t3);letter-spacing:.05em;text-transform:uppercase;margin-top:1px}
.sb-nav{flex:1;overflow-y:auto;padding:14px 12px 0}
.sb-section{margin-bottom:20px}
.sb-lbl{font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--t4);padding:0 10px;margin-bottom:4px}
.nb{width:100%;display:flex;align-items:center;gap:9px;padding:9px 10px;border-radius:8px;color:var(--t2);font-size:13.5px;font-weight:600;cursor:pointer;background:none;border:none;text-align:left;transition:all 140ms var(--spring);position:relative;font-family:inherit;letter-spacing:-.01em;text-decoration:none}
.nb .ni{font-size:15px;width:20px;flex-shrink:0;opacity:.6;transition:opacity 140ms}
.nb .nl{flex:1}
.nbadge{font-size:10px;font-weight:700;padding:1px 7px;border-radius:20px;flex-shrink:0;background:var(--brand-dim);color:var(--brand)}
.nb:hover{background:var(--s1);color:var(--t1);transform:translateX(2px)}
.nb:hover .ni{opacity:1}
.nb.active{background:var(--brand-dim);color:var(--brand)}
.nb.active .ni{opacity:1;color:var(--brand)}
.nb.active::before{content:'';position:absolute;left:0;top:20%;bottom:20%;width:3px;background:var(--brand);border-radius:0 3px 3px 0;box-shadow:2px 0 8px var(--brand-glow)}
/* Superadmin badge */
.sb-role-badge{margin:0 12px 12px;padding:8px 12px;background:linear-gradient(135deg,var(--brand-dim),rgba(128,90,213,.12));border-radius:8px;border:1px solid rgba(90,103,216,.2)}
.sb-role-badge .role-label{font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--brand)}
.sb-role-badge .role-name{font-size:12.5px;font-weight:700;color:var(--t1);margin-top:2px}
.sb-footer{padding:12px;border-top:1px solid var(--b1);flex-shrink:0}
.uc{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;cursor:pointer;transition:all 140ms var(--spring);text-decoration:none}
.uc:hover{background:var(--s1)}
.uc-av{width:32px;height:32px;border-radius:9px;flex-shrink:0;background:linear-gradient(135deg,#5a67d8 0%,#805ad5 100%);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:#fff}
.uc-name{font-size:13px;font-weight:700;color:var(--t1)}
.uc-role{font-size:11px;color:var(--t3)}

/* ── MAIN ── */
.main{flex:1;display:flex;flex-direction:column;overflow:hidden;min-width:0}
.topbar{height:var(--th);background:var(--s0);border-bottom:1px solid var(--b1);display:flex;align-items:center;padding:0 28px;gap:12px;flex-shrink:0;box-shadow:var(--sh1)}
.tb-tog{display:none;background:none;border:none;color:var(--t2);font-size:19px;cursor:pointer;padding:6px;border-radius:8px;transition:all 140ms}
.tb-tog:hover{background:var(--s1);color:var(--t1)}
.tb-page-title{font-size:17px;font-weight:800;letter-spacing:-.02em;color:var(--t1)}
.tb-crumb{display:flex;align-items:center;gap:5px;font-size:11.5px;color:var(--t3);margin-top:1px}
.tb-right{display:flex;align-items:center;gap:8px;margin-left:auto}
.tb-date{font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--t3);background:var(--s1);padding:4px 10px;border-radius:20px;border:1px solid var(--b1);white-space:nowrap}
.tb-btn{width:36px;height:36px;background:var(--s1);border:1px solid var(--b1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--t2);font-size:15px;cursor:pointer;transition:all 140ms var(--spring);text-decoration:none}
.tb-btn:hover{background:var(--s2);color:var(--t1);transform:translateY(-1px);box-shadow:var(--sh1)}

/* ── CONTENT ── */
.content{flex:1;overflow-y:auto;background:var(--bg)}
.page-body{padding:28px 32px 48px}

/* ── CARDS ── */
.card-sima{background:var(--s0);border:1px solid var(--b1);border-radius:14px;overflow:hidden;box-shadow:var(--sh1);transition:box-shadow 200ms}
.card-sima:hover{box-shadow:var(--sh2)}
.card-hd{padding:16px 22px 14px;border-bottom:1px solid var(--b1);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.card-title{font-size:14px;font-weight:700;letter-spacing:-.01em;color:var(--t1)}
.card-sub{font-size:11.5px;color:var(--t3);margin-top:2px}
.card-body{padding:22px}
.card-foot{padding:12px 22px;border-top:1px solid var(--b1);background:var(--s1)}

/* ── STAT CARDS ── */
.stat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:16px;margin-bottom:24px}
.sc{background:var(--s0);border:1px solid var(--b1);border-radius:14px;padding:20px;position:relative;overflow:hidden;transition:transform 240ms var(--spring),box-shadow 240ms;cursor:default}
.sc:hover{transform:translateY(-4px) scale(1.01);box-shadow:var(--sh3)}
.sc-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:16px;transition:transform 240ms var(--spring)}
.sc:hover .sc-icon{transform:scale(1.1) rotate(-4deg)}
.si-b{background:var(--brand-dim);color:var(--brand)}.si-g{background:var(--green-dim);color:var(--green)}.si-r{background:var(--red-dim);color:var(--red)}.si-a{background:var(--amber-dim);color:var(--amber)}.si-p{background:var(--pink-dim);color:var(--pink)}
.sc-val{font-size:30px;font-weight:800;letter-spacing:-.04em;font-family:'JetBrains Mono',monospace;margin-bottom:5px}
.sc-lbl{font-size:12.5px;color:var(--t2);font-weight:600}
.sc-foot{margin-top:14px;padding-top:12px;border-top:1px solid var(--b1);display:flex;align-items:center;justify-content:space-between}
.sc-chg{font-size:11.5px;font-weight:700;display:flex;align-items:center;gap:3px}
.sc-chg.up{color:var(--green)}.sc-chg.dn{color:var(--red)}.sc-chg.fl{color:var(--t3)}

/* ── TABLE ── */
.tbl-wrap{overflow-x:auto}
.tbl{width:100%;border-collapse:collapse;font-size:13px}
.tbl thead th{background:var(--s1);color:var(--t3);font-size:10.5px;font-weight:700;letter-spacing:.07em;text-transform:uppercase;padding:10px 16px;text-align:left;border-bottom:1px solid var(--b1);white-space:nowrap}
.tbl tbody td{padding:12px 16px;border-bottom:1px solid var(--b1);color:var(--t1);vertical-align:middle}
.tbl tbody tr:last-child td{border-bottom:none}
.tbl tbody tr:hover td{background:var(--s1)}

/* ── BADGES ── */
.bdg{display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;white-space:nowrap}
.bdg::before{content:'';width:5px;height:5px;border-radius:50%;background:currentColor}
.bdg-good{background:var(--green-dim);color:var(--green)}
.bdg-damage{background:var(--red-dim);color:var(--red)}
.bdg-lost{background:var(--amber-dim);color:var(--amber)}
.bdg-upcoming{background:var(--brand-dim);color:var(--brand)}
.bdg-done{background:var(--green-dim);color:var(--green)}
.bdg-progress{background:var(--pink-dim);color:var(--pink)}
.bdg-cancelled{background:var(--s1);color:var(--t3)}
.bdg-super{background:linear-gradient(135deg,var(--brand-dim),rgba(128,90,213,.14));color:var(--brand)}
.bdg-user{background:var(--s1);color:var(--t3)}

/* ── BUTTONS ── */
.btn-brand,.btn-out,.btn-del,.btn-suc{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;border:1px solid transparent;font-family:inherit;transition:all 160ms var(--spring);white-space:nowrap;text-decoration:none}
.btn-brand{background:var(--brand);color:#fff;box-shadow:0 4px 12px var(--brand-glow)}
.btn-brand:hover{background:#6c75e0;transform:translateY(-2px);box-shadow:0 6px 20px var(--brand-glow);color:#fff}
.btn-out{background:var(--s0);color:var(--t2);border-color:var(--b2);box-shadow:var(--sh1)}
.btn-out:hover{background:var(--s1);color:var(--t1);border-color:var(--b3);transform:translateY(-1px);box-shadow:var(--sh2)}
.btn-del{background:var(--red-dim);color:var(--red);border-color:rgba(229,62,62,.2)}
.btn-del:hover{background:rgba(229,62,62,.2);transform:translateY(-1px)}
.btn-suc{background:var(--green-dim);color:var(--green);border-color:rgba(56,161,105,.2)}
.btn-suc:hover{background:rgba(56,161,105,.2);transform:translateY(-1px)}
.btn-sm{padding:5px 12px;font-size:12px}
.btn-ic{width:32px;height:32px;padding:0;justify-content:center}

/* ── FORMS ── */
.form-label-sima{display:block;font-size:11.5px;font-weight:700;color:var(--t2);margin-bottom:6px;letter-spacing:.02em;text-transform:uppercase}
.form-ctrl-sima{width:100%;background:var(--s0);border:1.5px solid var(--b2);border-radius:8px;padding:9px 13px;color:var(--t1);font-size:13.5px;font-family:inherit;outline:none;transition:all 180ms}
.form-ctrl-sima:focus{border-color:var(--brand);box-shadow:0 0 0 3px var(--brand-dim)}
.form-ctrl-sima::placeholder{color:var(--t4)}

/* ── PAGE HEADER ── */
.ph{margin-bottom:24px;display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap}
.ph h1{font-size:22px;font-weight:800;letter-spacing:-.03em;color:var(--t1)}
.ph p{font-size:13px;color:var(--t2);margin-top:4px}
.ph-right{display:flex;gap:8px;align-items:center;flex-shrink:0}

/* ── ALERT ── */
.alert-sima{padding:12px 16px;border-radius:8px;font-size:13.5px;font-weight:500;display:flex;align-items:center;gap:10px;margin-bottom:16px}
.alert-sima.success{background:var(--green-dim);color:var(--green);border:1px solid rgba(56,161,105,.2)}
.alert-sima.error{background:var(--red-dim);color:var(--red);border:1px solid rgba(229,62,62,.2)}
.alert-sima.info{background:var(--brand-dim);color:var(--brand);border:1px solid rgba(90,103,216,.2)}

/* ── PAGINATION ── */
.pagination{gap:4px}
.page-link{border-radius:8px!important;border:1px solid var(--b1)!important;color:var(--t2)!important;font-size:13px;font-weight:600;padding:6px 12px}
.page-link:hover,.page-item.active .page-link{background:var(--brand)!important;border-color:var(--brand)!important;color:#fff!important}

/* ── SIDEBAR OVERLAY ── */
.sb-ov{display:none;position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:199;backdrop-filter:blur(4px)}
.sb-ov.show{display:block}

/* ── RESPONSIVE ── */
@media(max-width:960px){
  .sidebar{position:fixed;top:0;left:0;bottom:0;transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .tb-tog{display:flex!important}
  .page-body{padding:18px}
  .tb-date{display:none}
}
@media(max-width:600px){
  .stat-grid{grid-template-columns:1fr 1fr}
  .ph{flex-direction:column}
  .ph-right{width:100%}
}
@media(max-width:420px){.stat-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="shell">

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-logo"><i class="bi bi-boxes"></i></div>
    <div>
      <div class="sb-name">SIMA</div>
      <div class="sb-sub">Asset Intelligence</div>
    </div>
  </div>

  <nav class="sb-nav">

    {{-- SuperAdmin badge --}}
    @if(auth()->user()->isSuperAdmin())
    <div class="sb-role-badge">
      <div class="role-label">Hak Akses</div>
      <div class="role-name"><i class="bi bi-shield-fill-check me-1"></i>Super Administrator</div>
    </div>
    @endif

    <div class="sb-section">
      <div class="sb-lbl">Overview</div>
      <a href="{{ route('dashboard') }}" class="nb {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-fill ni"></i><span class="nl">Dashboard</span>
      </a>
    </div>

    <div class="sb-section">
      <div class="sb-lbl">Manajemen Aset</div>
      <a href="{{ route('aset.index') }}" class="nb {{ request()->routeIs('aset.*') ? 'active' : '' }}">
        <i class="bi bi-archive-fill ni"></i><span class="nl">Data Aset</span>
        <span class="nbadge">{{ \App\Models\Aset::aktif()->count() }}</span>
      </a>
      <a href="{{ route('mutasi.index') }}" class="nb {{ request()->routeIs('mutasi.*') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right ni"></i><span class="nl">Mutasi Aset</span>
      </a>
      <a href="{{ route('maintenance.index') }}" class="nb {{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
        <i class="bi bi-tools ni"></i><span class="nl">Maintenance</span>
        @php $upcoming = \App\Models\Maintenance::upcoming()->count() @endphp
        @if($upcoming > 0)<span class="nbadge" style="background:var(--amber-dim);color:var(--amber)">{{ $upcoming }}</span>@endif
      </a>
    </div>

    <div class="sb-section">
      <div class="sb-lbl">Analitik</div>
      <a href="{{ route('depresiasi.index') }}" class="nb {{ request()->routeIs('depresiasi.*') ? 'active' : '' }}">
        <i class="bi bi-graph-down-arrow ni"></i><span class="nl">Depresiasi</span>
      </a>
      <a href="{{ route('laporan.index') }}" class="nb {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph ni"></i><span class="nl">Laporan</span>
      </a>
    </div>

    {{-- SuperAdmin only --}}
    @if(auth()->user()->isSuperAdmin())
    <div class="sb-section">
      <div class="sb-lbl">Master Data</div>
      <a href="{{ route('master.kategori.index') }}" class="nb {{ request()->routeIs('master.kategori.*') ? 'active' : '' }}">
        <i class="bi bi-tags-fill ni"></i><span class="nl">Kategori Aset</span>
      </a>
      <a href="{{ route('master.lokasi.index') }}" class="nb {{ request()->routeIs('master.lokasi.*') ? 'active' : '' }}">
        <i class="bi bi-geo-alt-fill ni"></i><span class="nl">Lokasi</span>
      </a>
      <a href="{{ route('master.kondisi.index') }}" class="nb {{ request()->routeIs('master.kondisi.*') ? 'active' : '' }}">
        <i class="bi bi-circle-half ni"></i><span class="nl">Kondisi Aset</span>
      </a>
    </div>
    <div class="sb-section">
      <div class="sb-lbl">Administrasi</div>
      <a href="{{ route('users.index') }}" class="nb {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <i class="bi bi-people-fill ni"></i><span class="nl">Manajemen User</span>
      </a>
    </div>
    @endif

  </nav>

  <div class="sb-footer">
    <a href="#" class="uc" style="text-decoration:none">
      <div class="uc-av">{{ strtoupper(substr(auth()->user()->name,0,2)) }}</div>
      <div style="flex:1;min-width:0">
        <div class="uc-name">{{ auth()->user()->name }}</div>
        <div class="uc-role">{{ auth()->user()->isSuperAdmin() ? 'Super Administrator' : 'User' }}</div>
      </div>
    </a>
    <form method="POST" action="{{ route('logout') }}" style="margin-top:6px">
      @csrf
      <button type="submit" class="nb" style="color:var(--red);width:100%">
        <i class="bi bi-box-arrow-left ni" style="color:var(--red)"></i>
        <span class="nl">Keluar</span>
      </button>
    </form>
  </div>
</aside>
<div class="sb-ov" id="sbOv" onclick="closeSb()"></div>

{{-- MAIN --}}
<div class="main">
  <header class="topbar">
    <button class="tb-tog" style="display:none" onclick="toggleSb()"><i class="bi bi-list"></i></button>
    <div style="flex:1;min-width:0">
      <div class="tb-page-title">@yield('page-title', 'Dashboard')</div>
      <div class="tb-crumb">
        <span>SIMA</span>
        <span style="font-size:9px">›</span>
        <span>@yield('breadcrumb', 'Dashboard')</span>
      </div>
    </div>
    <div class="tb-right">
      <div class="tb-date" id="tbDate"></div>
      <a href="{{ route('maintenance.index') }}?status=Upcoming" class="tb-btn" title="Maintenance Upcoming">
        <i class="bi bi-tools"></i>
      </a>
      <span class="tb-btn" title="{{ auth()->user()->name }}">
        {{ strtoupper(substr(auth()->user()->name,0,2)) }}
      </span>
    </div>
  </header>

  <div class="content">
    <div class="page-body">

      {{-- Flash messages --}}
      @if(session('success'))
        <div class="alert-sima success"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert-sima error"><i class="bi bi-x-circle-fill"></i>{{ session('error') }}</div>
      @endif

      @yield('content')
    </div>
  </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
<script>
function toggleSb(){document.getElementById('sidebar').classList.toggle('open');document.getElementById('sbOv').classList.toggle('show')}
function closeSb(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sbOv').classList.remove('show')}
document.getElementById('tbDate').textContent=new Date().toLocaleDateString('id-ID',{weekday:'short',day:'numeric',month:'short',year:'numeric'});
const tb=document.querySelector('.tb-tog');
const upd=()=>tb.style.display=window.innerWidth<=960?'flex':'none';upd();window.addEventListener('resize',upd);
</script>
</body>
</html>
