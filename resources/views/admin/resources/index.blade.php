@extends('layouts.admin')

@section('title', $config['title'] . ' — Panel Admin STIH Nusantara')
@section('page_title', $config['title'])

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div class="min-w-0">
      <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 text-label-sm text-on-surface-variant hover:text-navy-blue">
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke Dashboard</span>
      </a>
      <p class="mt-1 font-body text-body-md text-on-surface-variant">Kelola data {{ strtolower($config['title']) }} pada Portal STIH Nusantara.</p>
    </div>
    <a href="{{ route("admin.{$resourceKey}.create") }}" class="inline-flex items-center gap-1.5 rounded bg-navy-blue px-4 py-2.5 font-body text-label-lg text-on-navy-blue hover:bg-navy-hover transition-colors">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span>Tambah Data</span>
    </a>
  </div>

  <div class="bg-surface border border-outline-variant rounded-md overflow-hidden">
    <div class="p-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
      <form method="get" action="{{ route("admin.{$resourceKey}.index") }}" class="flex gap-2 w-full sm:w-96">
        <div class="relative flex-1 min-w-0">
          <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true">search</span>
          <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Cari {{ strtolower($config['fields'][0]['label']) }}..." class="w-full pl-10 pr-3 py-2 rounded border border-outline-variant bg-surface-subtle text-body-md text-on-surface focus:border-navy-blue focus:ring-navy-blue">
        </div>
        <button type="submit" class="px-4 py-2 rounded bg-navy-blue text-on-navy-blue font-body text-label-sm hover:bg-navy-hover shrink-0">Cari</button>
      </form>
      @if (($search ?? '') !== '')
        <a href="{{ route("admin.{$resourceKey}.index") }}" class="text-label-sm text-gold-text hover:underline">Reset</a>
      @endif
    </div>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[680px] divide-y divide-outline-variant text-left text-body-md">
        <thead class="bg-surface-subtle text-on-surface-variant">
          <tr>
            <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">ID</th>
            <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider text-navy-blue">{{ $config['fields'][0]['label'] }}</th>
            @if (isset($config['slug_source']))
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Slug</th>
            @endif
            @if ($resourceKey === 'legal-services')
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Kategori</th>
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Status</th>
            @elseif ($resourceKey === 'users')
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Email</th>
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Role</th>
            @elseif ($resourceKey === 'prodis')
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Jenjang</th>
              <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Akreditasi</th>
            @endif
            <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider">Diperbarui</th>
            <th class="px-4 py-3 font-body text-label-sm uppercase tracking-wider text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant">
          @forelse ($records as $record)
            <tr class="hover:bg-surface-subtle transition-colors">
              <td class="px-4 py-3 font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $record->getKey() }}</td>
              <td class="px-4 py-3 font-medium text-navy-blue">
                <div class="flex items-center gap-3">
                  @if ($record->getAttribute('gambar'))
                    <img src="{{ \App\Support\Media::url($record->getAttribute('gambar')) }}" alt="" class="w-10 h-10 rounded object-cover border border-outline-variant shrink-0">
                  @endif
                  <span>{{ $record->getAttribute($config['fields'][0]['name']) }}</span>
                </div>
              </td>
              @if (isset($config['slug_source']))
                <td class="px-4 py-3 font-mono text-mono-md text-on-surface-variant">{{ $record->slug }}</td>
              @endif
              @if ($resourceKey === 'legal-services')
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm {{ $record->tipe === 'bantuan_hukum' ? 'bg-navy-subtle text-on-navy-subtle' : 'bg-gold-container text-on-gold-container' }}">
                    {{ $record->tipe === 'bantuan_hukum' ? 'Layanan' : 'Artikel' }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm {{ $record->status === 'published' ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                    {{ $record->status === 'published' ? 'Published' : 'Draft' }}
                  </span>
                </td>
              @elseif ($resourceKey === 'users')
                <td class="px-4 py-3 text-on-surface-variant">{{ $record->email }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm {{ $record->role === 'admin' ? 'bg-gold-container text-on-gold-container' : 'bg-navy-subtle text-on-navy-subtle' }}">
                    {{ ucfirst($record->role) }}
                  </span>
                </td>
              @elseif ($resourceKey === 'prodis')
                <td class="px-4 py-3 text-on-surface-variant">{{ $record->jenjang }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gold-container text-on-gold-container text-label-sm">{{ $record->akreditasi }}</span>
                </td>
              @endif
              <td class="px-4 py-3 font-mono text-mono-md text-on-surface-variant tabular-nums">{{ $record->updated_at?->format('d/m/Y H:i') }}</td>
              <td class="px-4 py-3">
                <div class="flex justify-end gap-2">
                  <a href="{{ route("admin.{$resourceKey}.show", $record->getKey()) }}" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-surface-container font-body text-label-sm">Lihat</a>
                  <a href="{{ route("admin.{$resourceKey}.edit", $record->getKey()) }}" class="px-2.5 py-1.5 rounded border border-outline-variant text-navy-blue hover:bg-navy-subtle font-body text-label-sm">Edit</a>
                  <form method="post" action="{{ route("admin.{$resourceKey}.destroy", $record->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-2.5 py-1.5 rounded border border-outline-variant text-error hover:bg-error-container font-body text-label-sm">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-4 py-10 text-center text-on-surface-variant">Belum ada data.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if ($records->hasPages())
    <div>{{ $records->links() }}</div>
  @endif
@endsection
