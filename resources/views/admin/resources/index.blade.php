<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $config['title'] }} — Panel Admin STIH</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
  <header class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4">
      <a href="{{ route('admin.dashboard') }}" class="font-semibold">Portal STIH · Panel Admin</a>
      <div class="flex items-center gap-4 text-sm">
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="underline">Keluar</button></form>
      </div>
    </div>
  </header>
  <main class="mx-auto max-w-7xl space-y-6 px-4 py-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-600 hover:underline">Dashboard</a>
        <h1 class="mt-2 text-2xl font-bold">{{ $config['title'] }}</h1>
      </div>
      <a href="{{ route("admin.{$resourceKey}.create") }}" class="rounded bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Tambah Data</a>
    </div>
    @if (session('status'))
      <p role="status" class="rounded border border-green-300 bg-green-50 p-3 text-green-800">{{ session('status') }}</p>
    @endif
    @if ($errors->has('delete'))
      <p role="alert" class="rounded border border-red-300 bg-red-50 p-3 text-red-800">{{ $errors->first('delete') }}</p>
    @endif
    <div class="overflow-x-auto rounded border border-slate-200 bg-white shadow-sm">
      <table class="w-full min-w-[640px] divide-y divide-slate-200 text-left text-sm">
        <thead class="bg-slate-100 text-slate-700">
          <tr>
            <th class="px-4 py-3">ID</th>
            <th class="px-4 py-3">{{ $config['fields'][0]['label'] }}</th>
            @if (isset($config['slug_source']))<th class="px-4 py-3">Slug</th>@endif
            <th class="px-4 py-3">Diperbarui</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse ($records as $record)
            <tr>
              <td class="px-4 py-3">{{ $record->getKey() }}</td>
              <td class="px-4 py-3 font-medium">{{ $record->getAttribute($config['fields'][0]['name']) }}</td>
              @if (isset($config['slug_source']))<td class="px-4 py-3 text-slate-600">{{ $record->slug }}</td>@endif
              <td class="px-4 py-3">{{ $record->updated_at?->format('d/m/Y H:i') }}</td>
              <td class="px-4 py-3">
                <div class="flex justify-end gap-3">
                  <a class="text-blue-700 hover:underline" href="{{ route("admin.{$resourceKey}.show", $record->getKey()) }}">Lihat</a>
                  <a class="text-blue-700 hover:underline" href="{{ route("admin.{$resourceKey}.edit", $record->getKey()) }}">Edit</a>
                  <form method="post" action="{{ route("admin.{$resourceKey}.destroy", $record->getKey()) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="text-red-700 hover:underline">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="{{ isset($config['slug_source']) ? 5 : 4 }}" class="px-4 py-8 text-center text-slate-500">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $records->links() }}
  </main>
</body>
</html>
