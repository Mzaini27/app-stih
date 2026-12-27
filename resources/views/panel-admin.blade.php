@extends('layouts.admin')

@section('title', 'Dashboard — Panel Admin STIH Nusantara')
@section('page_title', 'Dashboard')

@section('content')
  @php
    $isAdmin = auth()->user()?->role === 'admin';
  @endphp

  <!-- Kartu Statistik Ringkas -->
  <section aria-label="Statistik Ringkas" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 items-stretch">
    <a href="{{ route('admin.beritas.index') }}" class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full hover:border-navy-blue transition-colors">
      <div class="flex items-center justify-between gap-2">
        <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Berita &amp; Pengumuman</span>
        <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">newspaper</span>
      </div>
      <div class="font-headline text-headline-lg text-navy-blue tabular-nums">{{ $counts['beritas'] + $counts['pengumumans'] }}</div>
      <span class="font-body text-label-sm text-gold-text">{{ $counts['beritas'] }} berita · {{ $counts['pengumumans'] }} pengumuman</span>
    </a>

    <a href="{{ route('admin.legal-services.index') }}" class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full hover:border-navy-blue transition-colors">
      <div class="flex items-center justify-between gap-2">
        <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Layanan &amp; Artikel Hukum</span>
        <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">gavel</span>
      </div>
      <div class="font-headline text-headline-lg text-navy-blue tabular-nums">{{ $counts['legal_services'] }}</div>
      <span class="font-body text-label-sm text-gold-text">Modul khusus legal_services</span>
    </a>

    <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full">
      <div class="flex items-center justify-between gap-2">
        <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Program Studi</span>
        <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">school</span>
      </div>
      <div class="font-headline text-headline-lg text-navy-blue tabular-nums">{{ $counts['prodis'] }}</div>
      <span class="font-body text-label-sm text-gold-text">{{ $counts['fasilitas'] }} fasilitas kampus</span>
    </div>

    @if ($isAdmin)
      <a href="{{ route('admin.users.index') }}" class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full hover:border-navy-blue transition-colors">
        <div class="flex items-center justify-between gap-2">
          <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Pengguna Portal</span>
          <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">group</span>
        </div>
        <div class="font-headline text-headline-lg text-navy-blue tabular-nums">{{ $counts['users'] }}</div>
        <span class="font-body text-label-sm text-gold-text">Admin &amp; editor aktif</span>
      </a>
    @else
      <div class="bg-surface border border-outline-variant rounded-md p-5 flex flex-col justify-between gap-2 h-full">
        <div class="flex items-center justify-between gap-2">
          <span class="font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Hak Akses Anda</span>
          <span class="material-symbols-outlined text-title-lg text-navy-blue" aria-hidden="true">verified_user</span>
        </div>
        <div class="font-headline text-headline-md text-navy-blue">Editor</div>
        <span class="font-body text-label-sm text-gold-text">Berita, Pengumuman &amp; Bantuan Hukum</span>
      </div>
    @endif
  </section>

  <!-- Pintasan Kelola Modul -->
  <section aria-labelledby="admin-shortcuts-heading" class="flex flex-col gap-3">
    <h2 id="admin-shortcuts-heading" class="font-headline text-title-lg text-navy-blue">Akses Cepat Modul</h2>
    <div class="flex flex-wrap gap-2.5">
      <a href="{{ route('admin.beritas.create') }}" class="inline-flex items-center gap-1.5 rounded bg-navy-blue px-4 py-2 font-body text-label-sm text-on-navy-blue hover:bg-navy-hover transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Berita</span>
      </a>
      <a href="{{ route('admin.pengumumans.create') }}" class="inline-flex items-center gap-1.5 rounded bg-navy-blue px-4 py-2 font-body text-label-sm text-on-navy-blue hover:bg-navy-hover transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Pengumuman</span>
      </a>
      <a href="{{ route('admin.legal-services.create') }}" class="inline-flex items-center gap-1.5 rounded bg-gold-accent px-4 py-2 font-body text-label-sm text-on-gold-accent hover:bg-gold-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
        <span>Tambah Bantuan Hukum / Artikel</span>
      </a>
      @if ($isAdmin)
        <a href="{{ route('admin.prodis.index') }}" class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-4 py-2 font-body text-label-sm text-navy-blue hover:bg-surface-subtle transition-colors">Program Studi</a>
        <a href="{{ route('admin.fasilitas.index') }}" class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-4 py-2 font-body text-label-sm text-navy-blue hover:bg-surface-subtle transition-colors">Fasilitas</a>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 rounded border border-outline-variant bg-surface px-4 py-2 font-body text-label-sm text-navy-blue hover:bg-surface-subtle transition-colors">Manajemen Pengguna</a>
      @endif
    </div>
  </section>

  <!-- Tabel Data Terbaru (Real Database) -->
  <section aria-label="Tabel Manajemen Data Terbaru" class="flex flex-col gap-4">
    <h2 class="font-headline text-headline-md text-navy-blue">Konten Terbaru</h2>

    <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
      <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
        <form method="get" action="{{ route('admin.dashboard') }}" class="flex gap-2 w-full sm:w-96">
          <div class="relative flex-1 min-w-0">
            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul, kode, atau modul..." class="w-full pl-10 pr-3 py-2 rounded border border-outline-variant bg-surface-subtle text-body-md text-on-surface focus:border-navy-blue focus:ring-navy-blue">
          </div>
          <button type="submit" class="px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-sm hover:bg-navy-hover shrink-0">Cari</button>
        </form>
        @if ($search !== '')
          <a href="{{ route('admin.dashboard') }}" class="text-label-sm text-gold-text hover:underline">Reset filter</a>
        @endif
      </div>

      <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-left border-collapse">
          <thead class="bg-surface-subtle border-b border-outline-variant">
            <tr>
              <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Kode</th>
              <th scope="col" class="px-4 py-3 font-body text-label-sm text-navy-blue uppercase tracking-wider">Judul / Nama Entitas</th>
              <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Modul</th>
              <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal</th>
              <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider">Status</th>
              <th scope="col" class="px-4 py-3 font-body text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant">
            @forelse ($recentRecords as $row)
              @php
                $badgeClasses = match ($row['status_tone']) {
                  'success' => 'bg-success-container text-on-success-container',
                  'gold' => 'bg-gold-container text-on-gold-container',
                  'navy' => 'bg-navy-subtle text-on-navy-subtle',
                  default => 'bg-warning-container text-on-warning-container',
                };
              @endphp
              <tr class="hover:bg-surface-subtle transition-colors">
                <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $row['code'] }}</td>
                <td class="px-4 py-3.5 font-body text-body-md font-medium text-navy-blue">
                  <a href="{{ $row['show_url'] }}" class="hover:underline">{{ $row['title'] }}</a>
                </td>
                <td class="px-4 py-3.5 font-body text-body-md text-on-surface-variant">{{ $row['module'] }}</td>
                <td class="px-4 py-3.5 font-mono text-mono-md text-on-surface-variant tabular-nums">{{ optional($row['date'])->format('d/m/Y') ?? '—' }}</td>
                <td class="px-4 py-3.5">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-body text-label-sm {{ $badgeClasses }}">{{ $row['status'] }}</span>
                </td>
                <td class="px-4 py-3.5 text-right">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ $row['edit_url'] }}" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle inline-flex items-center gap-1 font-body text-label-sm">
                      <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </a>
                    <form method="post" action="{{ $row['delete_url'] }}" onsubmit="return confirm('Hapus data ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container inline-flex items-center gap-1 font-body text-label-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        <span>Hapus</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-8 text-center text-body-md text-on-surface-variant">Belum ada data yang sesuai.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
@endsection
