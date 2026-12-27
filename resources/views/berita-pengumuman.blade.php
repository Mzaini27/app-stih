@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Portal STIH Nusantara')

@section('content')
  <!-- Page Header + Search -->
  <section class="bg-navy-blue text-on-navy-blue py-10 md:py-12 border-b-4 border-gold-accent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div class="flex flex-col gap-2">
        <span class="font-body text-label-sm text-gold-container uppercase tracking-wider">Warta &amp; Informasi Resmi</span>
        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-navy-blue">Berita &amp; Pengumuman</h1>
      </div>

      <form method="get" action="{{ route('news') }}" class="w-full md:w-[440px] flex gap-2">
        @if ($selectedKind)
          <input type="hidden" name="jenis" value="{{ $selectedKind }}">
        @endif
        <div class="relative flex-1 min-w-0">
          <label for="news-search" class="sr-only">Cari berita atau pengumuman</label>
          <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
          <input id="news-search" name="q" value="{{ $search }}" type="search" placeholder="Cari berita atau pengumuman..." class="w-full pl-10 pr-3 py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-body text-body-md focus:border-gold-accent focus:ring-gold-accent">
        </div>
        <button type="submit" class="px-4 sm:px-5 py-2.5 rounded bg-gold-accent text-on-gold-accent font-body text-label-lg hover:bg-gold-container transition-colors shrink-0">Cari</button>
      </form>
    </div>
  </section>

  <section class="py-10 md:py-14 bg-surface-subtle">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-10">

      <!-- Filter Jenis -->
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="inline-flex flex-wrap items-center gap-2 bg-surface p-1.5 rounded-md border border-outline-variant">
          <a href="{{ route('news', array_filter(['q' => $search])) }}" class="px-4 py-2 rounded font-body text-label-lg transition-colors {{ !$selectedKind ? 'bg-navy-blue text-on-navy-blue' : 'text-on-surface-variant hover:text-navy-blue' }}">Semua</a>
          <a href="{{ route('news', array_filter(['jenis' => 'berita', 'q' => $search])) }}" class="px-4 py-2 rounded font-body text-label-lg transition-colors {{ $selectedKind === 'berita' ? 'bg-navy-blue text-on-navy-blue' : 'text-on-surface-variant hover:text-navy-blue' }}">Berita</a>
          <a href="{{ route('news', array_filter(['jenis' => 'pengumuman', 'q' => $search])) }}" class="px-4 py-2 rounded font-body text-label-lg transition-colors {{ $selectedKind === 'pengumuman' ? 'bg-navy-blue text-on-navy-blue' : 'text-on-surface-variant hover:text-navy-blue' }}">Pengumuman</a>
        </div>
        @if ($search !== '')
          <div class="flex items-center gap-2 text-body-md text-on-surface-variant">
            <span>Hasil pencarian: <strong class="text-navy-blue">“{{ $search }}”</strong></span>
            <a href="{{ route('news', array_filter(['jenis' => $selectedKind])) }}" class="text-gold-text underline font-medium">Reset</a>
          </div>
        @endif
      </div>

      <!-- Berita Kampus -->
      @if ($selectedKind !== 'pengumuman')
        <section id="berita" aria-labelledby="database-news-heading" class="flex flex-col gap-6">
          <div class="border-b border-outline-variant pb-3">
            <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Warta Terkini</span>
            <h2 id="database-news-heading" class="font-headline text-headline-lg-mobile md:text-headline-md text-navy-blue">Berita Kampus</h2>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @forelse ($beritas as $item)
              @php
                $newsImage = \App\Support\Media::url($item->gambar) ?? asset('images/berita_seminar.jpg');
              @endphp
              <article class="bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col h-full min-w-0 hover:border-navy-blue transition-colors">
                <a href="{{ route('berita.show', $item->slug) }}" class="block shrink-0">
                  <img src="{{ $newsImage }}" alt="{{ $item->judul }}" class="w-full h-48 object-cover">
                </a>
                <div class="p-5 flex flex-col justify-between gap-4 flex-1">
                  <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm">{{ $item->kategori }}</span>
                      <time class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $item->published_at?->format('d M Y') }}</time>
                    </div>
                    <h3 class="font-headline text-title-lg text-navy-blue">
                      <a href="{{ route('berita.show', $item->slug) }}" class="hover:underline">{{ $item->judul }}</a>
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                  </div>
                  <div class="pt-3 border-t border-outline-variant">
                    <a href="{{ route('berita.show', $item->slug) }}" class="font-body text-label-lg text-navy-blue hover:text-gold-text inline-flex items-center gap-1">
                      Baca Selengkapnya <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                  </div>
                </div>
              </article>
            @empty
              <div class="md:col-span-2 lg:col-span-3 rounded-md border border-outline-variant bg-surface p-8 text-center text-on-surface-variant">
                Tidak ada berita yang cocok.
              </div>
            @endforelse
          </div>

          @if ($beritas->hasPages())
            <div class="pt-2">{{ $beritas->links() }}</div>
          @endif
        </section>
      @endif

      <!-- Pengumuman Aktif -->
      @if ($selectedKind !== 'berita')
        <section id="pengumuman" aria-labelledby="database-announcements-heading" class="flex flex-col gap-6">
          <div class="border-b border-outline-variant pb-3">
            <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Papan Informasi</span>
            <h2 id="database-announcements-heading" class="font-headline text-headline-lg-mobile md:text-headline-md text-navy-blue">Pengumuman Aktif</h2>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-stretch">
            @forelse ($pengumumans as $item)
              <article class="bg-surface border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-5 flex flex-col justify-between gap-3 h-full min-w-0 hover:border-navy-blue transition-colors">
                <div class="flex flex-col gap-2">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm">Pengumuman</span>
                    @if ($item->tanggal_berlaku)
                      <time class="font-mono text-mono-md text-on-surface-variant tabular-nums">Berlaku {{ $item->tanggal_berlaku->format('d M Y') }}</time>
                    @endif
                  </div>
                  <h3 class="font-headline text-title-lg text-navy-blue">
                    <a href="{{ route('pengumuman.show', $item->slug) }}" class="hover:underline">{{ $item->judul }}</a>
                  </h3>
                  <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->isi, 200) }}</p>
                </div>
                <a href="{{ route('pengumuman.show', $item->slug) }}" class="font-body text-label-sm text-navy-blue hover:text-gold-text inline-flex items-center gap-1 pt-2">
                  Lihat Rincian <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                </a>
              </article>
            @empty
              <div class="md:col-span-2 rounded-md border border-outline-variant bg-surface p-8 text-center text-on-surface-variant">
                Tidak ada pengumuman aktif yang cocok.
              </div>
            @endforelse
          </div>

          @if ($pengumumans->hasPages())
            <div class="pt-2">{{ $pengumumans->links() }}</div>
          @endif
        </section>
      @endif

    </div>
  </section>
@endsection
