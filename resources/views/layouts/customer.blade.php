<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','Dashboard Customer')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    html,body{font-family:'Poppins',sans-serif;}
  </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

  {{-- NAVBAR --}}
  <nav class="bg-green-600 text-white shadow">
    <div class="max-w-6xl mx-auto px-6">
      <div class="h-14 flex items-center justify-between">
        <a href="{{ route('customer.dashboard') }}" class="font-semibold text-lg hover:text-green-800 transition">
            Warung Kaum
        </a>


        @php
          function navClass($active){
            $base='px-4 py-2 rounded-md hover:bg-white hover:text-green-700 transition';
            $on='bg-white text-green-700 font-semibold';
            return $active?"$base $on":$base;
          }
        @endphp

        <div class="flex items-center space-x-3 text-sm">
          <a href="{{ route('customer.products.index') }}" class="{{navClass(request()->routeIs('customer.products.*'))}}">Menu</a>
          <a href="{{ route('customer.cart.index') }}" class="{{navClass(request()->routeIs('customer.cart.*'))}}">Keranjang</a>
          <a href="{{ route('customer.checkout.index') }}" class="{{navClass(request()->routeIs('customer.checkout.*'))}}">Checkout</a>
          <a href="{{ route('customer.orders.index') }}" class="{{navClass(request()->routeIs('customer.orders.*'))}}">Pesanan</a>

          <a href="{{ route('customer.favorit.index') }}" title="Favorit" class="hover:text-yellow-300"><i class="fas fa-heart"></i></a>
          <a href="{{ route('customer.reviews.index') }}" title="Ulasan" class="hover:text-yellow-300"><i class="fa-solid fa-comment"></i></a>
          <a href="{{ route('customer.informasi.index') }}" title="Informasi" class="hover:text-yellow-300"><i class="fas fa-info-circle"></i></a>
          <a href="{{ route('customer.profile.index') }}" title="Profil" class="hover:text-yellow-300"><i class="fas fa-user-circle"></i></a>

          <form method="POST" action="{{route('logout')}}">@csrf
            <button class="ml-3 bg-white text-green-700 px-3 py-1 rounded-md hover:bg-green-100 text-sm font-semibold">
              Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </nav>

  {{-- CONTENT --}}
  <main class="flex-grow w-full">
    <div class="max-w-6xl mx-auto px-6 py-8">
      @yield('content')
    </div>
  </main>

  {{-- FOOTER --}}
  <footer class="bg-green-600 text-white">
    <div class="max-w-6xl mx-auto px-6 py-6 flex flex-col md:flex-row items-center justify-between text-sm">
      <p>© {{date('Y')}} Warung Kaum. Semua hak dilindungi.</p>
      <div class="space-x-4 text-lg">
        <a href="#" class="hover:text-yellow-300"><i class="fab fa-whatsapp"></i></a>
        <a href="#" class="hover:text-yellow-300"><i class="fab fa-instagram"></i></a>
        <a href="#" class="hover:text-yellow-300"><i class="fab fa-youtube"></i></a>
      </div>
    </div>
  </footer>

</body>
</html>
