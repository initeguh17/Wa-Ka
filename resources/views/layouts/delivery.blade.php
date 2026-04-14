<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <title>@yield('title', 'Delivery') · WA-KA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @stack('head')
  <style>
    html,body{font-family:'Poppins',sans-serif;}
    .hover-lift{transition:transform .15s ease,box-shadow .15s ease;}
    .hover-lift:hover{transform:translateY(-1px);}
  </style>
</head>
<body class="bg-slate-50 text-slate-900 selection:bg-emerald-300/40">

@php
  $navActive = function($route) {
      return request()->routeIs($route)
          ? 'bg-white/10 text-white font-semibold ring-1 ring-white/5 shadow-sm'
          : 'text-emerald-50/90 hover:bg-white/5';
  };
@endphp

<div class="min-h-screen flex">
  {{-- SIDEBAR --}}
  <aside class="w-56 border-r border-black/5 shadow-sm
                bg-gradient-to-b from-emerald-900 via-teal-900 to-emerald-950 text-white"
         aria-label="Sidebar Delivery">
    <div class="h-16 px-3 flex items-center">
      <div class="flex items-center gap-2">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/5">
          <i class="fa-solid fa-truck"></i>
        </span>
        <div class="leading-tight">
          <div class="font-extrabold tracking-wide text-sm">Delivery Panel</div>
          <div class="text-[11px] text-emerald-50/70">WA-KA · Kurir</div>
        </div>
      </div>
    </div>

    <nav class="p-2 space-y-1 text-[13px]">
      <div class="px-3 mt-1 text-[10px] uppercase tracking-wider text-emerald-50/60">Menu Utama</div>

      <a href="{{ route('delivery.dashboard') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive('delivery.dashboard') }}">
        <i class="fa-solid fa-house w-4 inline-block text-center"></i><span class="ml-2">Dashboard</span>
      </a>

      <a href="{{ route('delivery.orders.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive('delivery.orders.index') }}">
        <i class="fa-solid fa-box w-4 inline-block text-center"></i><span class="ml-2">Pesanan</span>
      </a>

      <a href="{{ route('delivery.report.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive('delivery.report.index') }}">
        <i class="fa-solid fa-chart-line w-4 inline-block text-center"></i><span class="ml-2">Laporan</span>
      </a>

      {{-- 🔹 MENU BARU: ULASAN --}}
      <a href="{{ route('delivery.reviews.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive('delivery.reviews.index') }}">
        <i class="fa-solid fa-comments w-4 inline-block text-center"></i><span class="ml-2">Ulasan</span>
      </a>

      <a href="{{ route('delivery.profile.index') }}" class="block px-3 py-2 rounded-lg hover-lift {{ $navActive('delivery.profile.index') }}">
        <i class="fa-solid fa-user w-4 inline-block text-center"></i><span class="ml-2">Profil</span>
      </a>
    </nav>
  </aside>

  {{-- MAIN --}}
  <div class="flex-1 w-full">
    <header class="sticky top-0 z-30 bg-white border-b border-black/5 shadow-sm" aria-label="Header Delivery">
      <div class="h-[3px] w-full bg-gradient-to-r from-emerald-800 via-teal-800 to-emerald-900"></div>
      <div class="h-14 px-4 flex items-center justify-between">
        <h1 class="font-semibold text-slate-800">@yield('title','Dashboard Delivery')</h1>
        <div class="flex items-center gap-2 text-sm">
          <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-2 py-1.5">
            <div class="h-8 w-8 rounded-lg overflow-hidden bg-emerald-100">
              <img
                src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Kurir') }}&background=0B4F2B&color=fff"
                alt="Avatar Kurir" class="h-full w-full object-cover">
            </div>
            <span class="text-slate-700">{{ Auth::user()->name ?? 'Kurir' }}</span>
          </div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-1.5 rounded-lg bg-emerald-800 text-white hover:bg-emerald-900 shadow-sm">
              Logout
            </button>
          </form>
        </div>
      </div>
    </header>

    <main class="p-4 max-w-7xl mx-auto">
      @if(session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-800 ring-1 ring-emerald-700/10">{{session('success')}}</div>
      @endif
      @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-rose-50 text-rose-700 ring-1 ring-rose-200">
          <ul class="list-disc pl-5 space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
      @endif

      @yield('content')
      @stack('modals')
    </main>
  </div>
</div>

@stack('scripts')
</body>
</html>
