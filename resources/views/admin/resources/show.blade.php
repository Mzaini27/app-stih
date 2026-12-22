<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $config['title'] }} — Panel Admin STIH</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
  <main class="mx-auto max-w-4xl space-y-5 px-4 py-8">
    <a href="{{ route("admin.{$resourceKey}.index") }}" class="text-sm text-slate-600 hover:underline">← Kembali ke {{ $config['title'] }}</a>
    <h1 class="text-2xl font-bold">{{ $config['title'] }} #{{ $record->getKey() }}</h1>
    <dl class="divide-y divide-slate-200 rounded border border-slate-200 bg-white px-5">
      @foreach ($config['fields'] as $field)
        @continue($field['name'] === 'password')
        <div class="grid gap-1 py-4 sm:grid-cols-3">
          <dt class="font-medium">{{ $field['label'] }}</dt>
          <dd class="whitespace-pre-line break-words text-slate-700 sm:col-span-2">
            @if ($field['type'] === 'file' && $record->getAttribute($field['name']))
              <a class="text-blue-700 underline" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($record->getAttribute($field['name'])) }}">Lihat berkas</a>
            @elseif ($field['type'] === 'checkbox')
              {{ $record->getAttribute($field['name']) ? 'Ya' : 'Tidak' }}
            @else
              {{ $record->getAttribute($field['name']) ?? '—' }}
            @endif
          </dd>
        </div>
      @endforeach
      @if (isset($record->slug))
        <div class="grid gap-1 py-4 sm:grid-cols-3"><dt class="font-medium">Slug</dt><dd class="break-words text-slate-700 sm:col-span-2">{{ $record->slug }}</dd></div>
      @endif
    </dl>
    <a href="{{ route("admin.{$resourceKey}.edit", $record->getKey()) }}" class="inline-block rounded bg-slate-900 px-4 py-2 text-white">Edit</a>
  </main>
</body>
</html>
