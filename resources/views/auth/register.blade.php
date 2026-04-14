<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - WA-KA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .bg-register {
            background-image: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1600&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .social-hover {
            transition: all 0.25s ease;
        }

        .social-hover:hover {
            transform: translateY(-3px) scale(1.05);
        }
    </style>
</head>
<body class="relative min-h-screen overflow-y-auto">

    {{-- Background --}}
    <div class="fixed inset-0 bg-register"></div>

    {{-- Overlay --}}
    <div class="fixed inset-0 bg-black/50"></div>

    {{-- Tombol kembali --}}
    <a href="{{ url('/') }}"
       class="fixed top-4 right-4 z-30 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white backdrop-blur hover:bg-white/20 transition">
        <i class="fa-solid fa-house"></i>
        Kembali ke Beranda
    </a>

    {{-- Wrapper --}}
    <div class="relative z-20 flex min-h-screen items-start justify-center px-4 py-10 sm:px-6">
        <div class="w-full max-w-md my-6 rounded-3xl border border-white/20 bg-white/90 shadow-2xl backdrop-blur-md overflow-hidden">

            {{-- Header --}}
            <div class="px-6 pt-8 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xl font-bold text-gray-800">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600">
                        <i class="fa-solid fa-bowl-food"></i>
                    </span>
                    WA-KA
                </a>

                <h1 class="mt-4 text-3xl font-bold text-gray-800">Daftar</h1>
                <p class="mt-2 text-sm text-gray-500">
                    Buat akun barumu sekarang
                </p>
            </div>

            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="mx-6 mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <div class="mb-1 font-semibold">Terjadi kesalahan:</div>
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Register --}}
            <form action="{{ route('auth.register') }}" method="POST" class="px-6 pb-8 pt-6 space-y-5">
                @csrf
                <input type="hidden" name="role" value="customer">

                {{-- Nama --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                    <div class="relative">
                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               required
                               placeholder="Masukkan nama lengkap"
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 pr-11 text-sm text-gray-800 shadow-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fa-regular fa-user"></i>
                        </span>
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Email</label>
                    <div class="relative">
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="Masukkan email"
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 pr-11 text-sm text-gray-800 shadow-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                    </div>
                </div>

                {{-- Password --}}
                <div x-data="{ showPassword:false }">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Password</label>
                    <div class="relative">
                        <input :type="showPassword ? 'text' : 'password'"
                               name="password"
                               required
                               placeholder="Masukkan password"
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 pr-11 text-sm text-gray-800 shadow-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i :class="showPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div x-data="{ showConfirm:false }">
                    <label class="mb-2 block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                    <div class="relative">
                        <input :type="showConfirm ? 'text' : 'password'"
                               name="password_confirmation"
                               required
                               placeholder="Ulangi password"
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 pr-11 text-sm text-gray-800 shadow-sm outline-none transition focus:border-green-500 focus:ring-4 focus:ring-green-100">
                        <button type="button"
                                @click="showConfirm = !showConfirm"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i :class="showConfirm ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- Tombol --}}
                <button type="submit"
                        class="w-full rounded-xl bg-green-600 px-4 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-green-700">
                    <i class="fa-solid fa-user-plus mr-2"></i>
                    Daftar
                </button>

                {{-- Login --}}
                <p class="text-center text-sm text-gray-600">
                    Sudah punya akun?
                    <a href="{{ route('auth.login') }}"
                       class="font-semibold text-green-700 hover:text-green-800 hover:underline">
                        Masuk
                    </a>
                </p>

                {{-- Divider --}}
                <div class="flex items-center gap-3 pt-2">
                    <div class="h-px flex-1 bg-gray-200"></div>
                    <span class="text-xs text-gray-400">Ikuti kami</span>
                    <div class="h-px flex-1 bg-gray-200"></div>
                </div>

                {{-- Sosial Media --}}
                <div class="flex items-center justify-center gap-4 pt-1">
                    <a href="#"
                       title="YouTube"
                       class="social-hover flex h-11 w-11 items-center justify-center rounded-full bg-red-500 text-white shadow-md hover:bg-red-600">
                        <i class="fa-brands fa-youtube text-lg"></i>
                    </a>

                    <a href="#"
                       title="Instagram"
                       class="social-hover flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600 text-white shadow-md hover:opacity-90">
                        <i class="fa-brands fa-instagram text-lg"></i>
                    </a>

                    <a href="#"
                       title="WhatsApp"
                       class="social-hover flex h-11 w-11 items-center justify-center rounded-full bg-green-500 text-white shadow-md hover:bg-green-600">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                    </a>
                </div>

                <p class="text-center text-xs text-gray-400">
                    Temukan info terbaru dan promo WA-KA di sosial media kami
                </p>
            </form>
        </div>
    </div>

    {{-- Alpine JS --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>