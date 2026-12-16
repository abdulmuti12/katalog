<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#102b32">
<title>@yield('title') | Katalog Peralatan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

/* Login page */
body.guest-page{min-height:100vh;background:#fff}
.guest-page main.guest-main{width:100%;max-width:none;margin:0;padding:0}
.login-shell{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);min-height:100vh;background:#fff}
.login-showcase{position:relative;isolation:isolate;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;min-height:100vh;padding:clamp(34px,5vw,72px);color:#f4fbfa;background:radial-gradient(ellipse at 80% 15%,rgba(57,145,135,.35),transparent 36%),linear-gradient(145deg,#102b32 0%,#123c42 52%,#0d5554 100%)}
.login-showcase:before{position:absolute;z-index:-1;inset:0;content:"";opacity:.14;background-image:linear-gradient(rgba(255,255,255,.12) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.12) 1px,transparent 1px);background-size:48px 48px;mask-image:linear-gradient(to bottom,black,transparent 85%)}
.showcase-glow{position:absolute;z-index:-1;border-radius:50%;filter:blur(2px);pointer-events:none}
.showcase-glow-one{width:420px;height:420px;right:-180px;top:18%;background:rgba(50,174,155,.13)}
.showcase-glow-two{width:300px;height:300px;left:-190px;bottom:2%;background:rgba(83,159,150,.14)}
.brand-lockup{display:inline-flex;align-items:center;gap:12px;width:max-content;color:#fff;text-decoration:none;font-size:1.05rem;font-weight:800;letter-spacing:-.04em}
.brand-mark{display:grid;place-items:center;width:42px;height:42px;border:1px solid rgba(255,255,255,.18);border-radius:13px;color:#a6e2d4;background:rgba(255,255,255,.1)}
.brand-mark svg{width:30px;height:30px}
.brand-light{font-weight:500;color:#a9d6ce}
.showcase-copy{position:relative;z-index:1;max-width:540px;margin:clamp(48px,7vh,86px) 0 0}
.eyebrow,.form-kicker{display:inline-flex;align-items:center;gap:9px;font-size:.68rem;font-weight:800;letter-spacing:.16em}
.eyebrow{color:#a9d6ce}
.eyebrow-dot{width:7px;height:7px;border-radius:50%;background:#8ed6c5;box-shadow:0 0 0 5px rgba(142,214,197,.12)}
.showcase-copy h2{max-width:540px;margin:22px 0 16px;font-size:clamp(2.4rem,4.2vw,4.1rem);line-height:1.12;letter-spacing:-.065em;font-weight:700}
.showcase-copy h2 em{font-style:normal;color:#8ed6c5}
.showcase-copy p{max-width:430px;margin:0;color:rgba(239,250,248,.7);font-size:1rem;line-height:1.85}
.showcase-art{position:relative;width:min(100%,490px);height:270px;align-self:center;margin:20px auto 14px}
.art-orbit{position:absolute;left:50%;top:50%;border:1px solid rgba(176,230,220,.16);border-radius:50%;transform:translate(-50%,-50%) rotate(-18deg)}
.orbit-one{width:440px;height:205px}.orbit-two{width:365px;height:265px;transform:translate(-50%,-50%) rotate(35deg)}
.art-card{position:absolute;border:1px solid rgba(255,255,255,.18);border-radius:18px;background:rgba(239,250,248,.1);box-shadow:0 24px 70px rgba(0,0,0,.2);backdrop-filter:blur(15px)}
.art-card-back{width:245px;height:174px;right:7%;top:10px;padding:20px;transform:rotate(7deg);opacity:.78}
.art-card-label{font-size:.54rem;letter-spacing:.14em;color:#c1e4dd;font-weight:800}
.art-skeleton{height:7px;border-radius:9px;background:rgba(226,248,242,.25);margin-top:16px}.skeleton-wide{width:78%}.skeleton-short{width:46%;margin-top:8px}
.art-bars{display:flex;align-items:end;gap:9px;height:56px;margin-top:12px}.art-bars i{display:block;flex:1;border-radius:5px 5px 2px 2px;background:linear-gradient(#9cdbca,rgba(156,219,202,.2))}.art-bars i:nth-child(1){height:35%}.art-bars i:nth-child(2){height:68%}.art-bars i:nth-child(3){height:48%}.art-bars i:nth-child(4){height:88%}.art-bars i:nth-child(5){height:58%}.art-bars i:nth-child(6){height:76%}.art-bars i:nth-child(7){height:100%}
.art-card-front{width:245px;min-height:190px;left:8%;bottom:10px;padding:17px 19px;transform:rotate(-5deg);background:rgba(238,250,247,.96);color:#173a3d;box-shadow:0 25px 65px rgba(0,0,0,.25)}
.art-topline{display:flex;align-items:center;justify-content:space-between}.art-icon{font-size:1.2rem;color:#176d67}.art-status{font-size:.5rem;font-weight:800;letter-spacing:.08em;color:#278c73}
.art-device{display:flex;flex-direction:column;align-items:center;margin:10px auto 7px;width:78px}.device-screen{display:flex;flex-direction:column;gap:4px;width:67px;height:43px;padding:8px;border:3px solid #315c5a;border-radius:6px;background:#d5eee7}.device-screen span{height:3px;border-radius:3px;background:#8dbdb0}.device-screen span:nth-child(2){width:70%}.device-screen span:nth-child(3){width:45%}.device-base{width:80px;height:5px;border-radius:2px 2px 7px 7px;background:#315c5a}
.art-item-name{font-size:.7rem;font-weight:800}.art-item-sub{font-size:.55rem;color:#718783}.art-progress{height:4px;margin-top:9px;border-radius:8px;background:#dce9e5}.art-progress span{display:block;width:72%;height:100%;border-radius:8px;background:#319b7d}
.art-floating{position:absolute;z-index:2;display:flex;align-items:center;gap:8px;padding:9px 13px;border:1px solid rgba(255,255,255,.2);border-radius:11px;background:rgba(246,255,251,.14);box-shadow:0 12px 30px rgba(0,0,0,.12);backdrop-filter:blur(12px);font-size:.65rem;font-weight:700;color:#f4fbfa}
.art-floating-one{right:0;top:36%;color:#b8ebd9}.art-floating-two{right:2%;bottom:1%}.floating-check{display:grid;place-items:center;width:17px;height:17px;border-radius:50%;background:#8ed6c5;color:#123c42}
.showcase-footer{display:flex;justify-content:space-between;align-items:center;gap:15px;color:rgba(239,250,248,.5);font-size:.72rem}
.footer-dots{display:flex;gap:5px}.footer-dots i{width:5px;height:5px;border-radius:50%;background:rgba(255,255,255,.28)}.footer-dots i:first-child{background:#9bdaca}
.login-panel{display:flex;align-items:center;justify-content:center;padding:clamp(28px,5vw,76px);background:#fff}
.login-panel-inner{width:100%;max-width:430px}
.mobile-brand{display:none;color:#173a3d}.mobile-brand .brand-mark{color:#16766d;border-color:#d8e9e5;background:#eff8f5}.mobile-brand .brand-light{color:#64847e}
.login-heading{margin-bottom:34px}
.form-kicker{color:#238476;font-size:.66rem}
.login-heading h1{margin:13px 0 9px;color:#17343a;font-size:clamp(1.8rem,2.5vw,2.25rem);line-height:1.2;letter-spacing:-.055em;font-weight:800}
.login-heading p{margin:0;color:#77878b;font-size:.91rem;line-height:1.75}
.login-form{display:flex;flex-direction:column;gap:22px}
.field-group{min-width:0}
.field-group label{margin:0 0 9px;color:#344d52;font-size:.8rem;font-weight:700}
.input-wrap{position:relative;display:flex;align-items:center;height:56px;border:1px solid #dce6e5;border-radius:11px;background:#fbfdfc;transition:border-color .18s,box-shadow .18s,background .18s}
.input-wrap:focus-within{border-color:#318e7f;background:#fff;box-shadow:0 0 0 4px rgba(49,142,127,.1)}
.input-wrap.has-error{border-color:#c65b52;background:#fffafa}
.input-wrap input{width:100%;height:100%;min-width:0;padding:0 15px 0 46px;border:0;outline:0!important;border-radius:inherit;background:transparent;color:#203d42;font:500 .86rem 'Plus Jakarta Sans',sans-serif;box-shadow:none}
.input-wrap input::placeholder{color:#a7b3b3}
.field-icon{position:absolute;left:16px;width:18px;height:18px;color:#8b9d9d;pointer-events:none}
.password-wrap input{padding-right:52px}
.password-toggle{position:absolute;right:9px;display:grid;place-items:center;width:38px;height:38px;border:0;border-radius:8px;background:transparent;color:#839594;cursor:pointer}
.password-toggle:hover{background:#edf5f2;color:#236f65}
.password-toggle svg{width:19px;height:19px}.eye-closed{display:none}.password-toggle[aria-pressed="true"] .eye-open{display:none}.password-toggle[aria-pressed="true"] .eye-closed{display:block}
.field-error{margin:7px 0 0;color:#b33c35;font-size:.74rem;line-height:1.5}
.login-error-summary{margin:-15px 0 22px;padding:11px 13px;border:1px solid #f0ceca;border-radius:9px;background:#fff5f4;color:#a63831;font-size:.78rem}
.login-submit{position:relative;display:flex;align-items:center;justify-content:center;gap:10px;width:100%;height:55px;margin-top:4px;border:0;border-radius:11px;background:linear-gradient(105deg,#176d67,#238d79);box-shadow:0 9px 20px rgba(27,119,105,.18);color:#fff;font:700 .86rem 'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:transform .18s,box-shadow .18s,opacity .18s}
.login-submit:hover{transform:translateY(-1px);box-shadow:0 12px 25px rgba(27,119,105,.25)}
.login-submit:disabled{cursor:wait;opacity:.8;transform:none}
.submit-arrow{position:absolute;right:18px;width:19px;height:19px}
.submit-loading{display:inline-flex;align-items:center;gap:9px}
.loading-spinner{width:15px;height:15px;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;animation:login-spin .7s linear infinite}
@keyframes login-spin{to{transform:rotate(360deg)}}
.login-security{display:flex;align-items:center;justify-content:center;gap:8px;margin:28px 0 0;color:#849391;font-size:.7rem}
.login-security svg{width:17px;height:17px;color:#438c7c}
.login-copyright{margin:45px 0 0;text-align:center;color:#a0acab;font-size:.67rem}
@media(max-width:1000px){.login-showcase{padding:36px}.showcase-copy h2{font-size:clamp(2.2rem,4.4vw,3.2rem)}.login-panel{padding:42px}}
@media(max-width:760px){.login-shell{grid-template-columns:1fr;min-height:100vh}.login-showcase{display:none}.login-panel{min-height:100vh;padding:36px 24px}.login-panel-inner{max-width:440px}.mobile-brand{display:inline-flex;margin-bottom:52px}.login-heading{margin-bottom:29px}.login-copyright{margin-top:35px}}
@media(max-width:420px){.login-panel{padding:26px 21px}.mobile-brand{margin-bottom:43px}.login-heading h1{font-size:1.8rem}.login-form{gap:19px}.input-wrap{height:54px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
@media(max-width:640px){
  thead{display:none}
  tbody,tr{display:block}
  tr{padding:10px 0;border-bottom:1px solid var(--line)}
  td{display:flex;justify-content:space-between;gap:16px;border:0;padding:4px 0;text-align:right}
  td::before{content:attr(data-label);color:var(--muted);text-align:left}
}
</style>
@stack('styles')
</head>
<body class="@guest guest-page @endguest">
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
<main class="wrap @guest guest-main @endguest">
  @if (session('success'))
    <div class="alert" role="status">{{ session('success') }}</div>
  @endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
