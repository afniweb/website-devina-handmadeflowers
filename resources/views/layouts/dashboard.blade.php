<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $storeName ?? 'Atelier Fleur' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
                        },
                        sidebar: '#1E1A17',
                        sidebarHover: '#2C2621',
                    }
                }
            }
        }
    </script>
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="bg-[#F7F5F2] text-stone-800 font-sans antialiased overflow-x-hidden" x-data="{ sidebarOpen: false }">

<div class="min-h-screen flex">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

    <!-- Left Navigation Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static inset-y-0 left-0 z-40 w-72 max-w-[85vw] bg-sidebar text-stone-200 flex flex-col transition-transform duration-200 shrink-0">
        <!-- Brand Header -->
        <div class="h-18 px-6 py-5 border-b border-white/10 flex items-center justify-between">
            <a href="{{ auth()->user()->isOwner() ? route('owner.analytics') : route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full overflow-hidden bg-cream-50 border border-cream-400/50 shrink-0">
                    <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers" class="w-full h-full object-cover scale-125">
                </div>
                <div class="min-w-0">
                    <span class="block font-serif text-base font-semibold text-white leading-tight truncate">{{ $storeName ?? 'Devina_Handmadeflowers' }}</span>
                    <span class="block text-[10px] uppercase tracking-[0.2em] text-cream-400">
                        {{ auth()->user()->isOwner() ? 'Owner Console' : 'Admin Panel' }}
                    </span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-stone-400 hover:text-white">✕</button>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto text-sm">
            <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-stone-400 mb-2">Operasional Toko</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span>📊</span>
                <span>Dashboard Operasional</span>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span class="flex items-center gap-3"><span>📦</span><span>Data Pesanan</span></span>
                @if(($pendingOrdersCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-stone-900 text-xs font-bold">{{ $pendingOrdersCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span>🛍️</span>
                <span>Kelola Produk & Stok</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span>🏷️</span>
                <span>Kategori</span>
            </a>

            <a href="{{ route('admin.banners.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.banners.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span>🖼️</span>
                <span>Banner Promosi</span>
            </a>

            <a href="{{ route('admin.customers.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.customers.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span>👥</span>
                <span>Data Pelanggan</span>
            </a>

            <a href="{{ route('admin.store-reviews.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.store-reviews.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                <span>⭐</span>
                <span>Ulasan Pembeli</span>
            </a>

            @if(auth()->user()->isOwner())
                <div class="pt-5 mt-4 border-t border-white/10">
                    <p class="px-3 text-[10px] font-semibold uppercase tracking-widest text-cream-400 mb-2">Eksklusif Pengelola</p>

                    <a href="{{ route('owner.analytics') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('owner.analytics') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                        <span>📈</span>
                        <span>Statistik & Analitik Bisnis</span>
                    </a>

                    <a href="{{ route('owner.reports.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('owner.reports.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                        <span>📑</span>
                        <span>Laporan & Ekspor</span>
                    </a>

                    <a href="{{ route('owner.whatsapp.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('owner.whatsapp.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                        <span>⚙️</span>
                        <span>Pengaturan WhatsApp API</span>
                    </a>

                    <a href="{{ route('owner.staff.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('owner.staff.*') ? 'bg-cream-500/20 text-cream-200 font-semibold border border-cream-400/30' : 'text-stone-300 hover:bg-sidebarHover hover:text-white' }}">
                        <span>🛡️</span>
                        <span>Manajemen Staf</span>
                    </a>
                </div>
            @endif
        </nav>

        <!-- Bottom Storefront Shortcut -->
        <div class="p-4 border-t border-white/10">
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-xs font-medium text-cream-200 transition">
                <span>Lihat Etalase Toko</span>
                <span>↗</span>
            </a>
        </div>
    </aside>

    <!-- Main Right Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="sticky top-0 z-20 bg-white border-b border-stone-200/80 px-4 sm:px-8 h-18 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-stone-200 text-stone-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-bold text-stone-900 truncate">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs text-stone-500 truncate">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <!-- WhatsApp API Connection Status Indicator -->
                @php $ws = $waStatus ?? ['label' => 'WA API: Simulasi', 'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot_class' => 'bg-amber-400']; @endphp
                <a href="{{ auth()->user()->isOwner() ? route('owner.whatsapp.index') : '#' }}"
                   class="hidden md:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border text-xs font-semibold {{ $ws['badge_class'] }}">
                    <span class="w-2 h-2 rounded-full {{ $ws['dot_class'] }}"></span>
                    <span>{{ $ws['label'] }}</span>
                </a>

                <!-- Logged-in Account Info -->
                <div class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-stone-200">
                    <div class="w-9 h-9 rounded-full bg-cream-200 text-cream-800 font-bold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="leading-tight">
                        <p class="text-xs font-semibold text-stone-800">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-stone-500">{{ auth()->user()->role_label }}</p>
                    </div>
                </div>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl bg-stone-100 hover:bg-rose-50 hover:text-rose-700 text-stone-700 text-xs font-semibold border border-stone-200 transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-4 sm:px-8 pt-5 space-y-3">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-900">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('info'))
                <div class="rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-900">
                    {{ session('info') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-900">
                    <p class="font-semibold mb-1">Mohon periksa kembali input berikut:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Dashboard Content -->
        <main class="flex-1 p-4 sm:p-8">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
