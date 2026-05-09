<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') · Admin Sophia Bridal</title>

    {{-- Google Fonts: Playfair Display untuk heading --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome untuk icon --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    {{-- Vite (Tailwind CSS + Livewire) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    @stack('styles')
</head>
<body class="font-sans antialiased bg-photo-cream">

    <div x-data="{ sidebarOpen: window.innerWidth >= 1024 }" class="min-h-screen flex">

        {{-- ============================ --}}
        {{-- SIDEBAR --}}
        {{-- ============================ --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed lg:sticky top-0 left-0 z-40 w-64 h-screen bg-photo-dark text-white transition-transform duration-300 lg:translate-x-0 flex flex-col"
        >
            {{-- Logo --}}
            <div class="px-6 py-5 border-b border-gray-700">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <div class="bg-photo-orange p-2 rounded">
                        <i class="fas fa-camera-retro text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="font-display text-xl font-bold text-photo-orange">Sophia Bridal</h1>
                        <p class="text-xs text-gray-400">Admin Panel</p>
                    </div>
                </a>
            </div>

            {{-- Menu --}}
            <nav class="flex-1 px-4 py-6 overflow-y-auto">
                <p class="text-xs uppercase text-gray-500 mb-3 px-2">Main</p>

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-photo-orange text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-home w-5"></i>
                    <span>Dashboard</span>
                </a>

                <p class="text-xs uppercase text-gray-500 mt-6 mb-3 px-2">Master Data</p>

                {{-- ✅ DIUPDATE: Link Kategori dengan active state & route --}}
                <a href="{{ route('admin.kategori.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 transition
                    {{ request()->routeIs('admin.kategori.*') ? 'bg-photo-orange text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-folder w-5"></i>
                    <span>Kategori</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-concierge-bell w-5"></i>
                    <span>Layanan</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-box w-5"></i>
                    <span>Paket</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-tshirt w-5"></i>
                    <span>Koleksi Gaun</span>
                </a>

                <p class="text-xs uppercase text-gray-500 mt-6 mb-3 px-2">Operasional</p>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span>Booking</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-money-bill-wave w-5"></i>
                    <span>Pembayaran</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-calendar-alt w-5"></i>
                    <span>Jadwal</span>
                </a>

                <p class="text-xs uppercase text-gray-500 mt-6 mb-3 px-2">Konten</p>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-images w-5"></i>
                    <span>Galeri</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-star w-5"></i>
                    <span>Testimoni</span>
                </a>

                <p class="text-xs uppercase text-gray-500 mt-6 mb-3 px-2">User</p>

                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-users w-5"></i>
                    <span>Pelanggan</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg mb-1 text-gray-300 hover:bg-gray-800 hover:text-white transition">
                    <i class="fas fa-user-tie w-5"></i>
                    <span>Staff</span>
                </a>
            </nav>

            {{-- Footer Sidebar --}}
            <div class="px-4 py-3 border-t border-gray-700 text-xs text-gray-500">
                <p>Capstone Project · UMRI</p>
                <p class="mt-1">© {{ date('Y') }} Sophia Bridal</p>
            </div>
        </aside>

        {{-- ============================ --}}
        {{-- MAIN CONTENT --}}
        {{-- ============================ --}}
        <div class="flex-1 flex flex-col min-h-screen lg:ml-0">

            {{-- TOP NAVBAR --}}
            <header class="bg-white shadow-soft sticky top-0 z-30">
                <div class="px-4 lg:px-6 py-4 flex items-center justify-between">
                    {{-- Sidebar Toggle (mobile) --}}
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-photo-dark">
                        <i class="fas fa-bars text-xl"></i>
                    </button>

                    {{-- Page Title --}}
                    <h2 class="font-display text-2xl text-photo-dark hidden lg:block">
                        @yield('page-title', 'Dashboard')
                    </h2>

                    {{-- User Dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-photo-cream transition">
                            <div class="w-8 h-8 bg-photo-orange rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <div class="text-left hidden md:block">
                                <p class="text-sm font-semibold text-photo-dark">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-photo-gray">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-photo-gray"></i>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white shadow-card rounded-lg py-2 border border-gray-100">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-photo-dark hover:bg-photo-cream">
                                <i class="fas fa-user-circle mr-2 text-photo-orange"></i> Profil Saya
                            </a>
                            <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2 text-sm text-photo-dark hover:bg-photo-cream">
                                <i class="fas fa-external-link-alt mr-2 text-photo-orange"></i> Lihat Website
                            </a>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- PAGE CONTENT --}}
            <main class="flex-1 p-4 lg:p-6">

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>
        </div>

        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>
    </div>

    @livewireScripts

    {{-- Alpine.js (udah include via Breeze) --}}

    @stack('scripts')
</body>
</html>
