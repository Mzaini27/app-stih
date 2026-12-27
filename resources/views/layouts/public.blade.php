<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.tailwind-head')
</head>
<body class="bg-surface-subtle text-on-surface font-body antialiased overflow-x-hidden">
  <div class="min-h-screen flex flex-col">

    <!-- Navbar -->
    <header x-data="{ menuOpen: false }" class="sticky top-0 z-40 bg-navy-blue text-on-navy-blue border-b-2 border-gold-accent shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-2 sm:gap-4">
          <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">balance</span>
            </div>
            <div class="flex flex-col min-w-0">
              <span class="font-headline text-title-md sm:text-title-lg text-on-navy-blue leading-none truncate">STIH Nusantara</span>
              <span class="hidden sm:inline font-body text-label-sm text-gold-container truncate">Sekolah Tinggi Ilmu Hukum</span>
            </div>
          </a>

          <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1">
            @php
              $navClass = fn (bool $active) => $active
                ? 'px-3 py-2 rounded-t font-body text-label-lg text-gold-container bg-navy-hover border-b-2 border-gold-accent'
                : 'px-3 py-2 rounded font-body text-label-lg text-on-navy-blue hover:bg-navy-hover hover:text-gold-container transition-colors';
            @endphp
            <a href="{{ route('home') }}" class="{{ $navClass(request()->routeIs('home')) }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a href="{{ route('profile') }}" class="{{ $navClass(request()->routeIs('profile')) }}" @if(request()->routeIs('profile')) aria-current="page" @endif>Profil &amp; Akademik</a>
            <a href="{{ route('news') }}" class="{{ $navClass(request()->routeIs('news', 'berita.show', 'pengumuman.show')) }}" @if(request()->routeIs('news', 'berita.show', 'pengumuman.show')) aria-current="page" @endif>Berita &amp; Pengumuman</a>
            <a href="{{ route('legal-services') }}" class="{{ $navClass(request()->routeIs('legal-services', 'legal-service.show')) }}" @if(request()->routeIs('legal-services', 'legal-service.show')) aria-current="page" @endif>Bantuan Hukum</a>
          </nav>

          <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            @auth
              <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded bg-gold-accent text-on-gold-accent font-body text-label-sm sm:text-label-lg hover:bg-gold-container transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                <span>Panel</span>
              </a>
            @else
              <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 rounded bg-gold-accent text-on-gold-accent font-body text-label-sm sm:text-label-lg hover:bg-gold-container transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Login</span>
              </a>
            @endauth
            <button type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-gold-accent text-gold-container hover:bg-navy-hover transition-colors">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="menuOpen ? 'close' : 'menu'">menu</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Drawer (Alpine.js) -->
      <div x-show="menuOpen" x-cloak x-transition class="lg:hidden border-t border-gold-accent/30 bg-navy-blue px-4 py-4">
        <nav class="flex flex-col gap-1.5" aria-label="Navigasi Mobile">
          <a href="{{ route('home') }}" class="px-3 py-2.5 rounded font-body text-label-lg {{ request()->routeIs('home') ? 'bg-navy-hover text-gold-container border-l-2 border-gold-accent' : 'text-on-navy-blue hover:bg-navy-hover' }}">Beranda</a>
          <a href="{{ route('profile') }}" class="px-3 py-2.5 rounded font-body text-label-lg {{ request()->routeIs('profile') ? 'bg-navy-hover text-gold-container border-l-2 border-gold-accent' : 'text-on-navy-blue hover:bg-navy-hover' }}">Profil &amp; Akademik</a>
          <a href="{{ route('news') }}" class="px-3 py-2.5 rounded font-body text-label-lg {{ request()->routeIs('news', 'berita.show', 'pengumuman.show') ? 'bg-navy-hover text-gold-container border-l-2 border-gold-accent' : 'text-on-navy-blue hover:bg-navy-hover' }}">Berita &amp; Pengumuman</a>
          <a href="{{ route('legal-services') }}" class="px-3 py-2.5 rounded font-body text-label-lg {{ request()->routeIs('legal-services', 'legal-service.show') ? 'bg-navy-hover text-gold-container border-l-2 border-gold-accent' : 'text-on-navy-blue hover:bg-navy-hover' }}">Layanan Bantuan Hukum</a>
        </nav>
      </div>
    </header>

    <main class="flex-1 min-w-0">
      @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navy-blue text-on-navy-blue border-t-4 border-gold-accent">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-gold-accent/40">
          <div class="md:col-span-5 flex flex-col gap-4">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shadow-sm shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">balance</span>
              </div>
              <div>
                <div class="font-headline text-title-lg text-on-navy-blue">STIH Nusantara</div>
                <div class="font-body text-label-sm text-gold-accent font-semibold">Sekolah Tinggi Ilmu Hukum</div>
              </div>
            </div>
            <p class="font-body text-body-md text-navy-subtle max-w-prose">
              Institusi pendidikan tinggi hukum yang berdedikasi mencetak lulusan berintegritas, profesional, dan berpihak pada nilai-nilai keadilan.
            </p>
          </div>

          <div class="md:col-span-4 flex flex-col gap-3">
            <h3 class="font-headline text-title-md text-gold-accent pb-2 border-b border-gold-accent/40 w-fit">Alamat &amp; Kontak Kampus</h3>
            <div class="flex items-start gap-2 font-body text-body-md text-navy-subtle">
              <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0 mt-0.5" aria-hidden="true">location_on</span>
              <span>Jl. Keadilan Agung No. 45, Menteng, Jakarta Pusat 10110</span>
            </div>
            <div class="flex items-center gap-2 font-body text-body-md text-navy-subtle">
              <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">call</span>
              <span class="tabular-nums">(021) 384-9210 • LBH: (021) 384-9211</span>
            </div>
            <div class="flex items-center gap-2 font-body text-body-md text-navy-subtle">
              <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">mail</span>
              <span class="break-all">humas@stih-nusantara.ac.id</span>
            </div>
          </div>

          <div class="md:col-span-3 flex flex-col gap-3">
            <h3 class="font-headline text-title-md text-gold-accent pb-2 border-b border-gold-accent/40 w-fit">Tautan Cepat</h3>
            <ul class="flex flex-col gap-2 font-body text-body-md text-navy-subtle">
              <li><a href="{{ route('profile') }}" class="hover:text-gold-accent transition-colors">Profil &amp; Program Studi</a></li>
              <li><a href="{{ route('news') }}" class="hover:text-gold-accent transition-colors">Berita &amp; Pengumuman</a></li>
              <li><a href="{{ route('legal-services') }}" class="hover:text-gold-accent transition-colors">Layanan Bantuan Hukum</a></li>
              <li><a href="{{ route('login') }}" class="hover:text-gold-accent transition-colors">Login Admin &amp; Editor</a></li>
            </ul>
          </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 font-body text-label-sm text-navy-subtle text-center sm:text-left">
          <span>© 2026 Portal STIH Nusantara · Sekolah Tinggi Ilmu Hukum Nusantara. Seluruh hak cipta dilindungi.</span>
          <span class="text-gold-accent">SK Mendikbudristek No. 412/E/O/2024</span>
        </div>
      </div>
    </footer>

  </div>
</body>
</html>
