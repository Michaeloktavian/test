<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Galeri;
use App\Models\KoleksiGaun;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Testimoni;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin dengan statistik
     */
    public function index()
    {
        // Statistik utama
        $totalBooking = Booking::count();
        $totalPelanggan = Pelanggan::count();
        $totalPaket = Paket::count();
        $totalGaun = KoleksiGaun::count();

        // Notifikasi yang perlu admin perhatian
        $pembayaranMenunggu = Pembayaran::where('status_verifikasi', 'menunggu')->count();
        $testimoniMenunggu = Testimoni::where('status', 'menunggu_moderasi')->count();

        return view('admin.dashboard', compact(
            'totalBooking',
            'totalPelanggan',
            'totalPaket',
            'totalGaun',
            'pembayaranMenunggu',
            'testimoniMenunggu',
        ));
    }
}
