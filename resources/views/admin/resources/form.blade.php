@extends('layouts.admin')

@section('title', ($record ? 'Edit ' : 'Tambah ') . $config['title'] . ' — Panel Admin STIH Nusantara')
@section('page_title', ($record ? 'Edit ' : 'Tambah ') . $config['title'])

@section('content')
  <div class="max-w-3xl flex flex-col gap-4">
    <a href="{{ route("admin.{$resourceKey}.index") }}" class="inline-flex items-center gap-1 text-label-sm text-on-surface-variant hover:text-navy-blue w-fit">
      <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
      <span>Kembali ke {{ $config['title'] }}</span>
    </a>

    <form method="post" action="{{ $record ? route("admin.{$resourceKey}.update", $record->getKey()) : route("admin.{$resourceKey}.store") }}" enctype="multipart/form-data" class="space-y-5 rounded-md border border-outline-variant bg-surface p-5 sm:p-6 shadow-sm">
      @csrf
      @if ($record) @method('PUT') @endif

      @if ($errors->any())
        <div role="alert" class="rounded border border-error/30 bg-error-container p-3.5 text-body-md text-on-error-container">
          Periksa kembali isian formulir yang ditandai merah.
        </div>
      @endif

      @foreach ($config['fields'] as $field)
        @php
          $value = $field['name'] === 'password' ? old('password') : old($field['name'], $record?->getAttribute($field['name']));
          if ($value instanceof \Carbon\CarbonInterface) {
            $value = $value->format($field['type'] === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d');
          }
          $required = str_contains($field['rules'], 'required');
          if ($field['name'] === 'password' && $record) {
            $required = false;
          }
        @endphp

        @if ($field['type'] === 'checkbox')
          <label class="flex items-center gap-3 cursor-pointer pt-1">
            <input type="checkbox" name="{{ $field['name'] }}" value="1" @checked((bool) $value) class="rounded border-outline-variant text-navy-blue focus:ring-navy-blue">
            <span class="font-body text-label-lg text-navy-blue">{{ $field['label'] }}</span>
          </label>
        @else
          <div class="flex flex-col gap-1.5">
            <label for="{{ $field['name'] }}" class="font-body text-label-sm text-navy-blue">
              {{ $field['label'] }}
              @if ($required)<span class="text-error">*</span>@endif
            </label>

            @if ($field['type'] === 'textarea')
              <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="5" @required($required) class="w-full rounded border-outline-variant bg-surface-subtle text-body-md focus:border-navy-blue focus:ring-navy-blue">{{ $value }}</textarea>
            @elseif ($field['type'] === 'select')
              <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" @required($required) class="w-full rounded border-outline-variant bg-surface-subtle text-body-md focus:border-navy-blue focus:ring-navy-blue">
                @foreach ($field['options'] as $option => $label)
                  <option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $label }}</option>
                @endforeach
              </select>
            @elseif ($field['type'] === 'file')
              <div x-data="{ preview: '{{ $record?->getAttribute($field['name']) ? \App\Support\Media::url($record->getAttribute($field['name'])) : '' }}' }" class="flex flex-col gap-2">
                <input id="{{ $field['name'] }}" type="file" name="{{ $field['name'] }}" accept="image/*" @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = e => preview = e.target.result; r.readAsDataURL(f); }" class="w-full rounded border border-outline-variant bg-surface-subtle p-2 text-body-md">
                <template x-if="preview">
                  <img :src="preview" alt="Pratinjau gambar" class="w-full max-w-xs h-40 object-cover rounded border border-outline-variant">
                </template>
              </div>
            @else
              <input id="{{ $field['name'] }}" type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $value }}" @required($required) @if($field['type'] === 'password') autocomplete="new-password" placeholder="{{ $record ? 'Kosongkan jika tidak ingin mengubah kata sandi' : 'Minimal 8 karakter' }}" @endif class="w-full rounded border-outline-variant bg-surface-subtle text-body-md focus:border-navy-blue focus:ring-navy-blue">
            @endif
          </div>
        @endif

        @error($field['name'])
          <p role="alert" class="font-body text-label-sm text-error">{{ $message }}</p>
        @enderror
      @endforeach

      <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
        <p class="font-body text-label-sm text-on-surface-variant">Kolom bertanda * wajib diisi. Slug dibuat otomatis &amp; unik.</p>
        <div class="flex items-center gap-2">
          <a href="{{ route("admin.{$resourceKey}.index") }}" class="rounded border border-outline-variant px-4 py-2.5 font-body text-label-lg text-on-surface-variant hover:bg-surface-subtle">Batal</a>
          <button type="submit" class="rounded bg-navy-blue px-6 py-2.5 font-body text-label-lg text-on-navy-blue hover:bg-navy-hover transition-colors">Simpan</button>
        </div>
      </div>
    </form>
  </div>
@endsection
