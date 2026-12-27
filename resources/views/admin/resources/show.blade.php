@extends('layouts.admin')

@section('title', 'Detail ' . $config['title'] . ' — Panel Admin STIH Nusantara')
@section('page_title', $config['title'] . ' #' . $record->getKey())

@section('content')
  <div class="max-w-4xl flex flex-col gap-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <a href="{{ route("admin.{$resourceKey}.index") }}" class="inline-flex items-center gap-1 text-label-sm text-on-surface-variant hover:text-navy-blue">
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
        <span>Kembali ke {{ $config['title'] }}</span>
      </a>
      <div class="flex items-center gap-2">
        <a href="{{ route("admin.{$resourceKey}.edit", $record->getKey()) }}" class="inline-flex items-center gap-1.5 rounded bg-navy-blue px-4 py-2 font-body text-label-sm text-on-navy-blue hover:bg-navy-hover">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
          <span>Edit</span>
        </a>
        <form method="post" action="{{ route("admin.{$resourceKey}.destroy", $record->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">
          @csrf @method('DELETE')
          <button type="submit" class="inline-flex items-center gap-1.5 rounded border border-error/40 px-4 py-2 font-body text-label-sm text-error hover:bg-error-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
            <span>Hapus</span>
          </button>
        </form>
      </div>
    </div>

    <dl class="divide-y divide-outline-variant rounded-md border border-outline-variant bg-surface px-5 sm:px-6 shadow-sm">
      @foreach ($config['fields'] as $field)
        @continue($field['name'] === 'password')
        <div class="grid gap-2 py-4 sm:grid-cols-3">
          <dt class="font-body text-label-sm text-navy-blue uppercase tracking-wider">{{ $field['label'] }}</dt>
          <dd class="whitespace-pre-line break-words font-body text-body-md text-on-surface sm:col-span-2">
            @if ($field['type'] === 'file' && $record->getAttribute($field['name']))
              <img src="{{ \App\Support\Media::url($record->getAttribute($field['name'])) }}" alt="" class="w-full max-w-md rounded border border-outline-variant object-cover">
            @elseif ($field['type'] === 'checkbox')
              {{ $record->getAttribute($field['name']) ? 'Ya' : 'Tidak' }}
            @elseif ($record->getAttribute($field['name']) instanceof \Carbon\CarbonInterface)
              {{ $record->getAttribute($field['name'])->format('d F Y H:i') }}
            @else
              {{ $record->getAttribute($field['name']) ?? '—' }}
            @endif
          </dd>
        </div>
      @endforeach
      @if (isset($record->slug))
        <div class="grid gap-2 py-4 sm:grid-cols-3">
          <dt class="font-body text-label-sm text-navy-blue uppercase tracking-wider">Slug</dt>
          <dd class="font-mono text-mono-md break-words text-on-surface-variant sm:col-span-2">{{ $record->slug }}</dd>
        </div>
      @endif
    </dl>
  </div>
@endsection
