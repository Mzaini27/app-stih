@extends('layouts.public')

@section('title', 'Profil & Akademik — Portal STIH Nusantara')

@section('content')
  <!-- Page Header -->
  <section class="bg-navy-blue text-on-navy-blue py-12 border-b-4 border-gold-accent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
      <span class="font-body text-label-sm text-gold-container uppercase tracking-wider">Identitas Institusi &amp; Pendidikan</span>
      <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-navy-blue">Profil &amp; Akademik STIH</h1>
      <p class="font-body text-body-lg text-navy-subtle max-w-prose">
        Landasan visi keilmuan, daftar program studi terakreditasi, serta sarana penunjang praktik peradilan mahasiswa.
      </p>
    </div>
  </section>

  <!-- Visi & Misi -->
  <section class="py-12 md:py-16 bg-surface border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5 bg-navy-blue text-on-navy-blue rounded-md p-6 sm:p-8 flex flex-col gap-4">
          <span class="inline-flex items-center self-start px-3 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm uppercase tracking-wider">Visi Institusi</span>
          <h2 class="font-headline text-headline-md text-on-navy-blue text-balance">
            Menjadi pusat pendidikan tinggi ilmu hukum yang unggul, berintegritas moral, dan responsif terhadap dinamika keadilan nasional pada tahun 2035.
          </h2>
          <p class="font-body text-body-md text-navy-subtle">
            Berlandaskan nilai keadilan substantif, kemandirian akademik, dan pengabdian hukum bagi masyarakat luas.
          </p>
        </div>

        <div class="lg:col-span-7 flex flex-col gap-5">
          <div>
            <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Misi Strategis</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Empat Pilar Pengabdian Hukum</h2>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-stretch">
            <div class="bg-surface-subtle border border-outline-variant rounded-md p-5 flex flex-col gap-2 h-full">
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">school</span>
              <h3 class="font-headline text-title-md text-navy-blue">Pendidikan Hukum Berbasis Praktik</h3>
              <p class="font-body text-body-md text-on-surface-variant">Memadukan penguasaan doktrin hukum dengan simulasi litigasi dan praktik peradilan semu.</p>
            </div>
            <div class="bg-surface-subtle border border-outline-variant rounded-md p-5 flex flex-col gap-2 h-full">
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">menu_book</span>
              <h3 class="font-headline text-title-md text-navy-blue">Riset &amp; Publikasi Ilmiah</h3>
              <p class="font-body text-body-md text-on-surface-variant">Mengembangkan kajian hukum konstitusi, bisnis digital, dan pembaruan peradilan nasional.</p>
            </div>
            <div class="bg-surface-subtle border border-outline-variant rounded-md p-5 flex flex-col gap-2 h-full">
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">gavel</span>
              <h3 class="font-headline text-title-md text-navy-blue">Bantuan Hukum Masyarakat</h3>
              <p class="font-body text-body-md text-on-surface-variant">Memperluas akses keadilan melalui klinik hukum dan pendampingan pro bono bagi warga kurang mampu.</p>
            </div>
            <div class="bg-surface-subtle border border-outline-variant rounded-md p-5 flex flex-col gap-2 h-full">
              <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">handshake</span>
              <h3 class="font-headline text-title-md text-navy-blue">Jejaring Lembaga Peradilan</h3>
              <p class="font-body text-body-md text-on-surface-variant">Menjalin kemitraan aktif dengan lembaga peradilan, kejaksaan, dan organisasi advokat nasional.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Program Studi -->
  <section id="program-studi" class="py-12 md:py-16 bg-surface-subtle border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
      <div class="flex flex-col gap-2">
        <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Akademik</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Program Studi &amp; Akreditasi</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
        @forelse ($prodis as $prodi)
          <article class="bg-surface border border-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 h-full min-w-0">
            <div class="flex flex-col gap-3">
              <header class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex flex-col gap-1 min-w-0">
                  <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Jenjang {{ $prodi->jenjang }}</span>
                  <h3 class="font-headline text-headline-md text-navy-blue">{{ $prodi->nama }}</h3>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-container text-on-gold-container font-body text-label-sm shrink-0">
                  Akreditasi {{ $prodi->akreditasi }}
                </span>
              </header>
              <p class="font-body text-body-md text-on-surface-variant">{{ $prodi->deskripsi }}</p>
              <div class="pt-3 border-t border-outline-variant space-y-2 text-body-md text-on-surface">
                <p><strong class="text-navy-blue">Visi:</strong> {{ $prodi->visi }}</p>
                <p class="whitespace-pre-line"><strong class="text-navy-blue">Misi:</strong> {{ $prodi->misi }}</p>
              </div>
            </div>
          </article>
        @empty
          <div class="md:col-span-2 rounded-md border border-outline-variant bg-surface p-8 text-center text-on-surface-variant">
            Informasi program studi belum tersedia.
          </div>
        @endforelse
      </div>

      @if ($prodis->hasPages())
        <div class="pt-2">{{ $prodis->links() }}</div>
      @endif
    </div>
  </section>

  <!-- Fasilitas Kampus -->
  <section id="fasilitas" class="py-12 md:py-16 bg-surface">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
      <div class="flex flex-col gap-2">
        <span class="font-body text-label-sm text-gold-text uppercase tracking-wider">Sarana &amp; Prasarana</span>
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-navy-blue">Fasilitas Kampus</h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @forelse ($fasilitas as $item)
          @php
            $facilityImage = \App\Support\Media::url($item->gambar) ?? asset('images/hero_kampus_stih.jpg');
          @endphp
          <article class="bg-surface-subtle border border-outline-variant rounded-md overflow-hidden flex flex-col h-full min-w-0">
            <img src="{{ $facilityImage }}" alt="{{ $item->nama }}" class="w-full h-52 object-cover">
            <div class="p-5 flex flex-col justify-between gap-3 flex-1">
              <div class="flex flex-col gap-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-navy-subtle text-on-navy-subtle font-body text-label-sm">{{ $item->kategori }}</span>
                  @if ($item->kapasitas)
                    <span class="font-mono text-mono-md text-on-surface-variant tabular-nums">Kapasitas {{ $item->kapasitas }}</span>
                  @endif
                </div>
                <h3 class="font-headline text-title-lg text-navy-blue">{{ $item->nama }}</h3>
                <p class="font-body text-body-md text-on-surface-variant">{{ $item->deskripsi }}</p>
              </div>
            </div>
          </article>
        @empty
          <div class="sm:col-span-2 lg:col-span-3 rounded-md border border-outline-variant bg-surface-subtle p-8 text-center text-on-surface-variant">
            Informasi fasilitas kampus belum tersedia.
          </div>
        @endforelse
      </div>

      @if ($fasilitas->hasPages())
        <div class="pt-2">{{ $fasilitas->links() }}</div>
      @endif
    </div>
  </section>
@endsection
