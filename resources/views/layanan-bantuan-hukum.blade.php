@extends('layouts.public')

@section('title', 'Layanan Bantuan Hukum & Artikel Hukum — Portal STIH Nusantara')

@section('content')
  <!-- Page Header -->
  <section class="bg-navy-blue text-on-navy-blue py-12 border-b-4 border-gold-accent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
      <span class="font-body text-label-sm text-gold-container uppercase tracking-wider">Lembaga Bantuan Hukum STIH Nusantara</span>
      <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-navy-blue">Layanan Bantuan Hukum &amp; Artikel Hukum</h1>
      <p class="font-body text-body-lg text-navy-subtle max-w-prose">
        Pendampingan hukum cuma-cuma bagi masyarakat pencari keadilan serta publikasi artikel edukasi hukum oleh dosen dan advokat publik STIH Nusantara.
      </p>
    </div>
  </section>

  <!-- Filter Kategori & Konten -->
  <section class="py-10 md:py-14 bg-surface-subtle">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">

      <!-- Category Filter Tabs -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant pb-3">
        <nav aria-label="Filter Kategori Bantuan Hukum" class="inline-flex flex-wrap gap-2">
          <a href="{{ route('legal-services') }}" class="px-4 py-2 rounded font-body text-label-lg transition-colors {{ !$selectedType ? 'bg-navy-blue text-on-navy-blue' : 'bg-surface border border-outline-variant text-on-surface-variant hover:text-navy-blue' }}">
            Semua
          </a>
          <a href="{{ route('legal-services', ['tipe' => 'bantuan_hukum']) }}" class="px-4 py-2 rounded font-body text-label-lg transition-colors {{ $selectedType === 'bantuan_hukum' ? 'bg-navy-blue text-on-navy-blue' : 'bg-surface border border-outline-variant text-on-surface-variant hover:text-navy-blue' }}">
            Layanan
          </a>
          <a href="{{ route('legal-services', ['tipe' => 'artikel_hukum']) }}" class="px-4 py-2 rounded font-body text-label-lg transition-colors {{ $selectedType === 'artikel_hukum' ? 'bg-navy-blue text-on-navy-blue' : 'bg-surface border border-outline-variant text-on-surface-variant hover:text-navy-blue' }}">
            Artikel Hukum
          </a>
        </nav>
        <span class="font-body text-body-md text-on-surface-variant">Hotline LBH: <strong class="text-navy-blue tabular-nums">(021) 384-9211</strong></span>
      </div>

      <!-- Layanan Bantuan Hukum -->
      @if ($selectedType !== 'artikel_hukum')
        <section aria-labelledby="database-legal-services-heading" class="flex flex-col gap-6">
          <div>
            <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Pendampingan Pro Bono</span>
            <h2 id="database-legal-services-heading" class="font-headline text-headline-lg-mobile md:text-headline-md text-navy-blue">Layanan Bantuan Hukum</h2>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            @forelse ($legalServices as $item)
              @php
                $serviceImage = \App\Support\Media::url($item->gambar);
              @endphp
              <article class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full min-w-0">
                @if ($serviceImage)
                  <img src="{{ $serviceImage }}" alt="{{ $item->judul }}" class="w-full h-44 object-cover">
                @endif
                <div class="p-6 flex flex-col justify-between gap-5 flex-1">
                  <div class="flex flex-col gap-3 min-w-0">
                    <header class="flex flex-wrap items-center justify-between gap-2">
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-blue text-on-navy-blue font-body text-label-sm">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">gavel</span>
                        Layanan
                      </span>
                      <span class="font-mono text-mono-md text-on-surface-variant">LBH-{{ str_pad((string) $item->id, 2, '0', STR_PAD_LEFT) }}</span>
                    </header>
                    <h3 class="font-headline text-headline-md text-navy-blue">
                      <a href="{{ route('legal-service.show', $item->slug) }}" class="hover:underline">{{ $item->judul }}</a>
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                    @if ($item->jadwal_kontak)
                      <div class="mt-1 bg-surface-subtle border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-3.5 flex items-start gap-2.5 min-w-0">
                        <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">calendar_today</span>
                        <div class="flex flex-col min-w-0">
                          <span class="font-body text-label-sm text-navy-blue">Jadwal &amp; Kontak</span>
                          <span class="font-body text-body-md text-on-surface break-words">{{ $item->jadwal_kontak }}</span>
                        </div>
                      </div>
                    @endif
                  </div>
                  <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                    <a href="{{ route('legal-service.show', $item->slug) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors">
                      <span>Lihat Detail</span>
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                  </footer>
                </div>
              </article>
            @empty
              <div class="md:col-span-2 rounded-md border border-outline-variant bg-surface p-8 text-center text-on-surface-variant">
                Belum ada layanan bantuan hukum yang dipublikasikan.
              </div>
            @endforelse
          </div>

          @if ($legalServices->hasPages())
            <div class="pt-2">{{ $legalServices->links() }}</div>
          @endif
        </section>
      @endif

      <!-- Artikel Hukum -->
      @if ($selectedType !== 'bantuan_hukum')
        <section aria-labelledby="database-legal-articles-heading" class="flex flex-col gap-6">
          <div>
            <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Literasi &amp; Edukasi</span>
            <h2 id="database-legal-articles-heading" class="font-headline text-headline-lg-mobile md:text-headline-md text-navy-blue">Artikel Hukum</h2>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @forelse ($legalArticles as $item)
              @php
                $articleImage = \App\Support\Media::url($item->gambar);
              @endphp
              <article class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full min-w-0">
                @if ($articleImage)
                  <img src="{{ $articleImage }}" alt="{{ $item->judul }}" class="w-full h-40 object-cover">
                @endif
                <div class="p-6 flex flex-col justify-between gap-4 flex-1">
                  <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">article</span>
                        Artikel
                      </span>
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm">Edukasi Hukum</span>
                    </div>
                    <h3 class="font-headline text-title-lg text-navy-blue">
                      <a href="{{ route('legal-service.show', $item->slug) }}" class="hover:underline">{{ $item->judul }}</a>
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                    @if ($item->sumber_referensi)
                      <p class="text-xs text-on-surface-variant border-l-2 border-gold-accent pl-3 whitespace-pre-line break-words">{{ \Illuminate\Support\Str::limit($item->sumber_referensi, 150) }}</p>
                    @endif
                  </div>
                  <div class="pt-4 border-t border-outline-variant flex items-center justify-end">
                    <a href="{{ route('legal-service.show', $item->slug) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors">
                      Baca Artikel
                    </a>
                  </div>
                </div>
              </article>
            @empty
              <div class="md:col-span-2 lg:col-span-3 rounded-md border border-outline-variant bg-surface p-8 text-center text-on-surface-variant">
                Belum ada artikel hukum yang dipublikasikan.
              </div>
            @endforelse
          </div>

          @if ($legalArticles->hasPages())
            <div class="pt-2">{{ $legalArticles->links() }}</div>
          @endif
        </section>
      @endif

    </div>
  </section>
@endsection
