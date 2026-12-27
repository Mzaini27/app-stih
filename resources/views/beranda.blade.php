@extends('layouts.public')

@section('title', 'Beranda — Portal STIH Nusantara')

@section('content')
  <!-- Hero Banner -->
  <section class="relative bg-navy-blue text-on-navy-blue overflow-hidden border-b-4 border-gold-accent">
    <img src="{{ asset('images/hero_kampus_stih.jpg') }}" alt="Gedung Kampus Sekolah Tinggi Ilmu Hukum Nusantara" class="absolute inset-0 w-full h-full object-cover opacity-15">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-24">
      <div class="max-w-3xl flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-wrap items-center gap-3">
          <span class="w-10 h-1 bg-gold-accent rounded-full"></span>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm uppercase tracking-wider">Terakreditasi Unggul BAN-PT • Sejak 1988</span>
        </div>
        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-navy-blue text-balance">
          Menegakkan Keadilan Melalui Pendidikan Hukum Unggul
        </h1>
        <p class="font-body text-body-lg text-gold-container max-w-prose text-pretty">
          Mencetak sarjana, magister, dan praktisi hukum yang berintegritas tinggi, menguasai asas hukum nasional, serta hadir melayani masyarakat melalui Lembaga Bantuan Hukum kampus.
        </p>
        <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-2">
          <a href="{{ route('legal-services') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-gold-accent text-on-gold-accent font-body text-label-lg hover:bg-gold-container transition-colors">
            <span>Lihat Layanan Bantuan Hukum</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ route('profile') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded border-2 border-gold-accent bg-navy-blue text-gold-container font-body text-label-lg hover:bg-navy-hover transition-colors">
            <span>Profil &amp; Akademik</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Sambutan Ketua STIH -->
  <section class="bg-surface border-b border-outline-variant py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-4">
          <div class="rounded-md overflow-hidden border border-outline-variant bg-surface-subtle max-w-xs sm:max-w-sm mx-auto shadow-sm">
            <img src="{{ asset('images/ketua_stih.jpg') }}" alt="Prof. Dr. H. Hendrawan Kusuma, S.H., M.H." class="w-full aspect-[3/4] object-cover">
          </div>
        </div>
        <div class="lg:col-span-8 flex flex-col gap-5">
          <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Sambutan Ketua STIH Nusantara</span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue text-balance">
            “Hukum bukan sekadar deretan pasal, melainkan kompas moral untuk menjaga martabat manusia.”
          </h2>
          <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
            Selamat datang di Portal Resmi Sekolah Tinggi Ilmu Hukum Nusantara. Selama hampir empat dekade, kami memadukan ketajaman teori hukum, simulasi peradilan semu, dan pengabdian hukum langsung kepada masyarakat agar lulusan kami siap menjadi penegak hukum yang adil dan berani.
          </p>
          <div class="pt-3 border-t border-outline-variant flex flex-col gap-0.5">
            <span class="font-headline text-title-lg text-navy-blue">Prof. Dr. H. Hendrawan Kusuma, S.H., M.H.</span>
            <span class="font-body text-body-md text-on-surface-variant">Ketua Sekolah Tinggi Ilmu Hukum Nusantara</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Berita Terbaru & Pengumuman Penting -->
  <section class="py-12 md:py-16 bg-surface-subtle border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

        <!-- Berita Terbaru -->
        <div class="lg:col-span-8 flex flex-col gap-6 min-w-0">
          <div class="flex flex-wrap items-end justify-between gap-4 border-b border-outline-variant pb-4">
            <div>
              <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Warta Kampus</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Berita Terbaru</h2>
            </div>
            <a href="{{ route('news') }}" class="font-body text-label-lg text-navy-blue hover:text-gold-text inline-flex items-center gap-1">
              <span>Lihat Semua</span>
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            @forelse ($latestNews as $index => $item)
              @php
                $newsImage = \App\Support\Media::url($item->gambar) ?? asset('images/berita_seminar.jpg');
              @endphp
              @if ($index === 0)
                <a href="{{ route('berita.show', $item->slug) }}" class="md:col-span-2 group bg-surface border border-outline-variant rounded-md overflow-hidden grid grid-cols-1 sm:grid-cols-2 hover:border-navy-blue transition-colors">
                  <img src="{{ $newsImage }}" alt="{{ $item->judul }}" class="w-full h-56 sm:h-full object-cover">
                  <div class="p-6 flex flex-col justify-between gap-4">
                    <div class="flex flex-col gap-2">
                      <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">{{ $item->kategori }}</span>
                        <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $item->published_at?->format('d M Y') }}</span>
                      </div>
                      <h3 class="font-headline text-headline-md text-navy-blue group-hover:text-navy-hover">{{ $item->judul }}</h3>
                      <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                    </div>
                    <span class="font-body text-label-lg text-navy-blue inline-flex items-center gap-1">
                      Baca Selengkapnya
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </span>
                  </div>
                </a>
              @else
                <a href="{{ route('berita.show', $item->slug) }}" class="group bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-3 hover:border-navy-blue transition-colors h-full">
                  <div class="flex flex-col gap-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">{{ $item->kategori }}</span>
                      <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $item->published_at?->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-headline text-title-lg text-navy-blue group-hover:text-navy-hover">{{ $item->judul }}</h3>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                  </div>
                  <span class="font-body text-label-sm text-navy-blue inline-flex items-center gap-1 pt-2">
                    Baca Berita <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                  </span>
                </a>
              @endif
            @empty
              <div class="md:col-span-2 rounded-md border border-outline-variant bg-surface p-8 text-center text-on-surface-variant">
                Belum ada berita yang diterbitkan.
              </div>
            @endforelse
          </div>
        </div>

        <!-- Pengumuman Penting -->
        <div class="lg:col-span-4 flex flex-col gap-6 min-w-0">
          <div class="flex flex-wrap items-end justify-between gap-4 border-b border-outline-variant pb-4">
            <div>
              <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Papan Informasi</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Pengumuman</h2>
            </div>
            <a href="{{ route('news', ['jenis' => 'pengumuman']) }}#pengumuman" class="font-body text-label-lg text-navy-blue hover:text-gold-text">Arsip</a>
          </div>

          <div class="bg-surface border border-outline-variant rounded-md divide-y divide-outline-variant">
            @forelse ($latestAnnouncements as $item)
              <a href="{{ route('pengumuman.show', $item->slug) }}" class="block p-5 hover:bg-surface-subtle transition-colors">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm">Penting</span>
                  <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">
                    {{ $item->tanggal_berlaku ? $item->tanggal_berlaku->format('d M Y') : $item->created_at->format('d M Y') }}
                  </span>
                </div>
                <h3 class="font-body text-title-md text-navy-blue mb-1">{{ $item->judul }}</h3>
                <p class="font-body text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->isi, 120) }}</p>
              </a>
            @empty
              <div class="p-6 text-center text-body-md text-on-surface-variant">
                Belum ada pengumuman aktif.
              </div>
            @endforelse
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Cuplikan Layanan Bantuan Hukum & Artikel Hukum -->
  <section x-data="{ tab: 'layanan' }" class="py-12 md:py-16 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
          <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Lembaga Bantuan Hukum STIH</span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Layanan Bantuan Hukum &amp; Artikel Hukum</h2>
        </div>
        <a href="{{ route('legal-services') }}" class="font-body text-label-lg text-navy-blue hover:text-gold-text inline-flex items-center gap-1">
          <span>Buka Halaman Khusus</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="flex flex-col gap-6">
        <div role="tablist" aria-label="Filter Layanan dan Artikel Hukum" class="inline-flex border-b border-outline-variant gap-2">
          <button type="button" role="tab" @click="tab = 'layanan'" :aria-selected="(tab === 'layanan').toString()" :class="tab === 'layanan' ? 'border-navy-blue text-navy-blue' : 'border-transparent text-on-surface-variant hover:text-navy-blue'" class="px-5 py-3 border-b-2 font-body text-label-lg transition-colors">
            Layanan
          </button>
          <button type="button" role="tab" @click="tab = 'artikel'" :aria-selected="(tab === 'artikel').toString()" :class="tab === 'artikel' ? 'border-navy-blue text-navy-blue' : 'border-transparent text-on-surface-variant hover:text-navy-blue'" class="px-5 py-3 border-b-2 font-body text-label-lg transition-colors">
            Artikel Hukum
          </button>
        </div>

        <!-- Panel Layanan -->
        <div x-show="tab === 'layanan'" role="tabpanel">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @forelse ($featuredLegalServices as $item)
              <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-5 h-full min-w-0">
                <div class="flex flex-col gap-3 min-w-0">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-navy-blue text-on-navy-blue font-body text-label-sm">
                      <span class="material-symbols-outlined text-body-md" aria-hidden="true">gavel</span>
                      Layanan
                    </span>
                    <span class="font-mono text-mono-md text-on-surface-variant">LBH-{{ str_pad((string) $item->id, 2, '0', STR_PAD_LEFT) }}</span>
                  </div>
                  <h3 class="font-headline text-headline-md text-navy-blue">{{ $item->judul }}</h3>
                  <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                  @if ($item->jadwal_kontak)
                    <div class="mt-1 bg-surface-subtle border border-outline-variant border-l-4 border-l-gold-accent rounded-md p-3 flex items-start gap-2 min-w-0">
                      <span class="material-symbols-outlined text-title-md text-gold-text shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                      <span class="font-body text-label-sm text-navy-blue break-words">{{ $item->jadwal_kontak }}</span>
                    </div>
                  @endif
                </div>
                <footer class="pt-4 border-t border-outline-variant flex items-center justify-end">
                  <a href="{{ route('legal-service.show', $item->slug) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-lg hover:bg-navy-hover transition-colors">Lihat Detail</a>
                </footer>
              </article>
            @empty
              <p class="md:col-span-3 text-body-md text-on-surface-variant">Informasi layanan bantuan hukum akan segera tersedia.</p>
            @endforelse
          </div>
        </div>

        <!-- Panel Artikel -->
        <div x-show="tab === 'artikel'" x-cloak role="tabpanel">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @forelse ($featuredLegalArticles as $item)
              <article class="bg-surface-subtle border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 h-full min-w-0">
                <div class="flex flex-col gap-3">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm">
                      <span class="material-symbols-outlined text-body-md" aria-hidden="true">article</span>
                      Artikel
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm">Edukasi Hukum</span>
                  </div>
                  <h3 class="font-headline text-title-lg text-navy-blue">{{ $item->judul }}</h3>
                  <p class="font-body text-body-md text-on-surface-variant">{{ $item->ringkasan }}</p>
                </div>
                <a href="{{ route('legal-service.show', $item->slug) }}" class="font-body text-label-lg text-navy-blue hover:text-gold-text inline-flex items-center gap-1 pt-2">
                  Baca Artikel <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
              </article>
            @empty
              <p class="md:col-span-3 text-body-md text-on-surface-variant">Belum ada artikel hukum yang diterbitkan.</p>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
