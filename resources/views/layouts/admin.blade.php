<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <title>@yield('title', 'Admin') · WA-KA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @stack('head')
  <style>
    html, body { font-family: 'Poppins', sans-serif; }
    .hover-lift { transition: transform .15s ease, box-shadow .15s ease; }
    .hover-lift:hover { transform: translateY(-1px); }
  </style>
</head>
<body class="bg-slate-50 text-slate-900">

@php
  $navActive = fn($ok=false) => $ok
      ? 'bg-white/10 text-white font-semibold ring-1 ring-white/5 shadow-sm'
      : 'text-emerald-50/90 hover:bg-white/5';
@endphp

<div class="min-h-screen flex">
  {{-- ================= SIDEBAR (DESKTOP) ================= --}}
  <aside class="w-56 border-r border-black/5 shadow-sm
                bg-gradient-to-b from-emerald-800 via-teal-800 to-emerald-900 text-white"
         aria-label="Sidebar Admin">

    <div class="h-16 px-3 flex items-center">
      <div class="flex items-center gap-2">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/5">
          <i class="fa-solid fa-screwdriver-wrench"></i>
        </span>
        <div class="leading-tight">
          <div class="font-extrabold tracking-wide text-sm">Admin Panel</div>
          <div class="text-[11px] text-emerald-50/70">WA-KA</div>
        </div>
      </div>
    </div>

    <nav class="p-2 space-y-1 text-[13px]">
      <div class="px-3 mt-1 text-[10px] uppercase tracking-wider text-emerald-50/60">Menu Utama</div>

      <a href="#" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive(true) }}">
        <i class="fa-solid fa-house w-4 inline-block text-center"></i><span class="ml-2">Dashboard</span>
      </a>
      <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-bowl-food w-4 inline-block text-center"></i><span class="ml-2">Produk</span>
      </a>
      <a href="{{ route('admin.promos.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-tags w-4 inline-block text-center"></i><span class="ml-2">Promo</span>
      </a>
      <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-boxes-stacked w-4 inline-block text-center"></i><span class="ml-2">Pesanan</span>
      </a>
      <a href="{{ route('admin.shipping.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-motorcycle w-4 inline-block text-center"></i><span class="ml-2">Pengiriman</span>
      </a>
      <a href="{{ route('admin.reviews.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-star w-4 inline-block text-center"></i><span class="ml-2">Ulasan</span>
      </a>

      <div class="px-3 pt-2 text-[10px] uppercase tracking-wider text-emerald-50/60">Laporan</div>
      <a href="{{ route('admin.laporan.promo.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-tags w-4 inline-block text-center"></i><span class="ml-2">Laporan Promo</span>
      </a>
      <a href="{{ route('admin.laporan.pesanan.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-file-invoice w-4 inline-block text-center"></i><span class="ml-2">Laporan Pesanan</span>
      </a>
      <a href="{{ route('admin.laporan.supplier_produk.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-store w-4 inline-block text-center"></i><span class="ml-2">Laporan Produk Supplier</span>
      </a>
      <a href="{{ route('admin.laporan.ulasan.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-star w-4 inline-block text-center"></i><span class="ml-2">Laporan Ulasan</span>
      </a>
      <a href="{{ route('admin.laporan.laba_rugi.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-scale-balanced w-4 inline-block text-center"></i><span class="ml-2">Laba / Rugi</span>
      </a>
      <a href="{{ route('admin.laporan.pengiriman.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-truck-fast w-4 inline-block text-center"></i><span class="ml-2">Laporan Pengiriman</span>
      </a>
      <a href="{{ route('admin.laporan.menu_terlaris.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-fire w-4 inline-block text-center"></i><span class="ml-2">Laporan Terlaris</span>
      </a>
      <a href="{{ route('admin.laporan.produk_terjual.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-chart-line w-4 inline-block text-center"></i><span class="ml-2">Laporan Terjual</span>
      </a>
      <a href="{{ route('admin.laporan.pendapatan.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-sack-dollar w-4 inline-block text-center"></i><span class="ml-2">Laporan Pendapatan</span>
      </a>
      <a href="{{ route('admin.laporan.stok_barang.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-boxes-stacked w-4 inline-block text-center"></i><span class="ml-2">Laporan Stok</span>
      </a>

      {{-- <div class="px-3 pt-2 text-[10px] uppercase tracking-wider text-emerald-50/60">Pengaturan</div>
      <a href="#" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive() }}">
        <i class="fa-solid fa-gear w-4 inline-block text-center"></i><span class="ml-2">Profil</span>
      </a> --}}
    </nav>
  </aside>

  {{-- ================= MAIN ================= --}}
  <div class="flex-1 w-full">
    <header class="sticky top-0 z-30 bg-white border-b border-black/5 shadow-sm">
      <div class="h-[3px] w-full bg-gradient-to-r from-emerald-700 via-teal-700 to-emerald-800"></div>
      <div class="h-14 px-4 flex items-center justify-between">
        <h1 class="font-semibold text-slate-800">@yield('title', 'Dashboard Admin')</h1>
        <div class="flex items-center gap-3 text-sm">
          <span class="text-slate-700">{{ Auth::user()->name ?? 'Admin' }}</span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-1.5 rounded-lg bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm">
              Logout
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="p-4 max-w-7xl mx-auto">
      @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-emerald-700/10">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-rose-50 text-rose-700 ring-1 ring-rose-200">
          <ul class="list-disc pl-5 space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
      @endif
      @yield('content')
    </main>
  </div>
</div>

@stack('scripts')
</body>
</html>
