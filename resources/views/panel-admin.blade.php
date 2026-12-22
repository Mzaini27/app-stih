<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Admin — Portal STIH Nusantara</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config" data-stitch-original-src="1b0eb749b734793b===../../tailwind.config.js">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'navy-blue': '#0F2942',
        'on-navy-blue': '#FFFFFF',
        'navy-hover': '#19324B',
        'navy-subtle': '#E9F1FF',
        'on-navy-subtle': '#011D35',
        'gold-accent': '#C59B27',
        'on-gold-accent': '#251A00',
        'gold-text': '#775A00',
        'gold-container': '#FFEFD2',
        'on-gold-container': '#251A00',
        'surface': '#FFFFFF',
        'on-surface': '#0B1C30',
        'surface-subtle': '#F8FAFC',
        'surface-container': '#EEF1F8',
        'on-surface-variant': '#43474D',
        'outline': '#74777E',
        'outline-variant': '#E0E2EA',
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'success-container': '#DCFCE7',
        'on-success-container': '#14532D',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#451A03',
        'error': '#BA1A1A',
        'on-error': '#FFFFFF',
        'error-container': '#FFDAD6',
        'on-error-container': '#410002',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '6px',
        'md': '8px',
        'lg': '12px',
        'xl': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'sans-serif'],
        'headline': ['"Playfair Display"', 'sans-serif'],
        'title': ['"Raleway"', 'sans-serif'],
        'body': ['"Raleway"', 'sans-serif'],
        'label': ['"Raleway"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg-mobile': ['26px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '600' }],
        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; } [hidden] { display: none !important; }</style>
</head>
<body class="bg-surface-subtle text-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Sidebar Menu -->
    <aside id="admin-sidebar" class="hidden lg:flex lg:w-64 lg:shrink-0 bg-navy-blue text-on-navy-blue flex-col justify-between min-h-screen border-r border-navy-hover">
      <div class="flex flex-col">
        <div class="h-20 px-6 flex items-center gap-3 border-b border-navy-hover">
          <div class="w-9 h-9 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">balance</span>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-on-navy-blue leading-none" data-design-text-token="title-md">STIH Admin</span>
            <span class="font-body text-label-sm text-gold-container" data-design-text-token="label-sm">Panel Manajemen</span>
          </div>
        </div>

        <nav aria-label="Menu Admin" class="p-4 flex flex-col gap-1">
          <button type="button" data-section="Dashboard" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded bg-navy-hover text-gold-container font-body text-label-lg text-left" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
            <span>Dashboard</span>
          </button>
          <button type="button" data-section="Berita" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg text-left transition-colors" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">newspaper</span>
            <span>Berita</span>
          </button>
          <button type="button" data-section="Pengumuman" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg text-left transition-colors" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
            <span>Pengumuman</span>
          </button>
          @if (auth()->user()->role === 'admin')
          <button type="button" data-section="Program Studi" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg text-left transition-colors" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
            <span>Program Studi</span>
          </button>
          <button type="button" data-section="Fasilitas" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg text-left transition-colors" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">apartment</span>
            <span>Fasilitas</span>
          </button>
          @endif
          <button type="button" data-section="Layanan Bantuan Hukum" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg text-left transition-colors" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">gavel</span>
            <span>Layanan Bantuan Hukum</span>
          </button>
          @if (auth()->user()->role === 'admin')
          <button type="button" data-section="Manajemen Pengguna" class="admin-nav-btn flex items-center gap-3 px-3 py-2.5 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg text-left transition-colors" data-design-text-token="label-lg">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
            <span>Manajemen Pengguna</span>
          </button>
          @endif
        </nav>
      </div>

      <div class="p-4 border-t border-navy-hover">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-navy-subtle hover:bg-navy-hover hover:text-gold-container font-body text-label-lg transition-colors" data-design-text-token="label-lg">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
          <span>Kembali ke Portal</span>
        </a>
      </div>
    </aside>

    <!-- Main Admin Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Bar -->
      <header class="h-20 bg-surface border-b border-outline-variant px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <button id="admin-mobile-toggle" type="button" aria-label="Buka menu sidebar admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-navy-blue hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
          </button>
          <div>
            <h1 id="admin-page-title" class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Dashboard</h1>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <div class="text-right hidden sm:block">
            <div class="font-body text-label-lg text-navy-blue" data-design-text-token="label-lg">{{ auth()->user()->name }}</div>
            <div class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">{{ ucfirst(auth()->user()->role) }} Portal</div>
          </div>
          <div class="w-10 h-10 rounded-full bg-navy-blue text-on-navy-blue flex items-center justify-center font-headline text-title-md">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
          <form method="post" action="{{ route('logout') }}">@csrf<button class="rounded border border-outline-variant px-3 py-2 text-sm text-navy-blue">Keluar</button></form>
        </div>
      </header>

      <!-- Mobile Sidebar Drawer -->
      <div id="admin-mobile-drawer" hidden class="lg:hidden bg-navy-blue text-on-navy-blue p-4 border-b border-navy-hover">
        <nav class="grid grid-cols-2 gap-2" aria-label="Menu Admin Mobile">
          <button type="button" data-section="Dashboard" class="admin-nav-btn px-3 py-2 rounded bg-navy-hover text-gold-container font-body text-label-sm text-left" data-design-text-token="label-sm">Dashboard</button>
          <button type="button" data-section="Berita" class="admin-nav-btn px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Berita</button>
          <button type="button" data-section="Pengumuman" class="admin-nav-btn px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Pengumuman</button>
          @if (auth()->user()->role === 'admin')
          <button type="button" data-section="Program Studi" class="admin-nav-btn px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Program Studi</button>
          <button type="button" data-section="Fasilitas" class="admin-nav-btn px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Fasilitas</button>
          @endif
          <button type="button" data-section="Layanan Bantuan Hukum" class="admin-nav-btn px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Bantuan Hukum</button>
          @if (auth()->user()->role === 'admin')
          <button type="button" data-section="Manajemen Pengguna" class="admin-nav-btn px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Pengguna</button>
          @endif
          <a href="{{ route('home') }}" class="px-3 py-2 rounded text-gold-container hover:bg-navy-hover font-body text-label-sm text-left" data-design-text-token="label-sm">Ke Portal Publik</a>
        </nav>
      </div>

      <!-- Content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-8">
        <!-- Kartu Statistik Ringkas -->
        <section aria-label="Statistik Ringkas" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 items-stretch">
          <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full">
            <div class="flex items-center justify-between gap-2">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Total Berita &amp; Info</span>
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">newspaper</span>
            </div>
            <div class="font-headline text-headline-lg text-navy-blue tabular-nums" data-design-text-token="headline-lg">{{ $counts['beritas'] + $counts['pengumumans'] }}</div>
            <span class="font-body text-label-sm text-gold-text" data-design-text-token="label-sm">{{ $counts['beritas'] }} berita · {{ $counts['pengumumans'] }} pengumuman</span>
          </div>

          <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full">
            <div class="flex items-center justify-between gap-2">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Layanan Hukum Aktif</span>
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">gavel</span>
            </div>
            <div class="font-headline text-headline-lg text-navy-blue tabular-nums" data-design-text-token="headline-lg">{{ $counts['legal_services'] }}</div>
            <span class="font-body text-label-sm text-gold-text" data-design-text-token="label-sm">Layanan &amp; artikel hukum</span>
          </div>

          <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full">
            <div class="flex items-center justify-between gap-2">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Program Studi</span>
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">school</span>
            </div>
            <div class="font-headline text-headline-lg text-navy-blue tabular-nums" data-design-text-token="headline-lg">{{ $counts['prodis'] }}</div>
            <span class="font-body text-label-sm text-gold-text" data-design-text-token="label-sm">{{ $counts['fasilitas'] }} fasilitas kampus</span>
          </div>

          <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full">
            <div class="flex items-center justify-between gap-2">
              <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider" data-design-text-token="label-sm">Pengguna Portal</span>
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">group</span>
            </div>
            <div class="font-headline text-headline-lg text-navy-blue tabular-nums" data-design-text-token="headline-lg">{{ $counts['users'] }}</div>
            <span class="font-body text-label-sm text-gold-text" data-design-text-token="label-sm">Admin dan editor</span>
          </div>
        </section>

        <!-- Tabel Data CRUD -->
        <section aria-label="Tabel Manajemen Data" class="flex flex-col gap-4">
          <div class="flex items-center justify-between gap-4">
            <h2 id="table-section-heading" class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Manajemen Data Terbaru</h2>
          </div>

          <div data-component-id="table-interactive" data-component-type="table" data-component-variant="interactive" class="bg-surface border border-outline-variant rounded-md overflow-hidden">
            <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-4">
              <div class="relative w-full sm:w-80">
                <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
                <input id="admin-search" type="search" placeholder="Cari judul, kode, atau kategori..." class="w-full pl-10 pr-4 py-2 rounded border border-outline-variant bg-surface-subtle text-body-md text-on-surface focus:border-navy-blue focus:ring-navy-blue">
              </div>
              <button id="btn-tambah" type="button" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span data-design-text-token="label-lg">Tambah Data</span>
              </button>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse">
                <thead class="bg-surface-subtle border-b border-outline-variant">
                  <tr>
                    <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">
                      <span data-design-text-token="label-sm">Kode</span>
                    </th>
                    <th scope="col" aria-sort="ascending" class="px-4 py-3 font-body text-label-sm text-navy-blue uppercase tracking-wider">
                      <span data-design-text-token="label-sm">Judul / Nama Entitas</span>
                    </th>
                    <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">
                      <span data-design-text-token="label-sm">Modul</span>
                    </th>
                    <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">
                      <span data-design-text-token="label-sm">Tanggal</span>
                    </th>
                    <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">
                      <span data-design-text-token="label-sm">Status</span>
                    </th>
                    <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-right">
                      <span data-design-text-token="label-sm">Aksi</span>
                    </th>
                  </tr>
                </thead>
                <tbody id="admin-tbody" class="divide-y divide-outline-variant">
                  <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">BR-104</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface" data-design-text-token="body-md">Seminar Nasional Pembaruan Hukum Acara Pidana 2026</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Berita</td>
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">18 Des 2026</td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-body text-label-sm" data-design-text-token="label-sm">Terbit</span>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                      <div class="inline-flex items-center gap-2">
                        <button type="button" aria-label="Edit BR-104" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                          <span>Edit</span>
                        </button>
                        <button type="button" aria-label="Hapus BR-104" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">PG-048</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface" data-design-text-token="body-md">Jadwal Ujian Akhir Semester Ganjil TA 2026/2027</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Pengumuman</td>
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">20 Des 2026</td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-body text-label-sm" data-design-text-token="label-sm">Terbit</span>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                      <div class="inline-flex items-center gap-2">
                        <button type="button" aria-label="Edit PG-048" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                          <span>Edit</span>
                        </button>
                        <button type="button" aria-label="Hapus PG-048" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">LBH-01</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface" data-design-text-token="body-md">Konsultasi Hukum Perdata &amp; Keluarga</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Layanan Bantuan Hukum</td>
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">15 Des 2026</td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-body text-label-sm" data-design-text-token="label-sm">Aktif</span>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                      <div class="inline-flex items-center gap-2">
                        <button type="button" aria-label="Edit LBH-01" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                          <span>Edit</span>
                        </button>
                        <button type="button" aria-label="Hapus LBH-01" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">PS-001</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface" data-design-text-token="body-md">S1 Ilmu Hukum (Akreditasi Unggul)</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Program Studi</td>
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">02 Des 2026</td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm" data-design-text-token="label-sm">Unggul</span>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                      <div class="inline-flex items-center gap-2">
                        <button type="button" aria-label="Edit PS-001" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                          <span>Edit</span>
                        </button>
                        <button type="button" aria-label="Hapus PS-001" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </div>
                    </td>
                  </tr>

                  <tr class="hover:bg-surface-subtle transition-colors duration-state-change">
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">FS-003</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface" data-design-text-token="body-md">Ruang Peradilan Semu (Moot Court)</td>
                    <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Fasilitas</td>
                    <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums" data-design-text-token="mono-md">28 Nov 2026</td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-body text-label-sm" data-design-text-token="label-sm">Tinjau</span>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                      <div class="inline-flex items-center gap-2">
                        <button type="button" aria-label="Edit FS-003" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                          <span>Edit</span>
                        </button>
                        <button type="button" aria-label="Hapus FS-003" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container inline-flex items-center gap-1 font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Paginasi -->
            <div class="px-4 py-3 border-t border-outline-variant bg-surface flex flex-wrap items-center justify-between gap-4">
              <span class="font-body text-body-md text-on-surface-variant tabular-nums" data-design-text-token="body-md">Menampilkan 1–5 dari 24 entitas</span>
              <div class="inline-flex items-center gap-1">
                <button type="button" class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle font-body text-label-sm" data-design-text-token="label-sm">Sebelumnya</button>
                <button type="button" class="px-3 py-1.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-sm" data-design-text-token="label-sm">1</button>
                <button type="button" class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle font-body text-label-sm" data-design-text-token="label-sm">2</button>
                <button type="button" class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle font-body text-label-sm" data-design-text-token="label-sm">3</button>
                <button type="button" class="px-3 py-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle font-body text-label-sm" data-design-text-token="label-sm">Berikutnya</button>
              </div>
            </div>
          </div>
        </section>
        <section aria-labelledby="admin-shortcuts-heading" class="flex flex-col gap-4">
          <h2 id="admin-shortcuts-heading" class="font-headline text-headline-md text-navy-blue">Kelola Konten</h2>
          <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.beritas.index') }}" class="rounded bg-navy-blue px-4 py-2 text-on-navy-blue">Berita</a>
            <a href="{{ route('admin.pengumumans.index') }}" class="rounded bg-navy-blue px-4 py-2 text-on-navy-blue">Pengumuman</a>
            <a href="{{ route('admin.legal-services.index') }}" class="rounded bg-navy-blue px-4 py-2 text-on-navy-blue">Bantuan Hukum &amp; Artikel</a>
            @if (auth()->user()->role === 'admin')
              <a href="{{ route('admin.prodis.index') }}" class="rounded bg-navy-blue px-4 py-2 text-on-navy-blue">Program Studi</a>
              <a href="{{ route('admin.fasilitas.index') }}" class="rounded bg-navy-blue px-4 py-2 text-on-navy-blue">Fasilitas</a>
              <a href="{{ route('admin.users.index') }}" class="rounded bg-navy-blue px-4 py-2 text-on-navy-blue">Manajemen Pengguna</a>
            @endif
          </div>
        </section>
      </main>
    </div>

  </div>

  <!-- Modal Tambah Data -->
  <div id="crud-modal" hidden class="fixed inset-0 z-50 bg-on-surface/50 flex items-center justify-center p-4">
    <div class="bg-surface border border-outline-variant rounded-md max-w-md w-full p-6 flex flex-col gap-4">
      <div class="flex items-center justify-between border-b border-outline-variant pb-3">
        <h3 class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Tambah Entitas Baru</h3>
        <button id="crud-close" type="button" aria-label="Tutup form" class="p-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="flex flex-col gap-3">
        <label class="flex flex-col gap-1">
          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Judul / Nama Entitas</span>
          <input type="text" placeholder="Masukkan judul..." class="rounded border border-outline-variant bg-surface-subtle text-body-md text-on-surface focus:border-navy-blue focus:ring-navy-blue">
        </label>
        <label class="flex flex-col gap-1">
          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Modul</span>
          <select class="rounded border border-outline-variant bg-surface-subtle text-body-md text-on-surface focus:border-navy-blue focus:ring-navy-blue">
            <option>Berita</option>
            <option>Pengumuman</option>
            <option>Program Studi</option>
            <option>Fasilitas</option>
            <option>Layanan Bantuan Hukum</option>
            <option>Manajemen Pengguna</option>
          </select>
        </label>
      </div>
      <div class="flex items-center justify-end gap-3 pt-2">
        <button id="crud-cancel" type="button" class="px-4 py-2 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle font-body text-label-lg" data-design-text-token="label-lg">Batal</button>
        <button id="crud-save" type="button" class="px-5 py-2 rounded bg-navy-blue text-on-navy-blue hover:bg-navy-hover font-body text-label-lg" data-design-text-token="label-lg">Simpan Perubahan</button>
      </div>
    </div>
  </div>

  <script>
    const mobileToggle = document.getElementById('admin-mobile-toggle');
    const mobileDrawer = document.getElementById('admin-mobile-drawer');
    if (mobileToggle && mobileDrawer) {
      mobileToggle.addEventListener('click', () => {
        if (mobileDrawer.hasAttribute('hidden')) {
          mobileDrawer.removeAttribute('hidden');
        } else {
          mobileDrawer.setAttribute('hidden', '');
        }
      });
    }

    const navBtns = document.querySelectorAll('.admin-nav-btn');
    const pageTitle = document.getElementById('admin-page-title');
    const tableHeading = document.getElementById('table-section-heading');
    navBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const sec = btn.getAttribute('data-section');
        navBtns.forEach((b) => {
          b.classList.remove('bg-navy-hover', 'text-gold-container');
          b.classList.add('text-on-navy-blue');
        });
        document.querySelectorAll('.admin-nav-btn[data-section="' + sec + '"]').forEach((b) => {
          b.classList.add('bg-navy-hover', 'text-gold-container');
          b.classList.remove('text-on-navy-blue');
        });
        pageTitle.textContent = sec;
        tableHeading.textContent = sec === 'Dashboard' ? 'Manajemen Data Terbaru' : 'Daftar ' + sec;
      });
    });

    const adminSearch = document.getElementById('admin-search');
    const rows = document.querySelectorAll('#admin-tbody tr');
    if (adminSearch) {
      adminSearch.addEventListener('input', () => {
        const q = adminSearch.value.toLowerCase();
        rows.forEach((row) => {
          if (row.textContent.toLowerCase().includes(q)) {
            row.removeAttribute('hidden');
          } else {
            row.setAttribute('hidden', '');
          }
        });
      });
    }

    const crudModal = document.getElementById('crud-modal');
    const closeCrud = () => crudModal.setAttribute('hidden', '');
    document.getElementById('btn-tambah').addEventListener('click', () => crudModal.removeAttribute('hidden'));
    document.getElementById('crud-close').addEventListener('click', closeCrud);
    document.getElementById('crud-cancel').addEventListener('click', closeCrud);
    document.getElementById('crud-save').addEventListener('click', closeCrud);
  </script>


</body></html>