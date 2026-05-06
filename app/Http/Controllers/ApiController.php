<?php

namespace App\Http\Controllers;

use App\Models\DeviceSetting;
use App\Models\SensorLog;
use App\Models\WateringLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ApiController extends Controller
{


    public function updateSensor(Request $request)
    {
        $moisture = $request->moisture;
        $is_watering = $request->is_watering;

        // Ambil data riwayat terakhir
        $lastLog = SensorLog::orderBy('created_at', 'desc')->first();

        $shouldLog = false;
        $triggerType = '';

        if (!$lastLog) {
            $shouldLog = true;
            $triggerType = 'event';
        } else {
            // HITUNG SELISIH (PENTING!)
            $selisihMoisture = abs($moisture - $lastLog->moisture);

            // ATURAN 1: Pompa berubah status (Nyala ke Mati atau sebaliknya)
            if ($lastLog->pump_status != $is_watering) {
                $shouldLog = true;
                $triggerType = 'event_pump';
            }
            // ATURAN 2: Angka kelembapan berubah drastis (Naik/Turun minimal 5%)
            else if ($selisihMoisture >= 5) {
                $shouldLog = true;
                $triggerType = 'event_moisture';
            }
            // ATURAN 3: Rutinitas tiap 1 jam agar grafik riwayat tidak kosong
            else if (Carbon::now()->diffInMinutes($lastLog->created_at) >= 60) {
                $shouldLog = true;
                $triggerType = 'time';
            }
        }

        if ($shouldLog) {
            SensorLog::create([
                'moisture' => $moisture,
                'pump_status' => $is_watering,
                'trigger_type' => $triggerType
            ]);
        }

        return response()->json(['message' => 'Data diterima dengan sukses']);
    }

    // 2. Fungsi untuk NodeMCU nanya status "Saya harus nyiram gak bos?" (GET)
    public function checkStatus()
    {
        // Cari settingan alat, kalau belum ada di database, otomatis bikinin 1 baris
        $setting = DeviceSetting::firstOrCreate(
            ['id' => 1], // Cari ID 1
            [
                'mode' => 'otomatis',
                'pump_status' => false,
                'moisture_threshold' => 80
            ]
        );

        // Balas pertanyaan NodeMCU dengan data dari database
        return response()->json([
            'mode' => $setting->mode,
            'pump_status' => $setting->pump_status,
            'moisture_threshold' => $setting->moisture_threshold
        ]);
    }
    // 3. Fungsi untuk Web Dashboard ngambil data real-time (GET)
    public function getWebData()
    {
        // Ambil kelembapan terakhir dari log sensor
        $log = \App\Models\SensorLog::latest()->first();

        // Ambil settingan mode & pompa yang aktif sekarang dari tabel sebelah
        $setting = \App\Models\DeviceSetting::first();

        return response()->json([
            'moisture' => $log->moisture ?? 0,
            'mode' => $setting->mode ?? 'otomatis', // Ambil dari DeviceSetting!
            'pump_status' => $setting->pump_status ?? 0, // Ambil dari DeviceSetting!
        ]);
    }
    // 4. Fungsi untuk mengubah Mode (Otomatis/Manual)
    public function setMode(Request $request)
    {
        $setting = DeviceSetting::first();
        $setting->mode = $request->input('mode'); // Terima 'otomatis' atau 'manual' dari Javascript
        $setting->save();

        return response()->json(['message' => 'Mode berhasil diubah!']);
    }

    // 5. Fungsi untuk Menyalakan/Mematikan Pompa
    public function setPump(Request $request)
    {
        $setting = DeviceSetting::first();

        // Pompa cuma bisa dikontrol kalau modenya manual
        if ($setting->mode == 'manual') {
            $setting->pump_status = $request->input('pump_status'); // Terima true/false
            $setting->save();
            return response()->json(['message' => 'Status pompa diubah!']);
        }

        return response()->json(['message' => 'Ditolak: Sedang mode otomatis'], 403);
    }
}
