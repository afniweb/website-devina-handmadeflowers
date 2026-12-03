<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($storeName ?? 'Atelier Fleur') . ' — Butik Bouquet Elegan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        cream: {
                            50: '#FDFBF7',
                            100: '#FAF6EE',
                            200: '#F3EBD9',
                            300: '#E7D8BE',
                            400: '#D4BC96',
                            500: '#B89668',
                            600: '#9B784D',
                            700: '#7D5F3D',
                            800: '#5C452E',
                            900: '#3B2D20',
                        },
                        espresso: '#332922',
                        taupe: '#7A6C60',
                        wa: '#25D366',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-cream-50 text-espresso font-sans antialiased min-h-screen flex flex-col overflow-x-hidden" x-data="{ searchOpen: false, mobileMenu: false }">

    <!-- Top Announcement Strip -->
    <div class="bg-cream-200/80 border-b border-cream-300/60 text-espresso text-xs py-2 px-4 text-center">
        <span class="font-medium">Pengiriman Same-Day Florist & Notifikasi Progres Otomatis via WhatsApp</span>
        <span class="hidden sm:inline text-taupe mx-2">•</span>
        <span class="hidden sm:inline text-taupe">{{ $storeHours ?? 'Setiap Hari, 08.00 – 20.00 WIB' }}</span>
    </div>

    <!-- Main Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-cream-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-4">
                <!-- Left: Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full overflow-hidden bg-cream-50 border border-cream-300 shadow-sm shrink-0">
                        <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers"
                             class="w-full h-full object-cover scale-125 transition">
                    </div>
                    <div class="min-w-0">
                        <span class="block font-serif text-base sm:text-xl font-semibold tracking-tight text-espresso leading-none truncate">{{ $storeName ?? 'Devina_Handmadeflowers' }}</span>
                        <span class="block text-[9px] sm:text-[10px] uppercase tracking-[0.16em] text-taupe mt-1">Galeri Bouquet</span>
                    </div>
                </a>

                <!-- Center: Primary Menu -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-espresso/85">
                    <a href="{{ route('home') }}" class="hover:text-cream-600 transition {{ request()->routeIs('home') ? 'text-cream-700 font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('catalog.index') }}" class="hover:text-cream-600 transition {{ request()->routeIs('catalog.*') ? 'text-cream-700 font-semibold' : '' }}">Katalog</a>

                    <!-- Kategori Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button type="button" @click="open = !open" class="flex items-center gap-1 hover:text-cream-600 transition py-2">
                            <span>Kategori</span>
                            <svg class="w-4 h-4 text-taupe" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open" x-cloak x-transition
                             class="absolute left-0 top-full w-60 bg-white border border-cream-200 rounded-2xl shadow-xl p-2 z-50">
                            @foreach($navCategories ?? [] as $cat)
                                <a href="{{ route('catalog.index', ['kategori' => $cat->slug]) }}"
                                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm text-espresso hover:bg-cream-100 transition">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-xs text-taupe">→</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="hover:text-cream-600 transition {{ request()->routeIs('about') ? 'text-cream-700 font-semibold' : '' }}">Tentang Kami</a>
                </nav>

                <!-- Right: Interactive Icons -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Search Toggle -->
                    <button @click="searchOpen = !searchOpen" type="button" title="Cari Bouquet"
                            class="w-10 h-10 rounded-full bg-cream-50 hover:bg-cream-200/70 border border-cream-200 flex items-center justify-center text-espresso transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                    </button>

                    <!-- Cart Icon with Badge -->
                    <a href="{{ route('cart.index') }}" title="Keranjang Belanja"
                       class="relative w-10 h-10 rounded-full bg-cream-50 hover:bg-cream-200/70 border border-cream-200 flex items-center justify-center text-espresso transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        @if(($globalCartCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-cream-600 text-white text-[11px] font-bold flex items-center justify-center shadow">
                                {{ $globalCartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Account / Login -->
                    @auth
                        <div class="relative" x-data="{ accOpen: false }">
                            <button @click="accOpen = !accOpen" @click.away="accOpen = false" type="button"
                                    class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-cream-100 hover:bg-cream-200 border border-cream-300/80 text-sm font-medium text-espresso transition">
                                <span class="w-7 h-7 rounded-full bg-cream-600 text-white text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="hidden sm:inline max-w-[100px] truncate">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            </button>
                            <div x-show="accOpen" x-cloak x-transition
                                 class="absolute right-0 mt-2 w-56 bg-white border border-cream-200 rounded-2xl shadow-xl p-2 z-50">
                                <div class="px-3 py-2 border-b border-cream-100">
                                    <p class="text-xs font-semibold text-espresso truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-taupe">{{ auth()->user()->role_label }}</p>
                                </div>
                                @if(auth()->user()->isOwner())
                                    <a href="{{ route('owner.analytics') }}" class="block px-3 py-2 rounded-xl text-sm text-cream-700 font-semibold hover:bg-cream-100 mt-1">Panel Pengelola</a>
                                @elseif(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl text-sm text-cream-700 font-semibold hover:bg-cream-100 mt-1">Panel Admin</a>
                                @endif
                                <a href="{{ route('account.orders') }}" class="block px-3 py-2 rounded-xl text-sm text-espresso hover:bg-cream-100">Riwayat Pesanan</a>
                                <a href="{{ route('account.profile') }}" class="block px-3 py-2 rounded-xl text-sm text-espresso hover:bg-cream-100">Profil & Alamat</a>
                                <form action="{{ route('logout') }}" method="POST" class="mt-1 pt-1 border-t border-cream-100">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-sm text-rose-600 hover:bg-rose-50 font-medium">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-cream-100 hover:bg-cream-200 border border-cream-300 text-xs sm:text-sm font-semibold text-espresso transition">
                            <span>Masuk</span>
                        </a>
                    @endauth

                    <!-- Quick WhatsApp Button -->
                    <a href="{{ $waDirectUrl ?? '#' }}" target="_blank" rel="noopener" title="Chat WhatsApp Admin"
                       class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-sm transition">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.51 2 2.02 6.489 2.02 12.011c0 1.763.461 3.485 1.337 5.002L2 22l5.125-1.344a9.974 9.974 0 004.906 1.292h.004c5.521 0 10.011-4.49 10.011-10.012C22.046 6.489 17.554 2 12.031 2zm5.814 14.139c-.243.685-1.425 1.31-1.97 1.39-.498.074-1.148.105-1.852-.118-.428-.136-.978-.317-1.678-.619-2.952-1.275-4.881-4.265-5.028-4.462-.147-.196-1.198-1.594-1.198-3.041 0-1.447.758-2.159 1.027-2.453.269-.294.587-.368.782-.368.196 0 .391.002.562.01.181.009.423-.069.662.505.244.588.831 2.035.904 2.182.073.147.122.318.024.514-.098.196-.147.318-.293.49-.147.171-.309.383-.441.514-.147.147-.3.307-.129.601.171.294.761 1.256 1.635 2.035 1.124 1.002 2.071 1.313 2.365 1.46.294.147.465.122.636-.074.171-.196.734-.857.93-1.151.196-.294.391-.245.66-.147.269.098 1.712.808 2.005.955.294.147.489.22.562.343.073.122.073.71-.171 1.395z"/></svg>
                        <span>WhatsApp</span>
                    </a>

                    <!-- Mobile menu toggle -->
                    <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-xl text-espresso hover:bg-cream-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            <!-- Expandable Search Bar -->
            <div x-show="searchOpen" x-cloak x-transition class="pb-4">
                <form action="{{ route('catalog.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari flower bouquet, snack bouquet, money bouquet..."
                           class="flex-1 rounded-full bg-cream-50 border border-cream-300 px-5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cream-400">
                    <button type="submit" class="px-6 py-2.5 rounded-full bg-cream-600 hover:bg-cream-700 text-white text-sm font-semibold transition">Cari</button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-cloak x-transition class="md:hidden bg-white border-t border-cream-200 px-4 py-4 space-y-3 shadow-lg">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium hover:bg-cream-100 {{ request()->routeIs('home') ? 'bg-cream-100 text-cream-800 font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium hover:bg-cream-100 {{ request()->routeIs('catalog.*') ? 'bg-cream-100 text-cream-800 font-semibold' : '' }}">Semua Katalog</a>
                <a href="{{ route('about') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium hover:bg-cream-100 {{ request()->routeIs('about') ? 'bg-cream-100 text-cream-800 font-semibold' : '' }}">Tentang Kami</a>
            </div>
            @if(($navCategories ?? collect())->isNotEmpty())
                <div class="pt-2 border-t border-cream-100">
                    <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-taupe mb-2">Kategori</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($navCategories as $cat)
                            <a href="{{ route('catalog.index', ['kategori' => $cat->slug]) }}"
                               class="px-3 py-1.5 rounded-full bg-cream-50 border border-cream-200 text-xs font-medium text-espresso hover:bg-cream-200">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="pt-2 border-t border-cream-100 flex flex-col gap-2">
                <a href="{{ $waDirectUrl ?? '#' }}" target="_blank" rel="noopener"
                   class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700">
                    <span>Chat WhatsApp Admin</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('success') || session('error') || session('info'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-3.5 text-sm text-emerald-900 flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    @if(session('wa_confirm_url'))
                        <a href="{{ session('wa_confirm_url') }}" target="_blank" class="shrink-0 px-3.5 py-1.5 rounded-full bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">Buka WhatsApp →</a>
                    @endif
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-2xl bg-rose-50 border border-rose-200 px-5 py-3.5 text-sm text-rose-900">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('info'))
                <div class="rounded-2xl bg-cream-200/80 border border-cream-300 px-5 py-3.5 text-sm text-espresso">
                    {{ session('info') }}
                </div>
            @endif
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-cream-200 mt-20">
        <div class="max-w-4xl mx-auto px-6 sm:px-8 py-14 grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-start">
            <div class="md:justify-self-center">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-full overflow-hidden bg-cream-50 border border-cream-300 shadow-sm shrink-0">
                        <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers" class="w-full h-full object-cover scale-125">
                    </div>
                    <span class="font-serif text-xl font-semibold text-espresso">{{ $storeName ?? 'Devina_Handmadeflowers' }}</span>
                </div>

                <!-- Alamat & Google Maps -->
                <div class="mt-4 space-y-2.5 max-w-sm">
                    <p class="text-xs text-espresso font-medium flex items-start gap-2 leading-relaxed">
                        <span class="mt-0.5">📍</span>
                        <span>{{ $storeAddress ?? 'Jln D.I Panjaitan, Desa Babakan Losari Lot, Kec. Pabedilan, Kab. Cirebon' }}</span>
                    </p>
                    <a href="{{ $storeMapsUrl ?? 'https://maps.app.goo.gl/XEetHd4w4oLbb6eh7?g_st=a' }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-cream-100 hover:bg-cream-200 border border-cream-300 text-xs font-semibold text-cream-800 transition">
                        <span>🗺️</span>
                        <span>Lihat Lokasi di Google Maps ↗</span>
                    </a>
                </div>
            </div>

            <div class="md:justify-self-center">
                <h4 class="font-serif text-base font-semibold text-espresso mb-4">Layanan & Media Sosial</h4>
                <div class="space-y-2.5 text-sm text-taupe mb-4">
                    <p class="flex items-center gap-2">
                        <span>🕒</span>
                        <span>{{ $storeHours ?? 'Setiap Hari, 08.00 – 22.00 WIB' }}</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <span>📱</span>
                        <a href="{{ $waDirectUrl ?? 'https://wa.me/6281224249843' }}" target="_blank" rel="noopener" class="hover:text-emerald-700 font-medium text-espresso">
                            WA: {{ $storeWaDisplay ?? '081224249843' }}
                        </a>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-cream-700 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        <a href="{{ $storeInstagramUrl ?? 'https://www.instagram.com/devina_handmadeflowers?avpt=MTE2YmdhY3pqengwbw==' }}" target="_blank" rel="noopener" class="hover:text-cream-700 font-medium text-espresso">
                            @devina_handmadeflowers
                        </a>
                    </p>
                    <p class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-cream-700 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        <a href="https://www.facebook.com/search/top/?q={{ rawurlencode($storeFacebookName ?? 'Dede Epiiyana III') }}" target="_blank" rel="noopener" class="hover:text-cream-700 font-medium text-espresso">
                            FB: {{ $storeFacebookName ?? 'Dede Epiiyana III' }}
                        </a>
                    </p>
                </div>
                <a href="{{ $waDirectUrl ?? 'https://wa.me/6281224249843' }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                    <span class="w-2 h-2 rounded-full bg-white"></span>
                    <span>Konsultasi Custom via WhatsApp</span>
                </a>
            </div>
        </div>
        <div class="border-t border-cream-200/80 py-5 pb-20 sm:pb-5 text-center text-xs text-taupe bg-cream-50">
            &copy; {{ date('Y') }} {{ $storeName ?? 'Devina_Handmadeflowers' }}. Pengembangan E-Commerce Penjualan Bouquet Berbasis Laravel & WhatsApp API.
        </div>
    </footer>

    <!-- Mobile Floating WhatsApp Button -->
    <a href="{{ $waDirectUrl ?? '#' }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp"
       class="sm:hidden fixed bottom-4 right-3 z-30 w-12 h-12 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white shadow-xl shadow-emerald-600/30 flex items-center justify-center transition">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 2C6.51 2 2.02 6.489 2.02 12.011c0 1.763.461 3.485 1.337 5.002L2 22l5.125-1.344a9.974 9.974 0 004.906 1.292h.004c5.521 0 10.011-4.49 10.011-10.012C22.046 6.489 17.554 2 12.031 2zm5.814 14.139c-.243.685-1.425 1.31-1.97 1.39-.498.074-1.148.105-1.852-.118-.428-.136-.978-.317-1.678-.619-2.952-1.275-4.881-4.265-5.028-4.462-.147-.196-1.198-1.594-1.198-3.041 0-1.447.758-2.159 1.027-2.453.269-.294.587-.368.782-.368.196 0 .391.002.562.01.181.009.423-.069.662.505.244.588.831 2.035.904 2.182.073.147.122.318.024.514-.098.196-.147.318-.293.49-.147.171-.309.383-.441.514-.147.147-.3.307-.129.601.171.294.761 1.256 1.635 2.035 1.124 1.002 2.071 1.313 2.365 1.46.294.147.465.122.636-.074.171-.196.734-.857.93-1.151.196-.294.391-.245.66-.147.269.098 1.712.808 2.005.955.294.147.489.22.562.343.073.122.073.71-.171 1.395z"/></svg>
    </a>

    <script>
        // Auto-retry any image that transiently drops on slow mobile connections
        document.addEventListener('error', function (e) {
            const img = e.target;
            if (!img || img.tagName !== 'IMG') return;
            const tries = parseInt(img.dataset.retryCount || '0', 10);
            if (tries >= 3) return;
            img.dataset.retryCount = String(tries + 1);
            const baseSrc = img.dataset.origSrc || img.src;
            img.dataset.origSrc = baseSrc;
            setTimeout(function () {
                const sep = baseSrc.includes('?') ? '&' : '?';
                img.src = baseSrc + sep + '_r=' + (tries + 1);
            }, 600 * (tries + 1));
        }, true);
    </script>
    @stack('scripts')
</body>
</html>
