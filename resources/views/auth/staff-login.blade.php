<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Staf — Devina_Handmadeflowers</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#1E1A17] min-h-screen flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 border border-[#E7D8BE]">
        <div class="text-center mb-7">
            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-[#E7D8BE] bg-[#FAF6EE] shadow-sm mb-4">
                <img src="{{ asset('images/logo-devina.jpg') }}" alt="Logo Devina_Handmadeflowers"
                     class="w-full h-full object-cover scale-125">
            </div>
            <h1 class="text-2xl font-bold text-stone-900" style="font-family: 'Playfair Display', serif;">Portal Staf & Pengelola</h1>
            <p class="text-xs text-stone-500 mt-1.5">Devina_Handmadeflowers — Akses Internal Admin & Pengelola</p>
        </div>

        @if(session('error'))
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-800">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800">{{ session('success') }}</div>
        @endif

        <form action="{{ route('staff.login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email Staf</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#B89668]">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-semibold text-stone-700">Kata Sandi</label>
                    <a href="{{ route('password.request') }}" class="text-xs text-[#9B784D] hover:underline font-medium">Lupa kata sandi?</a>
                </div>
                <input type="password" name="password" required
                       class="w-full rounded-xl bg-stone-50 border border-stone-300 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#B89668]">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-[#1E1A17] hover:bg-[#332922] text-[#F3EBD9] text-sm font-semibold transition">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs text-stone-500 hover:text-stone-800">← Kembali ke Galeri Bouquet</a>
        </div>
    </div>
</body>
</html>
