<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $record ? 'Edit' : 'Tambah' }} {{ $config['title'] }} — Panel Admin STIH</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
  <header class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
      <a href="{{ route('admin.dashboard') }}" class="font-semibold">Portal STIH · Panel Admin</a>
      <span class="text-sm">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
    </div>
  </header>
  <main class="mx-auto max-w-4xl px-4 py-8">
    <a href="{{ route("admin.{$resourceKey}.index") }}" class="text-sm text-slate-600 hover:underline">← Kembali ke {{ $config['title'] }}</a>
    <h1 class="my-4 text-2xl font-bold">{{ $record ? 'Edit' : 'Tambah' }} {{ $config['title'] }}</h1>
    <form method="post" action="{{ $record ? route("admin.{$resourceKey}.update", $record->getKey()) : route("admin.{$resourceKey}.store") }}" enctype="multipart/form-data" class="space-y-5 rounded border border-slate-200 bg-white p-5 shadow-sm">
      @csrf
      @if ($record) @method('PUT') @endif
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
          <label class="flex items-center gap-3">
            <input type="checkbox" name="{{ $field['name'] }}" value="1" @checked((bool) $value) class="rounded border-slate-300">
            <span class="text-sm font-medium">{{ $field['label'] }}</span>
          </label>
        @else
          <div>
            <label for="{{ $field['name'] }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }} @if($required)<span class="text-red-600">*</span>@endif</label>
            @if ($field['type'] === 'textarea')
              <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="5" @required($required) class="w-full rounded border-slate-300">{{ $value }}</textarea>
            @elseif ($field['type'] === 'select')
              <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" @required($required) class="w-full rounded border-slate-300">
                @foreach ($field['options'] as $option => $label)
                  <option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $label }}</option>
                @endforeach
              </select>
            @elseif ($field['type'] === 'file')
              <input id="{{ $field['name'] }}" type="file" name="{{ $field['name'] }}" accept="image/*" class="w-full rounded border border-slate-300 p-2">
              @if ($record?->getAttribute($field['name']))
                <p class="mt-1 text-xs text-slate-500">Gambar saat ini: {{ $record->getAttribute($field['name']) }}</p>
              @endif
            @else
              <input id="{{ $field['name'] }}" type="{{ $field['type'] }}" name="{{ $field['name'] }}" value="{{ $value }}" @required($required) @if($field['type'] === 'password') autocomplete="new-password" @endif class="w-full rounded border-slate-300">
            @endif
          </div>
        @endif
        @error($field['name'])<p role="alert" class="text-sm text-red-700">{{ $message }}</p>@enderror
      @endforeach
      <p class="text-xs text-slate-500">Kolom bertanda * wajib diisi. Slug dibuat otomatis dari judul/nama.</p>
      <button class="rounded bg-slate-900 px-5 py-2.5 font-medium text-white hover:bg-slate-700">Simpan</button>
    </form>
  </main>
</body>
</html>
