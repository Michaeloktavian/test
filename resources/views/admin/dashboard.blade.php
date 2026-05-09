@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Admin')

@section('content')

{{-- ============================ --}}
{{-- WELCOME BANNER --}}
{{-- ============================ --}}
<div class="bg-gradient-to-r from-photo-orange to-photo-orange-dark text-white p-6 rounded-lg shadow-card mb-6">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="font-display text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="text-white/90">Kelola Sophia Bridal Pekanbaru dari sini. Hari ini {{ now()->translatedFormat('l, d F Y') }}.</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-white/80">Login terakhir</p>
            <p class="font-semibold">{{ now()->translatedFormat('H:i') }} WIB</p>
        </div>
    </div>
</div>

{{-- ============================ --}}
{{-- STATISTIK CARDS --}}
{{-- ============================ --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    {{-- Card 1: Total Booking --}}
    <div class="bg-white rounded-lg shadow-card p-5 border-l-4 border-photo-orange">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-photo-gray text-sm uppercase font-semibold">Total Booking</p>
                <h3 class="text-3xl font-bold text-photo-dark mt-2">{{ $totalBooking }}</h3>
                <p class="text-xs text-photo-gray mt-1">Semua waktu</p>
            </div>
            <div class="bg-photo-cream p-3 rounded-full">
                <i class="fas fa-calendar-check text-photo-orange text-2xl"></i>
            </div>
        </div>
    </div>

    {{-- Card 2: Total Pelanggan --}}
    <div class="bg-white rounded-lg shadow-card p-5 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-photo-gray text-sm uppercase font-semibold">Pelanggan</p>
                <h3 class="text-3xl font-bold text-photo-dark mt-2">{{ $totalPelanggan }}</h3>
                <p class="text-xs text-photo-gray mt-1">Pelanggan terdaftar</p>
            </div>
            <div class="bg-blue-50 p-3 rounded-full">
                <i class="fas fa-users text-blue-500 text-2xl"></i>
            </div>
        </div>
    </div>

    {{-- Card 3: Total Paket --}}
    <div class="bg-white rounded-lg shadow-card p-5 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-photo-gray text-sm uppercase font-semibold">Paket Aktif</p>
                <h3 class="text-3xl font-bold text-photo-dark mt-2">{{ $totalPaket }}</h3>
                <p class="text-xs text-photo-gray mt-1">Paket tersedia</p>
            </div>
            <div class="bg-green-50 p-3 rounded-full">
                <i class="fas fa-box text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>

    {{-- Card 4: Koleksi Gaun --}}
    <div class="bg-white rounded-lg shadow-card p-5 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-photo-gray text-sm uppercase font-semibold">Koleksi Gaun</p>
                <h3 class="text-3xl font-bold text-photo-dark mt-2">{{ $totalGaun }}</h3>
                <p class="text-xs text-photo-gray mt-1">Item inventaris</p>
            </div>
            <div class="bg-purple-50 p-3 rounded-full">
                <i class="fas fa-tshirt text-purple-500 text-2xl"></i>
            </div>
        </div>
    </div>

</div>

{{-- ============================ --}}
{{-- CARD STATISTIK PEMBAYARAN & TESTIMONI --}}
{{-- ============================ --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Pembayaran Menunggu Verifikasi --}}
    <div class="bg-white rounded-lg shadow-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display text-xl font-bold text-photo-dark">Pembayaran Menunggu Verifikasi</h3>
            <i class="fas fa-clock text-photo-orange text-xl"></i>
        </div>
        @if($pembayaranMenunggu > 0)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <div class="bg-yellow-400 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-xl">
                        {{ $pembayaranMenunggu }}
                    </div>
                    <div>
                        <p class="font-semibold text-photo-dark">Pembayaran perlu dicek</p>
                        <p class="text-sm text-photo-gray">Verifikasi bukti transfer dari pelanggan</p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                <p class="font-semibold text-photo-dark">Semua pembayaran udah diverifikasi</p>
                <p class="text-sm text-photo-gray">Tidak ada yang menunggu</p>
            </div>
        @endif
    </div>

    {{-- Testimoni Menunggu Moderasi --}}
    <div class="bg-white rounded-lg shadow-card p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-display text-xl font-bold text-photo-dark">Testimoni Menunggu Moderasi</h3>
            <i class="fas fa-comment-dots text-photo-orange text-xl"></i>
        </div>
        @if($testimoniMenunggu > 0)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center gap-3">
                    <div class="bg-yellow-400 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-xl">
                        {{ $testimoniMenunggu }}
                    </div>
                    <div>
                        <p class="font-semibold text-photo-dark">Testimoni perlu direview</p>
                        <p class="text-sm text-photo-gray">Approve atau tolak testimoni dari pelanggan</p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                <p class="font-semibold text-photo-dark">Semua testimoni udah dimoderasi</p>
                <p class="text-sm text-photo-gray">Tidak ada yang menunggu</p>
            </div>
        @endif
    </div>

</div>

{{-- ============================ --}}
{{-- INFO BUSINESS & QUICK ACTIONS --}}
{{-- ============================ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Sophia Bridal --}}
    <div class="lg:col-span-2 bg-white rounded-lg shadow-card p-6">
        <h3 class="font-display text-xl font-bold text-photo-dark mb-4">📍 Tentang Sophia Bridal</h3>
        <div class="space-y-3 text-photo-dark">
            <div class="flex items-start gap-3">
                <i class="fas fa-map-marker-alt text-photo-orange mt-1"></i>
                <div>
                    <p class="font-semibold">Alamat</p>
                    <p class="text-sm text-photo-gray">Jl. Setia Budi No. 89 B-C, Pesisir, Pekanbaru, Riau 28144</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <i class="fas fa-phone-alt text-photo-orange mt-1"></i>
                <div>
                    <p class="font-semibold">Kontak</p>
                    <p class="text-sm text-photo-gray">+62 812-8779-9710 (WhatsApp)</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <i class="fas fa-clock text-photo-orange mt-1"></i>
                <div>
                    <p class="font-semibold">Jam Operasional</p>
                    <p class="text-sm text-photo-gray">Setiap hari, 08.30 - 18.30 WIB</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <i class="fas fa-star text-photo-orange mt-1"></i>
                <div>
                    <p class="font-semibold">Rating</p>
                    <p class="text-sm text-photo-gray">⭐ 4.9/5 (127 reviews di Google Maps)</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-lg shadow-card p-6">
        <h3 class="font-display text-xl font-bold text-photo-dark mb-4">⚡ Quick Actions</h3>
        <div class="space-y-2">
            <a href="#" class="block w-full bg-photo-orange hover:bg-photo-orange-dark text-white text-center py-3 rounded-lg transition font-semibold">
                <i class="fas fa-plus mr-2"></i>Tambah Booking
            </a>
            <a href="#" class="block w-full bg-photo-cream hover:bg-photo-cream-dark text-photo-dark text-center py-3 rounded-lg transition font-semibold">
                <i class="fas fa-tshirt mr-2"></i>Tambah Gaun
            </a>
            <a href="#" class="block w-full bg-photo-cream hover:bg-photo-cream-dark text-photo-dark text-center py-3 rounded-lg transition font-semibold">
                <i class="fas fa-images mr-2"></i>Upload Foto Galeri
            </a>
            <a href="{{ route('home') }}" target="_blank" class="block w-full border border-photo-orange text-photo-orange hover:bg-photo-orange hover:text-white text-center py-3 rounded-lg transition font-semibold">
                <i class="fas fa-external-link-alt mr-2"></i>Lihat Website
            </a>
        </div>
    </div>

</div>

@endsection
