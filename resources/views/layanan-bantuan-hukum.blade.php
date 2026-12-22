<!DOCTYPE html><html lang="id"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Layanan Bantuan Hukum &amp; Artikel Hukum — Portal STIH Nusantara</title>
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
  <div class="min-h-screen flex flex-col">

    <!-- Navbar (Identical Shell) -->
    <header class="sticky top-0 z-40 bg-navy-blue text-on-navy-blue border-b-2 border-gold-accent">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-2 sm:gap-4">
          <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">balance</span>
            </div>
            <div class="flex flex-col min-w-0">
              <span class="font-headline text-title-lg text-on-navy-blue leading-none" data-design-text-token="title-lg">STIH Nusantara</span>
              <span class="hidden sm:inline font-body text-label-sm text-gold-container" data-design-text-token="label-sm">Sekolah Tinggi Ilmu Hukum</span>
            </div>
          </a>

          <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded font-body text-label-lg text-on-navy-blue hover:bg-navy-hover hover:text-gold-container transition-colors duration-state-change" data-design-text-token="label-lg">Beranda</a>
            <a href="{{ route('profile') }}" class="px-3 py-2 rounded font-body text-label-lg text-on-navy-blue hover:bg-navy-hover hover:text-gold-container transition-colors duration-state-change" data-design-text-token="label-lg">Profil</a>
            <a href="{{ route('profile') }}#program-studi" class="px-3 py-2 rounded font-body text-label-lg text-on-navy-blue hover:bg-navy-hover hover:text-gold-container transition-colors duration-state-change" data-design-text-token="label-lg">Akademik</a>
            <a href="{{ route('news') }}" class="px-3 py-2 rounded font-body text-label-lg text-on-navy-blue hover:bg-navy-hover hover:text-gold-container transition-colors duration-state-change" data-design-text-token="label-lg">Berita</a>
            <a href="{{ route('news') }}#pengumuman" class="px-3 py-2 rounded font-body text-label-lg text-on-navy-blue hover:bg-navy-hover hover:text-gold-container transition-colors duration-state-change" data-design-text-token="label-lg">Pengumuman</a>
            <a href="{{ route('legal-services') }}" aria-current="page" class="px-3 py-2 rounded-t font-body text-label-lg text-gold-container bg-navy-hover border-b-2 border-gold-accent" data-design-text-token="label-lg">Bantuan Hukum</a>
          </nav>

          <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <a href="{{ route('login') }}" data-component-id="button-gold" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded bg-gold-accent text-on-gold-accent font-body text-label-lg hover:bg-gold-container transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
              <span data-design-text-token="label-lg">Login</span>
            </a>
            <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-gold-accent text-gold-container hover:bg-navy-hover">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
            </button>
          </div>
        </div>
      </div>

      <div id="mobile-menu" hidden class="lg:hidden border-t border-navy-hover bg-navy-blue px-4 py-4">
        <nav class="flex flex-col gap-2" aria-label="Navigasi Mobile">
          <a href="{{ route('home') }}" class="px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg" data-design-text-token="label-lg">Beranda</a>
          <a href="{{ route('profile') }}" class="px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg" data-design-text-token="label-lg">Profil &amp; Akademik</a>
          <a href="{{ route('news') }}" class="px-3 py-2 rounded text-on-navy-blue hover:bg-navy-hover font-body text-label-lg" data-design-text-token="label-lg">Berita &amp; Pengumuman</a>
          <a href="{{ route('legal-services') }}" class="px-3 py-2 rounded bg-navy-hover text-gold-container font-body text-label-lg" data-design-text-token="label-lg">Bantuan Hukum</a>
        </nav>
      </div>
    </header>

    <main class="flex-1">
      <!-- Page Header -->
      <section class="bg-navy-blue text-on-navy-blue py-12 border-b-4 border-gold-accent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
          <span class="font-body text-label-sm text-gold-container uppercase tracking-wider" data-design-text-token="label-sm">Lembaga Bantuan Hukum (legal_services)</span>
          <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-navy-blue" data-design-text-token="display-lg">Layanan Bantuan Hukum &amp; Artikel Hukum</h1>
          <p class="font-body text-body-lg text-navy-subtle max-w-prose" data-design-text-token="body-lg">
            Pendampingan hukum cuma-cuma bagi masyarakat pencari keadilan serta publikasi kajian hukum populer oleh dosen dan advokat publik STIH Nusantara.
          </p>
        </div>
      </section>

      <!-- Filter Kategori & Grid -->
      <section class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
          <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="flex flex-col gap-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-outline-variant pb-1">
              <div role="tablist" aria-label="Filter Kategori Bantuan Hukum" class="inline-flex flex-wrap gap-2">
                <button role="tab" id="tab-legal-layanan" aria-selected="true" aria-controls="panel-legal-layanan" tabindex="0" class="legal-tab-btn px-5 py-3 border-b-2 border-navy-blue text-navy-blue font-body text-label-lg transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Layanan</span>
                </button>
                <button role="tab" id="tab-legal-artikel" aria-selected="false" aria-controls="panel-legal-artikel" tabindex="-1" class="legal-tab-btn px-5 py-3 border-b-2 border-transparent text-on-surface-variant hover:text-navy-blue font-body text-label-lg transition-colors duration-state-change">
                  <span data-design-text-token="label-lg">Artikel</span>
                </button>
              </div>
              <span class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Hotline LBH: <strong class="text-navy-blue">(021) 384-9211</strong></span>
            </div>

            <!-- Panel Layanan -->
            <div role="tabpanel" id="panel-legal-layanan" aria-labelledby="tab-legal-layanan" tabindex="0">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5 h-full min-w-0">
                  <div class="flex flex-col gap-3 min-w-0">
                    <header class="flex flex-wrap items-center justify-between gap-2">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-blue text-on-navy-blue font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-body-md" aria-hidden="true">gavel</span>
                          Layanan
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm" data-design-text-token="label-sm">Pro Bono</span>
                      </div>
                      <span class="font-mono text-mono-md text-on-surface-variant" data-design-text-token="mono-md">LBH-01</span>
                    </header>
                    <h2 class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Konsultasi Hukum Perdata &amp; Keluarga</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
                      Konsultasi dan penyusunan dokumen gugatan terkait sengketa kontrak, hak waris, perceraian, serta perwalian anak bagi warga kurang mampu.
                    </p>
                    <div class="mt-1 bg-surface-subtle border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-3.5 flex flex-col gap-2 min-w-0">
                      <div class="flex items-start gap-2.5 min-w-0">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">calendar_today</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Jadwal Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">Senin – Kamis, 09.00 – 15.00 WIB</span>
                        </div>
                      </div>
                      <div class="flex items-start gap-2.5 min-w-0 pt-1 border-t border-outline-variant">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">call</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Kontak Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface break-words" data-design-text-token="body-md">(021) 384-9211 • lbh-perdata@stih-nusantara.ac.id</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                    <button type="button" data-service="Konsultasi Hukum Perdata &amp; Keluarga" class="detail-btn w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors duration-state-change" data-design-text-token="label-lg">Lihat Detail</button>
                  </footer>
                </article>

                <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5 h-full min-w-0">
                  <div class="flex flex-col gap-3 min-w-0">
                    <header class="flex flex-wrap items-center justify-between gap-2">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-blue text-on-navy-blue font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-body-md" aria-hidden="true">gavel</span>
                          Layanan
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm" data-design-text-token="label-sm">Litigasi Pidana</span>
                      </div>
                      <span class="font-mono text-mono-md text-on-surface-variant" data-design-text-token="mono-md">LBH-02</span>
                    </header>
                    <h2 class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Pendampingan Perkara Pidana</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
                      Pembelaan hukum gratis oleh advokat publik LBH STIH Nusantara sejak tahap pemeriksaan di kepolisian, kejaksaan, hingga persidangan pengadilan.
                    </p>
                    <div class="mt-1 bg-surface-subtle border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-3.5 flex flex-col gap-2 min-w-0">
                      <div class="flex items-start gap-2.5 min-w-0">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">calendar_today</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Jadwal Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">Senin – Jumat, 08.30 – 16.00 WIB</span>
                        </div>
                      </div>
                      <div class="flex items-start gap-2.5 min-w-0 pt-1 border-t border-outline-variant">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">call</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Kontak Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface break-words" data-design-text-token="body-md">(021) 384-9212 • lbh-pidana@stih-nusantara.ac.id</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                    <button type="button" data-service="Pendampingan Perkara Pidana" class="detail-btn w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors duration-state-change" data-design-text-token="label-lg">Lihat Detail</button>
                  </footer>
                </article>

                <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5 h-full min-w-0">
                  <div class="flex flex-col gap-3 min-w-0">
                    <header class="flex flex-wrap items-center justify-between gap-2">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-blue text-on-navy-blue font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-body-md" aria-hidden="true">gavel</span>
                          Layanan
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm" data-design-text-token="label-sm">Non-Litigasi</span>
                      </div>
                      <span class="font-mono text-mono-md text-on-surface-variant" data-design-text-token="mono-md">LBH-03</span>
                    </header>
                    <h2 class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Mediasi Hubungan Industrial &amp; Tenaga Kerja</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
                      Fasilitasi perundingan bipartit dan mediasi perselisihan hak pekerja, pemutusan hubungan kerja, serta jaminan sosial ketenagakerjaan.
                    </p>
                    <div class="mt-1 bg-surface-subtle border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-3.5 flex flex-col gap-2 min-w-0">
                      <div class="flex items-start gap-2.5 min-w-0">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">calendar_today</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Jadwal Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">Selasa &amp; Kamis, 10.00 – 15.00 WIB</span>
                        </div>
                      </div>
                      <div class="flex items-start gap-2.5 min-w-0 pt-1 border-t border-outline-variant">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">call</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Kontak Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface break-words" data-design-text-token="body-md">(021) 384-9213 • mediasi@stih-nusantara.ac.id</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                    <button type="button" data-service="Mediasi Hubungan Industrial &amp; Tenaga Kerja" class="detail-btn w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors duration-state-change" data-design-text-token="label-lg">Lihat Detail</button>
                  </footer>
                </article>

                <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5 h-full min-w-0">
                  <div class="flex flex-col gap-3 min-w-0">
                    <header class="flex flex-wrap items-center justify-between gap-2">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-blue text-on-navy-blue font-body text-label-sm" data-design-text-token="label-sm">
                          <span class="material-symbols-outlined text-body-md" aria-hidden="true">gavel</span>
                          Layanan
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm" data-design-text-token="label-sm">Klinik Hukum</span>
                      </div>
                      <span class="font-mono text-mono-md text-on-surface-variant" data-design-text-token="mono-md">LBH-04</span>
                    </header>
                    <h2 class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Klinik Hukum Pertanahan &amp; Agraria</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
                      Verifikasi sertifikat hak atas tanah, pendampingan sengketa batas lahan warga, serta konsultasi pendaftaran tanah sistematis lengkap.
                    </p>
                    <div class="mt-1 bg-surface-subtle border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-3.5 flex flex-col gap-2 min-w-0">
                      <div class="flex items-start gap-2.5 min-w-0">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">calendar_today</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Jadwal Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface" data-design-text-token="body-md">Rabu &amp; Jumat, 09.00 – 14.00 WIB</span>
                        </div>
                      </div>
                      <div class="flex items-start gap-2.5 min-w-0 pt-1 border-t border-outline-variant">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">call</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue" data-design-text-token="label-sm">Kontak Konsultasi</span>
                          <span class="font-body text-body-md text-on-surface break-words" data-design-text-token="body-md">(021) 384-9214 • agraria@stih-nusantara.ac.id</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                    <button type="button" data-service="Klinik Hukum Pertanahan &amp; Agraria" class="detail-btn w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors duration-state-change" data-design-text-token="label-lg">Lihat Detail</button>
                  </footer>
                </article>
              </div>
            </div>

            <!-- Panel Artikel -->
            <div role="tabpanel" id="panel-legal-artikel" aria-labelledby="tab-legal-artikel" tabindex="0" hidden>
              <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 h-full min-w-0">
                  <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm" data-design-text-token="label-sm">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">article</span>
                        Artikel
                      </span>
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm" data-design-text-token="label-sm">Hukum Pidana</span>
                    </div>
                    <h2 class="font-headline text-title-lg text-navy-blue" data-design-text-token="title-lg">Penerapan Keadilan Restoratif dalam Tindak Pidana Ringan</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Tinjauan yuridis syarat pemulihan korban dan kesepakatan damai di tingkat penyidikan serta penuntutan.</p>
                  </div>
                  <div class="pt-4 border-t border-outline-variant flex items-center justify-between gap-3">
                    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">5 Menit Baca</span>
                    <button type="button" data-service="Artikel: Keadilan Restoratif" class="detail-btn px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover" data-design-text-token="label-lg">Lihat Detail</button>
                  </div>
                </article>

                <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 h-full min-w-0">
                  <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm" data-design-text-token="label-sm">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">article</span>
                        Artikel
                      </span>
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm" data-design-text-token="label-sm">Hukum Perdata</span>
                    </div>
                    <h2 class="font-headline text-title-lg text-navy-blue" data-design-text-token="title-lg">Kekuatan Pembuktian Kontrak Elektronik di Pengadilan</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Analisis keabsahan tanda tangan elektronik tersertifikasi dalam sengketa wanprestasi transaksi niaga digital.</p>
                  </div>
                  <div class="pt-4 border-t border-outline-variant flex items-center justify-between gap-3">
                    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">6 Menit Baca</span>
                    <button type="button" data-service="Artikel: Kontrak Elektronik" class="detail-btn px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover" data-design-text-token="label-lg">Lihat Detail</button>
                  </div>
                </article>

                <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 h-full min-w-0">
                  <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm" data-design-text-token="label-sm">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">article</span>
                        Artikel
                      </span>
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm" data-design-text-token="label-sm">Bantuan Hukum</span>
                    </div>
                    <h2 class="font-headline text-title-lg text-navy-blue" data-design-text-token="title-lg">Syarat Pengajuan Bantuan Hukum Cuma-Cuma Berdasarkan UU No. 16/2011</h2>
                    <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">Panduan lengkap bagi masyarakat tidak mampu untuk menyiapkan Surat Keterangan Tidak Mampu dan berkas perkara.</p>
                  </div>
                  <div class="pt-4 border-t border-outline-variant flex items-center justify-between gap-3">
                    <span class="font-body text-label-sm text-on-surface-variant" data-design-text-token="label-sm">4 Menit Baca</span>
                    <button type="button" data-service="Artikel: Syarat Bantuan Hukum" class="detail-btn px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover" data-design-text-token="label-lg">Lihat Detail</button>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="bg-surface-subtle py-10 md:py-14">
        <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
          <form method="get" action="{{ route('legal-services') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
            <label for="legal-type" class="font-medium text-navy-blue">Filter konten</label>
            <select id="legal-type" name="tipe" class="rounded border border-outline-variant bg-surface px-4 py-2">
              <option value="" @selected(!$selectedType)>Semua</option>
              <option value="bantuan_hukum" @selected($selectedType === 'bantuan_hukum')>Bantuan Hukum</option>
              <option value="artikel_hukum" @selected($selectedType === 'artikel_hukum')>Artikel Hukum</option>
            </select>
            <button class="rounded bg-navy-blue px-5 py-2 text-on-navy-blue">Terapkan</button>
          </form>
          @if ($selectedType !== 'artikel_hukum')
          <section aria-labelledby="database-legal-services-heading">
            <h2 id="database-legal-services-heading" class="mb-5 font-headline text-headline-md text-navy-blue">Layanan Bantuan Hukum</h2>
            <div class="grid gap-4 md:grid-cols-2">
              @forelse ($legalServices as $item)
                <article class="rounded border border-outline-variant bg-surface p-5">
                  <span class="text-xs uppercase tracking-wide text-gold-text">Bantuan Hukum</span>
                  <h3 class="mt-1 font-semibold text-navy-blue"><a href="{{ route('legal-service.show', $item->slug) }}" class="hover:underline">{{ $item->judul }}</a></h3>
                  <p class="mt-2 text-sm text-on-surface-variant">{{ $item->ringkasan }}</p>
                </article>
              @empty
                <p class="text-on-surface-variant">Belum ada layanan yang dipublikasikan.</p>
              @endforelse
            </div>
            {{ $legalServices->links() }}
          </section>
          @endif
          @if ($selectedType !== 'bantuan_hukum')
          <section aria-labelledby="database-legal-articles-heading">
            <h2 id="database-legal-articles-heading" class="mb-5 font-headline text-headline-md text-navy-blue">Artikel Hukum</h2>
            <div class="grid gap-4 md:grid-cols-2">
              @forelse ($legalArticles as $item)
                <article class="rounded border border-outline-variant bg-surface p-5">
                  <h3 class="font-semibold text-navy-blue"><a href="{{ route('legal-service.show', $item->slug) }}" class="hover:underline">{{ $item->judul }}</a></h3>
                  <p class="mt-2 text-sm text-on-surface-variant">{{ $item->ringkasan }}</p>
                  @if ($item->sumber_referensi)<p class="mt-3 whitespace-pre-line text-xs text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->sumber_referensi, 200) }}</p>@endif
                </article>
              @empty
                <p class="text-on-surface-variant">Belum ada artikel hukum yang dipublikasikan.</p>
              @endforelse
            </div>
            {{ $legalArticles->links() }}
          </section>
          @endif
        </div>
      </section>
    </main>

    <!-- Detail Modal -->
    <div id="service-modal" hidden class="fixed inset-0 z-50 bg-on-surface/50 flex items-center justify-center p-4">
      <div class="bg-surface border border-outline-variant rounded-md max-w-lg w-full p-6 flex flex-col gap-4">
        <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-3">
          <h3 id="modal-title" class="font-headline text-headline-md text-navy-blue" data-design-text-token="headline-md">Detail Layanan</h3>
          <button id="modal-close" type="button" aria-label="Tutup detail" class="p-1.5 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-subtle">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
          </button>
        </div>
        <p class="font-body text-body-md text-on-surface-variant" data-design-text-token="body-md">
          Pemohon layanan bantuan hukum wajib membawa fotokopi KTP, Surat Keterangan Tidak Mampu (SKTM) dari kelurahan setempat, serta salinan dokumen perkara terkait saat datang ke Klinik LBH STIH Nusantara.
        </p>
        <div class="flex items-center justify-end gap-3 pt-2">
          <button id="modal-ok" type="button" class="px-5 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover" data-design-text-token="label-lg">Tutup</button>
        </div>
      </div>
    </div>

    <!-- Footer (Identical Shell) -->
    <footer class="bg-navy-blue text-on-navy-blue border-t-4 border-gold-accent">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-gold-accent/40">
          <div class="md:col-span-5 flex flex-col gap-4">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">balance</span>
              </div>
              <div>
                <div class="font-headline text-title-lg text-on-navy-blue" data-design-text-token="title-lg">STIH Nusantara</div>
                <div class="font-body text-label-sm text-gold-accent font-semibold" data-design-text-token="label-sm">Sekolah Tinggi Ilmu Hukum</div>
              </div>
            </div>
            <p class="font-body text-body-md text-navy-subtle max-w-prose" data-design-text-token="body-md">
              Institusi pendidikan tinggi hukum yang berdedikasi mencetak lulusan berintegritas, profesional, dan berpihak pada nilai-nilai keadilan.
            </p>
          </div>

          <div class="md:col-span-4 flex flex-col gap-3">
            <h3 class="font-headline text-title-md text-gold-accent pb-2 border-b border-gold-accent/40 w-fit" data-design-text-token="title-md">Alamat &amp; Kontak Kampus</h3>
            <div class="flex items-start gap-2 font-body text-body-md text-navy-subtle" data-design-text-token="body-md">
              <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">location_on</span>
              <span>Jl. Keadilan Agung No. 45, Menteng, Jakarta Pusat 10110</span>
            </div>
            <div class="flex items-center gap-2 font-body text-body-md text-navy-subtle" data-design-text-token="body-md">
              <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">call</span>
              <span class="tabular-nums">(021) 384-9210 • LBH: (021) 384-9211</span>
            </div>
            <div class="flex items-center gap-2 font-body text-body-md text-navy-subtle" data-design-text-token="body-md">
              <span class="material-symbols-outlined text-title-md text-gold-accent shrink-0" aria-hidden="true">mail</span>
              <span>humas@stih-nusantara.ac.id</span>
            </div>
          </div>

          <div class="md:col-span-3 flex flex-col gap-3">
            <h3 class="font-headline text-title-md text-gold-accent pb-2 border-b border-gold-accent/40 w-fit" data-design-text-token="title-md">Tautan Cepat</h3>
            <ul class="flex flex-col gap-2 font-body text-body-md text-navy-subtle">
              <li><a href="{{ route('profile') }}" class="hover:text-gold-accent transition-colors" data-design-text-token="body-md">Profil &amp; Program Studi</a></li>
              <li><a href="{{ route('news') }}" class="hover:text-gold-accent transition-colors" data-design-text-token="body-md">Berita &amp; Pengumuman</a></li>
              <li><a href="{{ route('legal-services') }}" class="hover:text-gold-accent transition-colors" data-design-text-token="body-md">Layanan Bantuan Hukum</a></li>
              <li><a href="{{ route('login') }}" class="hover:text-gold-accent transition-colors" data-design-text-token="body-md">Login Admin &amp; Editor</a></li>
            </ul>
          </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-body text-label-sm text-navy-subtle">
          <span data-design-text-token="label-sm">© 2026 Sekolah Tinggi Ilmu Hukum Nusantara. Seluruh hak cipta dilindungi.</span>
          <span class="text-gold-accent" data-design-text-token="label-sm">SK Mendikbudristek No. 412/E/O/2024</span>
        </div>
      </div>
    </footer>

  </div>

  <script>
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
      menuBtn.addEventListener('click', () => {
        const isHidden = mobileMenu.hasAttribute('hidden');
        if (isHidden) {
          mobileMenu.removeAttribute('hidden');
          menuBtn.setAttribute('aria-expanded', 'true');
        } else {
          mobileMenu.setAttribute('hidden', '');
          menuBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }

    const legalTabs = document.querySelectorAll('.legal-tab-btn');
    const panelLayanan = document.getElementById('panel-legal-layanan');
    const panelArtikel = document.getElementById('panel-legal-artikel');

    legalTabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        legalTabs.forEach((b) => {
          b.setAttribute('aria-selected', 'false');
          b.setAttribute('tabindex', '-1');
          b.classList.remove('border-navy-blue', 'text-navy-blue');
          b.classList.add('border-transparent', 'text-on-surface-variant');
        });
        btn.setAttribute('aria-selected', 'true');
        btn.setAttribute('tabindex', '0');
        btn.classList.add('border-navy-blue', 'text-navy-blue');
        btn.classList.remove('border-transparent', 'text-on-surface-variant');

        if (btn.id === 'tab-legal-layanan') {
          panelLayanan.removeAttribute('hidden');
          panelArtikel.setAttribute('hidden', '');
        } else {
          panelArtikel.removeAttribute('hidden');
          panelLayanan.setAttribute('hidden', '');
        }
      });
    });

    const modal = document.getElementById('service-modal');
    const modalTitle = document.getElementById('modal-title');
    const closeModal = () => modal.setAttribute('hidden', '');
    document.querySelectorAll('.detail-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        modalTitle.textContent = btn.getAttribute('data-service');
        modal.removeAttribute('hidden');
      });
    });
    document.getElementById('modal-close').addEventListener('click', closeModal);
    document.getElementById('modal-ok').addEventListener('click', closeModal);
  </script>


</body></html>