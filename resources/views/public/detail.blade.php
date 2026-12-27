@extends('layouts.public')

@section('title', $item->judul . ' — Portal STIH Nusantara')

@section('content')
  <section class="bg-navy-blue text-on-navy-blue py-8 border-b-4 border-gold-accent">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
      <a href="{{ route($backRoute) }}" class="inline-flex items-center gap-1.5 font-body text-label-sm text-gold-container hover:underline w-fit">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke {{ $backLabel ?? $type }}</span>
      </a>
      <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-gold-accent text-on-gold-accent font-body text-label-sm uppercase tracking-wider">{{ $type }}</span>
      <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-on-navy-blue text-balance">{{ $item->judul }}</h1>
      <div class="flex flex-wrap items-center gap-3 font-mono text-mono-md text-navy-subtle">
        @if ($item->kategori ?? false)
          <span class="font-body text-label-sm text-gold-container">{{ $item->kategori }}</span>
          <span>•</span>
        @endif
        <time>
          @if ($item->published_at ?? false)
            {{ $item->published_at->format('d F Y') }}
          @elseif ($item->tanggal_berlaku ?? false)
            Berlaku {{ $item->tanggal_berlaku->format('d F Y') }}
          @else
            {{ $item->created_at->format('d F Y') }}
          @endif
        </time>
      </div>
    </div>
  </section>

  <section class="py-10 md:py-14 bg-surface-subtle">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <article class="bg-surface border border-outline-variant rounded-md overflow-hidden shadow-sm">
        @php
          $coverUrl = \App\Support\Media::url($item->gambar ?? null);
        @endphp
        @if ($coverUrl)
          <img src="{{ $coverUrl }}" alt="{{ $item->judul }}" class="w-full max-h-[420px] object-cover border-b border-outline-variant">
        @endif

        <div class="p-6 sm:p-8 flex flex-col gap-6">
          @if ($summary && $item->getAttribute($summary))
            <p class="font-body text-body-lg text-on-surface-variant font-medium border-l-4 border-gold-accent pl-4">
              {{ $item->getAttribute($summary) }}
            </p>
          @endif

          @if ($item->jadwal_kontak ?? false)
            <div class="bg-surface-subtle border border-outline-variant border-l-4 border-l-navy-blue rounded-md p-4 flex items-start gap-3">
              <span class="material-symbols-outlined text-title-lg text-navy-blue shrink-0 mt-0.5" aria-hidden="true">calendar_today</span>
              <div class="min-w-0">
                <div class="font-body text-label-sm text-navy-blue uppercase tracking-wider">Jadwal &amp; Kontak Layanan</div>
                <p class="font-body text-body-lg text-on-surface mt-0.5 break-words">{{ $item->jadwal_kontak }}</p>
              </div>
            </div>
          @endif

          <div class="whitespace-pre-line font-body text-body-lg leading-8 text-on-surface">
            {{ $item->getAttribute($body) }}
          </div>

          @if ($reference && $item->getAttribute($reference))
            <div class="border-t border-outline-variant pt-5">
              <h2 class="font-headline text-title-md text-navy-blue mb-2">Sumber Referensi</h2>
              <p class="whitespace-pre-line break-words font-body text-body-md text-on-surface-variant">{{ $item->getAttribute($reference) }}</p>
            </div>
          @endif
        </div>
      </article>
    </div>
  </section>
@endsection
