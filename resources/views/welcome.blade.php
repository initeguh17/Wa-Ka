<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WA-KA</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ketupat: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534'
                        },
                        gold: {
                            100: '#fef3c7',
                            300: '#fcd34d',
                            500: '#f59e0b'
                        }
                    },
                    boxShadow: {
                        soft: '0 10px 24px rgba(0,0,0,0.08)',
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .ketupat-shape {
            width: 54px;
            height: 54px;
            transform: rotate(45deg);
            border-radius: 10px;
        }

        .ketupat-pattern {
            background-image:
                linear-gradient(45deg, rgba(22,163,74,.04) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(22,163,74,.04) 25%, transparent 25%);
            background-size: 22px 22px;
        }

        .hover-lift {
            transition: all .25s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-green-100">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="relative">
                    <div class="ketupat-shape bg-gradient-to-br from-ketupat-600 to-ketupat-800"></div>
                    <div class="absolute inset-0 flex items-center justify-center -rotate-45 text-white text-sm">
                        <i class="fa-solid fa-bowl-food"></i>
                    </div>
                </div>
                <div>
                    <h1 class="font-semibold text-base text-ketupat-800">WA-KA</h1>
                    <p class="text-[11px] text-gray-500">Tema Ketupat</p>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('auth.login') }}"
                   class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-medium hover:bg-gray-100 transition">
                    Masuk
                </a>
                <a href="{{ route('auth.register') }}"
                   class="px-4 py-2 rounded-lg bg-ketupat-600 text-white text-sm font-medium hover:bg-ketupat-700 transition">
                    Daftar
                </a>
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="relative overflow-hidden ketupat-pattern">
        <div class="max-w-7xl mx-auto px-4 py-12 md:py-16 grid md:grid-cols-2 gap-8 items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white border border-green-200 px-3 py-1.5 text-xs font-semibold text-ketupat-700 shadow-sm">
                    <i class="fa-solid fa-star text-gold-500 text-[11px]"></i>
                    Nuansa hangat & tradisional
                </span>

                <h2 class="mt-4 text-2xl md:text-3xl font-bold leading-snug text-ketupat-800">
                    Sajian lezat dengan
                    <span class="text-ketupat-600">tema ketupat</span>
                    yang sederhana dan elegan
                </h2>

                <p class="mt-3 text-sm text-gray-600 leading-6 max-w-xl">
                    WA-KA hadir dengan tampilan hijau, emas, dan nuansa ketupat yang hangat,
                    cocok untuk aplikasi makanan yang ingin terlihat segar dan menarik.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('auth.register') }}"
                       class="px-4 py-2 rounded-xl bg-ketupat-600 text-white text-sm font-semibold hover:bg-ketupat-700 transition">
                        <i class="fa-solid fa-user-plus mr-2"></i>Daftar
                    </a>
                    <a href="{{ route('auth.login') }}"
                       class="px-4 py-2 rounded-xl bg-gold-100 text-amber-700 text-sm font-semibold hover:bg-gold-300 transition">
                        <i class="fa-solid fa-right-to-bracket mr-2"></i>Masuk
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-soft border border-green-100 p-6 md:p-7 text-center hover-lift">
                <div class="mx-auto relative w-fit">
                    <div class="ketupat-shape bg-gradient-to-br from-ketupat-600 to-ketupat-800"></div>
                    <div class="absolute inset-0 flex items-center justify-center -rotate-45 text-white text-2xl">
                        <i class="fa-solid fa-bowl-rice"></i>
                    </div>
                </div>

                <h3 class="mt-5 text-xl font-semibold text-ketupat-800">Menu Favorit WA-KA</h3>
                <p class="mt-2 text-xs text-gray-500 leading-5">
                    Lezat, praktis, dan cocok dengan tema ketupat yang khas.
                </p>

                <div class="mt-5 grid grid-cols-3 gap-3">
                    <div class="rounded-xl bg-ketupat-50 p-3">
                        <p class="text-sm font-bold text-ketupat-700">4.9</p>
                        <p class="text-[11px] text-gray-500">Rating</p>
                    </div>
                    <div class="rounded-xl bg-ketupat-50 p-3">
                        <p class="text-sm font-bold text-ketupat-700">1K+</p>
                        <p class="text-[11px] text-gray-500">Pesanan</p>
                    </div>
                    <div class="rounded-xl bg-ketupat-50 p-3">
                        <p class="text-sm font-bold text-ketupat-700">Fast</p>
                        <p class="text-[11px] text-gray-500">Delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="text-center mb-8">
            <h3 class="text-xl md:text-2xl font-semibold text-ketupat-800">Kenapa WA-KA?</h3>
            <p class="mt-2 text-sm text-gray-500">Sederhana, cepat, dan nyaman digunakan.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl border border-green-100 p-5 shadow-sm hover-lift">
                <div class="h-11 w-11 rounded-xl bg-ketupat-100 text-ketupat-700 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <h4 class="mt-3 text-sm font-semibold text-gray-800">Mudah Digunakan</h4>
                <p class="mt-1 text-xs text-gray-500 leading-5">
                    Tampilan simpel dan mudah dipahami pelanggan.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-green-100 p-5 shadow-sm hover-lift">
                <div class="h-11 w-11 rounded-xl bg-gold-100 text-amber-700 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <h4 class="mt-3 text-sm font-semibold text-gray-800">Pembayaran Fleksibel</h4>
                <p class="mt-1 text-xs text-gray-500 leading-5">
                    Bisa transfer, QRIS, atau COD sesuai kebutuhan.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-green-100 p-5 shadow-sm hover-lift">
                <div class="h-11 w-11 rounded-xl bg-ketupat-100 text-ketupat-700 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <h4 class="mt-3 text-sm font-semibold text-gray-800">Pengiriman Cepat</h4>
                <p class="mt-1 text-xs text-gray-500 leading-5">
                    Pesanan diproses dan dikirim dengan lebih praktis.
                </p>
            </div>
        </div>
    </section>

    {{-- Mini CTA --}}
    <section class="max-w-7xl mx-auto px-4 pb-12">
        <div class="rounded-3xl bg-gradient-to-r from-ketupat-700 to-ketupat-600 text-white p-6 md:p-8 text-center shadow-soft">
            <h3 class="text-lg md:text-xl font-semibold">Yuk mulai pesan di WA-KA</h3>
            <p class="mt-2 text-sm text-white/90">
                Nikmati tampilan sederhana, hangat, dan nyaman dengan tema ketupat.
            </p>

            <div class="mt-5 flex justify-center gap-3 flex-wrap">
                <a href="{{ route('auth.register') }}"
                   class="px-4 py-2 rounded-xl bg-white text-ketupat-700 text-sm font-semibold hover:bg-gray-100 transition">
                    Daftar
                </a>
                <a href="{{ route('auth.login') }}"
                   class="px-4 py-2 rounded-xl border border-white/50 text-sm font-semibold hover:bg-white/10 transition">
                    Masuk
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-white border-t border-green-100">
        <div class="max-w-7xl mx-auto px-4 py-8 text-center">
            <h4 class="font-semibold text-base text-ketupat-800">WA-KA</h4>
            <p class="mt-2 text-xs text-gray-500">
                Platform pemesanan makanan dengan nuansa ketupat yang hangat dan modern.
            </p>
            <p class="mt-4 text-[11px] text-gray-400">
                © {{ date('Y') }} WA-KA. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>