<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // 1. UNTUK HALAMAN UTAMA (Dashboard dengan Lingkaran Persentase)
    public function index()
    {
        // Ambil data terbaru biar angka 0% langsung berubah jadi data asli
        $data = SensorLog::latest()->first();

        return view('dashboard', [
            'moisture'    => $data->moisture ?? 0,
            'mode'        => $data->mode ?? 'otomatis',
            'pump_status' => $data->pump_status ?? 0
        ]);
    }

    // 2. UNTUK HALAMAN GRAFIK (Riwayat 24 Jam)
    public function riwayat()
    {
        $waktuMulai = Carbon::now()->subHours(24);

        $grafikData = SensorLog::where('created_at', '>=', $waktuMulai)
                               ->orderBy('created_at', 'asc')
                               ->get();

        return view('riwayat', compact('grafikData'));
    }
}
