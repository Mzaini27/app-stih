<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $item->judul }} — Portal STIH Nusantara</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
  <header class="bg-slate-900 text-white">
    <div class="mx-auto max-w-4xl px-4 py-5"><a href="{{ route('home') }}" class="font-semibold">Portal STIH Nusantara</a></div>
  </header>
  <main class="mx-auto max-w-4xl px-4 py-10">
    <a href="{{ route($backRoute) }}" class="text-sm text-slate-600 hover:underline">← Kembali ke {{ $type }}</a>
    <article class="mt-5 rounded border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
      <p class="text-sm font-semibold uppercase tracking-wide text-amber-700">{{ $type }}</p>
      <h1 class="mt-2 text-3xl font-bold">{{ $item->judul }}</h1>
      @if ($summary)<p class="mt-4 text-lg text-slate-600">{{ $item->getAttribute($summary) }}</p>@endif
      <p class="mt-3 text-sm text-slate-500">
        @if ($item->published_at ?? false){{ $item->published_at->format('d F Y') }}
        @elseif ($item->tanggal_berlaku ?? false)Berlaku {{ $item->tanggal_berlaku->format('d F Y') }}
        @else {{ $item->created_at->format('d F Y') }} @endif
      </p>
      @if ($item->gambar ?? false)
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}" alt="" class="mt-6 max-h-96 w-full rounded object-cover">
      @endif
      <div class="mt-8 whitespace-pre-line leading-7 text-slate-800">{{ $item->getAttribute($body) }}</div>
      @if ($reference && $item->getAttribute($reference))
        <div class="mt-8 border-t border-slate-200 pt-5">
          <h2 class="font-semibold">Sumber Referensi</h2>
          <p class="mt-2 whitespace-pre-line break-words text-sm text-slate-600">{{ $item->getAttribute($reference) }}</p>
        </div>
      @endif
    </article>
  </main>
</body>
</html>
