<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.tailwind-head')
</head>
<body class="bg-surface-subtle text-on-surface font-body antialiased overflow-x-hidden">
  @php
    $isAdmin = auth()->user()?->role === 'admin';
    $navItems = [
      ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'show' => true],
      ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.beritas.index', 'active' => request()->routeIs('admin.beritas.*'), 'show' => true],
      ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.pengumumans.index', 'active' => request()->routeIs('admin.pengumumans.*'), 'show' => true],
      ['label' => 'Layanan & Artikel Hukum', 'icon' => 'gavel', 'route' => 'admin.legal-services.index', 'active' => request()->routeIs('admin.legal-services.*'), 'show' => true],
      ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.prodis.index', 'active' => request()->routeIs('admin.prodis.*'), 'show' => $isAdmin],
      ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.fasilitas.index', 'active' => request()->routeIs('admin.fasilitas.*'), 'show' => $isAdmin],
      ['label' => 'Manajemen Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'show' => $isAdmin],
    ];
  @endphp

  <div x-data="{ drawerOpen: false }" class="min-h-screen flex flex-col lg:flex-row">

    <!-- Desktop Sidebar -->
    <aside class="hidden lg:flex lg:w-64 lg:shrink-0 bg-navy-blue text-on-navy-blue flex-col justify-between min-h-screen border-r border-navy-hover sticky top-0 h-screen">
      <div class="flex flex-col overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" class="h-20 px-6 flex items-center gap-3 border-b border-navy-hover shrink-0">
          <div class="w-9 h-9 rounded bg-gold-accent text-on-gold-accent flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">balance</span>
          </div>
          <div class="flex flex-col min-w-0">
            <span class="font-headline text-title-md text-on-navy-blue leading-none">STIH Admin</span>
            <span class="font-body text-label-sm text-gold-container">Panel Manajemen</span>
          </div>
        </a>

        <nav aria-label="Menu Admin" class="p-4 flex flex-col gap-1">
          @foreach ($navItems as $item)
            @continue(!$item['show'])
            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 px-3 py-2.5 rounded font-body text-label-lg transition-colors {{ $item['active'] ? 'bg-navy-hover text-gold-container border-l-2 border-gold-accent' : 'text-on-navy-blue hover:bg-navy-hover' }}">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
              <span class="truncate">{{ $item['label'] }}</span>
            </a>
          @endforeach
        </nav>
      </div>

      <div class="p-4 border-t border-navy-hover shrink-0">
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded text-navy-subtle hover:bg-navy-hover hover:text-gold-container font-body text-label-lg transition-colors">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
          <span>Lihat Portal Publik</span>
        </a>
      </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Bar -->
      <header class="h-20 bg-surface border-b border-outline-variant px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3 sticky top-0 z-30">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" @click="drawerOpen = !drawerOpen" :aria-expanded="drawerOpen.toString()" aria-label="Buka menu sidebar admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant text-navy-blue hover:bg-surface-subtle shrink-0">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="drawerOpen ? 'close' : 'menu'">menu</span>
          </button>
          <h1 class="font-headline text-title-lg sm:text-headline-md text-navy-blue truncate">@yield('page_title', 'Dashboard')</h1>
        </div>

        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
          <div class="text-right hidden sm:block">
            <div class="font-body text-label-lg text-navy-blue leading-tight">{{ auth()->user()->name }}</div>
            <div class="font-body text-label-sm text-on-surface-variant">{{ ucfirst(auth()->user()->role) }} Portal</div>
          </div>
          <div class="hidden sm:flex w-10 h-10 rounded-full bg-navy-blue text-on-navy-blue items-center justify-center font-headline text-title-md shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 rounded border border-outline-variant px-3 py-2 font-body text-label-sm text-navy-blue hover:bg-surface-subtle transition-colors">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </header>

      <!-- Mobile Drawer -->
      <div x-show="drawerOpen" x-cloak x-transition class="lg:hidden bg-navy-blue text-on-navy-blue p-4 border-b border-navy-hover">
        <nav class="grid grid-cols-1 sm:grid-cols-2 gap-1.5" aria-label="Menu Admin Mobile">
          @foreach ($navItems as $item)
            @continue(!$item['show'])
            <a href="{{ route($item['route']) }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded font-body text-label-sm {{ $item['active'] ? 'bg-navy-hover text-gold-container border-l-2 border-gold-accent' : 'text-on-navy-blue hover:bg-navy-hover' }}">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
              <span>{{ $item['label'] }}</span>
            </a>
          @endforeach
          <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded text-gold-container hover:bg-navy-hover font-body text-label-sm">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">public</span>
            <span>Ke Portal Publik</span>
          </a>
        </nav>
      </div>

      <!-- Content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-6 min-w-0">
        @if (session('status'))
          <div role="status" class="rounded-md border border-success/30 bg-success-container px-4 py-3 text-body-md font-medium text-on-success-container flex items-center gap-2">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
            <span>{{ session('status') }}</span>
          </div>
        @endif
        @if ($errors->has('delete'))
          <div role="alert" class="rounded-md border border-error/30 bg-error-container px-4 py-3 text-body-md font-medium text-on-error-container flex items-center gap-2">
            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
            <span>{{ $errors->first('delete') }}</span>
          </div>
        @endif

        @yield('content')
      </main>
    </div>

  </div>
</body>
</html>
