<!DOCTYPE html>
<html lang="id">
<head>
  @section('title', 'Login Admin & Editor — Portal STIH Nusantara')
  @include('partials.tailwind-head')
</head>
<body class="bg-navy-blue text-on-navy-blue font-body antialiased overflow-x-hidden">
  <div class="min-h-screen flex flex-col justify-between relative overflow-hidden">
    <img src="{{ asset('images/hero_kampus_stih.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-10 pointer-events-none">

    <!-- Top Bar -->
    <header class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-wrap items-center justify-between gap-4">
      <a href="{{ route('home') }}" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">balance</span>
        </div>
        <div class="flex flex-col">
          <span class="font-headline text-title-lg text-on-navy-blue leading-none">STIH Nusantara</span>
          <span class="font-body text-label-sm text-gold-container">Sekolah Tinggi Ilmu Hukum</span>
        </div>
      </a>

      <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded border border-gold-accent text-gold-container hover:bg-navy-hover font-body text-label-sm transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Beranda</span>
      </a>
    </header>

    <!-- Centered Auth Card -->
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 py-8">
      <div x-data="{ role: 'admin', showPwd: false, forgotHint: false }" class="w-full max-w-md bg-surface text-on-surface rounded-md border border-outline-variant border-t-4 border-t-gold-accent p-6 sm:p-8 flex flex-col gap-6 shadow-xl">
        <div class="flex flex-col gap-2 text-center">
          <span class="inline-flex items-center self-center px-3 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm uppercase tracking-wider">Akses Internal Portal</span>
          <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Masuk Panel Manajemen</h1>
          <p class="font-body text-body-md text-on-surface-variant">
            Silakan masuk menggunakan akun resmi Admin atau Editor Portal STIH Nusantara.
          </p>
        </div>

        <!-- Role Helper Switcher -->
        <div class="bg-surface-subtle p-1 rounded-md border border-outline-variant grid grid-cols-2 gap-1" role="tablist" aria-label="Pilih Peran Pengguna">
          <button type="button" role="tab" @click="role = 'admin'" :aria-selected="(role === 'admin').toString()" :class="role === 'admin' ? 'bg-navy-blue text-on-navy-blue' : 'text-on-surface-variant hover:text-navy-blue'" class="px-4 py-2 rounded font-body text-label-lg transition-colors">
            Admin
          </button>
          <button type="button" role="tab" @click="role = 'editor'" :aria-selected="(role === 'editor').toString()" :class="role === 'editor' ? 'bg-navy-blue text-on-navy-blue' : 'text-on-surface-variant hover:text-navy-blue'" class="px-4 py-2 rounded font-body text-label-lg transition-colors">
            Editor
          </button>
        </div>

        <!-- Login Form -->
        <form method="post" action="{{ route('login.store') }}" class="flex flex-col gap-4">
          @csrf
          @if ($errors->any())
            <div role="alert" class="rounded border border-error/30 bg-error-container p-3 text-body-md text-on-error-container">
              {{ $errors->first() }}
            </div>
          @endif

          <div class="flex flex-col gap-1.5">
            <label for="email-input" class="font-body text-label-sm text-navy-blue">Email Institusi</label>
            <input id="email-input" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" :placeholder="role === 'admin' ? 'admin@stih.ac.id' : 'editor@stih.ac.id'" class="w-full px-3.5 py-2.5 rounded border border-outline-variant bg-surface-subtle text-on-surface font-body text-body-md focus:border-navy-blue focus:ring-navy-blue">
          </div>

          <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between gap-2">
              <label for="password-input" class="font-body text-label-sm text-navy-blue">Kata Sandi</label>
              <button type="button" @click="forgotHint = !forgotHint" class="font-body text-label-sm text-gold-text hover:underline">Lupa kata sandi?</button>
            </div>
            <div class="relative">
              <input id="password-input" name="password" :type="showPwd ? 'text' : 'password'" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full pl-3.5 pr-11 py-2.5 rounded border border-outline-variant bg-surface-subtle text-on-surface font-body text-body-md focus:border-navy-blue focus:ring-navy-blue">
              <button type="button" @click="showPwd = !showPwd" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1 text-on-surface-variant hover:text-navy-blue">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="showPwd ? 'visibility_off' : 'visibility'">visibility</span>
              </button>
            </div>
            <p x-show="forgotHint" x-cloak class="text-xs text-on-surface-variant bg-surface-subtle border border-outline-variant rounded p-2.5">
              Untuk reset kata sandi, silakan hubungi Administrator melalui <span class="font-medium text-navy-blue">it@stih-nusantara.ac.id</span>.
            </p>
          </div>

          <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" value="1" class="rounded border-outline-variant text-navy-blue focus:ring-navy-blue">
            <span class="font-body text-body-md text-on-surface-variant">Ingat sesi pada perangkat ini</span>
          </label>

          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            <span x-text="role === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai Editor'">Masuk sebagai Admin</span>
          </button>
        </form>

        <div class="pt-4 border-t border-outline-variant text-center">
          <p class="font-body text-label-sm text-on-surface-variant">
            Butuh bantuan akses? Hubungi Pusat Data STIH di <span class="text-navy-blue break-all">it@stih-nusantara.ac.id</span>
          </p>
        </div>
      </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-gold-accent/40 py-5 px-4 sm:px-6 lg:px-8 text-center">
      <span class="font-body text-label-sm text-navy-subtle">© 2026 Portal STIH Nusantara · Sistem Informasi Akademik &amp; Layanan Hukum.</span>
    </footer>
  </div>
</body>
</html>
