@extends('layout')
@section('title', 'Masuk')

@section('content')
<section class="login-shell" aria-labelledby="login-title">
  <aside class="login-showcase" aria-label="Informasi Katalog Peralatan Kantor">
    <div class="showcase-glow showcase-glow-one"></div>
    <div class="showcase-glow showcase-glow-two"></div>

    <a class="brand-lockup" href="{{ url('/') }}" aria-label="Katalog Peralatan Kantor">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 40 40" fill="none">
          <rect x="3" y="3" width="34" height="34" rx="11" fill="currentColor" opacity=".16"/>
          <path d="M12 12.5h16v4H12zm0 7h16v3.5H12zm0 6.5h10v3.5H12z" fill="currentColor"/>
          <path d="M28 26v4m-2-2h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </span>
      <span>Katalog<span class="brand-light">Peralatan</span></span>
    </a>

    <div class="showcase-copy">
      <span class="eyebrow"><span class="eyebrow-dot"></span> WORKSPACE MANAGEMENT</span>
      {{-- <h2>Semua kebutuhan kantor, <em>lebih terorganisir.</em></h2>
      <p>Kelola informasi dan inventaris peralatan kantor dalam satu tempat yang praktis, rapi, dan mudah diakses.</p> --}}
    </div>

    <div class="showcase-art" aria-hidden="true">
      <div class="art-orbit orbit-one"></div>
      <div class="art-orbit orbit-two"></div>
      <div class="art-card art-card-back">
        <span class="art-card-label">INVENTORY OVERVIEW</span>
        <div class="art-skeleton skeleton-wide"></div>
        <div class="art-skeleton skeleton-short"></div>
        <div class="art-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
      </div>
      <div class="art-card art-card-front">
        <div class="art-topline"><span class="art-icon">▦</span><span class="art-status">● TERDATA</span></div>
        <div class="art-device">
          <div class="device-screen"><span></span><span></span><span></span></div>
          <div class="device-base"></div>
        </div>
        <div class="art-item-name">Peralatan kerja</div>
        <div class="art-item-sub">Tersimpan dan terorganisir</div>
        <div class="art-progress"><span></span></div>
      </div>
      <div class="art-floating art-floating-one">✦ <span>Lebih efisien</span></div>
      <div class="art-floating art-floating-two"><span class="floating-check">✓</span> Data terpusat</div>
    </div>

    <div class="showcase-footer">
      <span>Ruang kerja yang tertata dimulai dari sini.</span>
      <span class="footer-dots" aria-hidden="true"><i></i><i></i><i></i></span>
    </div>
  </aside>

  <div class="login-panel">
    <div class="login-panel-inner">
      <div class="mobile-brand brand-lockup">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 40 40" fill="none"><rect x="3" y="3" width="34" height="34" rx="11" fill="currentColor" opacity=".16"/><path d="M12 12.5h16v4H12zm0 7h16v3.5H12zm0 6.5h10v3.5H12z" fill="currentColor"/><path d="M28 26v4m-2-2h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </span>
        <span>Katalog<span class="brand-light">Peralatan</span></span>
      </div>

      <div class="login-heading">
        <span class="form-kicker">SELAMAT DATANG KEMBALI</span>
        <h1 id="login-title">Masuk ke akun Anda</h1>
        <p>Silakan masukkan detail akun untuk melanjutkan ke katalog peralatan kantor.</p>
      </div>

      <form method="post" action="{{ route('login') }}" class="login-form" id="login-form">
        @csrf

        <div class="field-group">
          <label for="email">Email</label>
          <div class="input-wrap @error('email') has-error @enderror">
            <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="username" inputmode="email" aria-describedby="email-error" @error('email') aria-invalid="true" @enderror required autofocus>
          </div>
          @error('email')<p class="field-error" id="email-error">{{ $message }}</p>@enderror
        </div>

        <div class="field-group">
          <div class="label-row"><label for="password">Password</label></div>
          <div class="input-wrap password-wrap @error('password') has-error @enderror">
            <svg class="field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M12 14v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" aria-describedby="password-error" @error('password') aria-invalid="true" @enderror required>
            <button class="password-toggle" type="button" id="password-toggle" aria-label="Tampilkan password" aria-pressed="false">
              <svg class="eye-open" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.7"/></svg>
              <svg class="eye-closed" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10 10 0 0 1 12 6c6.1 0 9.5 6 9.5 6a15 15 0 0 1-3 3.5M6.2 6.8C3.8 8.3 2.5 12 2.5 12s3.4 6 9.5 6c1.1 0 2.1-.2 3-.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            </button>
          </div>
          @error('password')<p class="field-error" id="password-error">{{ $message }}</p>@enderror
        </div>

        <button class="login-submit" type="submit" id="login-submit">
          <span class="submit-label">Masuk ke akun</span>
          <span class="submit-loading" hidden><span class="loading-spinner"></span> Memproses...</span>
          <svg class="submit-arrow" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </form>

      <p class="login-security"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.2c0 3.8-2.5 6.7-6 8.3-3.5-1.6-6-4.5-6-8.3V5l6-2.5Z" stroke="currentColor" stroke-width="1.4"/><path d="m7.5 9.8 1.7 1.7 3.5-3.6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg> Akses aman untuk akun dan data Anda</p>
      <p class="login-copyright">© {{ date('Y') }} Katalog Peralatan Kantor</p>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
  const password = document.getElementById('password');
  const toggle = document.getElementById('password-toggle');
  const form = document.getElementById('login-form');
  const submit = document.getElementById('login-submit');

  if (password && toggle) {
    toggle.addEventListener('click', () => {
      const isVisible = password.type === 'text';
      password.type = isVisible ? 'password' : 'text';
      toggle.setAttribute('aria-pressed', String(!isVisible));
      toggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
    });
  }

  if (form && submit) {
    form.addEventListener('submit', () => {
      if (!form.checkValidity()) return;
      submit.disabled = true;
      submit.querySelector('.submit-label').hidden = true;
      submit.querySelector('.submit-loading').hidden = false;
    });
  }
})();
</script>
@endpush
