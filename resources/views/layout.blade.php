<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | Katalog Peralatan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#14303a;--muted:#546a73;--bg:#edf1f2;--line:#d5dee1;--brand:#0f6b6e;--tag:#f5c542;--danger:#a93027}
*{box-sizing:border-box}
[hidden]{display:none!important}
body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.5 'Plus Jakarta Sans',system-ui,sans-serif}
header{background:var(--ink);color:#fff}
.wrap{max-width:980px;margin:auto;padding:16px}
.bar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:0}
h1{font-size:1.5rem;margin:8px 0}
.card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:20px;margin-top:12px}
.narrow{max-width:440px;margin:24px auto}
.btn{display:inline-block;border:1px solid var(--brand);border-radius:8px;background:var(--brand);color:#fff;padding:8px 14px;font:600 .93rem inherit;font-family:inherit;text-decoration:none;cursor:pointer}
.ghost{background:#fff;color:var(--ink);border-color:var(--line)}
.danger{background:var(--danger);border-color:var(--danger)}
label{display:block;font-weight:600;margin:14px 0 4px}
input,select{width:100%;padding:10px 12px;border:1px solid #9fb0b6;border-radius:8px;font:inherit;background:#fff}
:focus-visible{outline:3px solid var(--tag);outline-offset:2px}
.err{color:var(--danger);margin:4px 0 0;font-size:.9rem}
.alert{background:#dff1e8;border-left:4px solid var(--brand);padding:12px 16px;border-radius:6px}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px 8px;border-bottom:1px solid var(--line);overflow-wrap:anywhere}
.tag{display:inline-block;background:var(--tag);border-radius:4px;padding:2px 10px 2px 20px;font-weight:800;font-variant-numeric:tabular-nums;position:relative}
.tag::before{content:'';position:absolute;left:7px;top:calc(50% - 3px);width:6px;height:6px;border-radius:50%;background:#fff}
.on{color:var(--brand);font-weight:600}
.off{color:var(--muted)}
dialog{border:0;border-radius:12px;padding:20px;width:min(380px,92vw);color:var(--ink)}
dialog::backdrop{background:rgba(20,48,58,.6)}
@media(max-width:640px){
  thead{display:none}
  tbody,tr{display:block}
  tr{padding:10px 0;border-bottom:1px solid var(--line)}
  td{display:flex;justify-content:space-between;gap:16px;border:0;padding:4px 0;text-align:right}
  td::before{content:attr(data-label);color:var(--muted);text-align:left}
}
</style>
</head>
<body>
@auth
<header>
  <div class="wrap bar">
    <strong>Katalog Peralatan Kantor</strong>
    <form method="post" action="{{ route('logout') }}" class="actions">
      @csrf
      <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
      <button class="btn ghost">Keluar</button>
    </form>
  </div>
</header>
@endauth
<main class="wrap">
  @if (session('success'))
    <div class="alert" role="status">{{ session('success') }}</div>
  @endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
