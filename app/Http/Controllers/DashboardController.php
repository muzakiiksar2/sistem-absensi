<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Izin;
use App\Models\Jadwal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->anggotaDashboard($user);
    }

    // ─────────────────────────────────────────────
    // ADMIN
    // ─────────────────────────────────────────────
    private function adminDashboard()
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // Stat cards
        $stats = [
            'total_anggota'      => User::where('role', 'user')->count(),
            'hadir_hari_ini'     => Absensi::whereDate('created_at', today())->count(),
            'izin_menunggu'      => Izin::where('status', 'menunggu')->count(),
            'kehadiran_bulan_ini'=> $this->persenKehadiranBulanIni($bulanIni, $tahunIni),
        ];

        // Jadwal hari ini + relasi absensi & izin
        $jadwalHariIni = Jadwal::with(['user', 'absensi', 'izin'])
            ->whereDate('tanggal', today())
            ->get();

        // Izin terbaru (5)
        $izinTerbaru = Izin::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Data chart kehadiran per bulan (12 bulan)
        $chartData = $this->chartDataBulanan($tahunIni);

        return view('dashboard.admin', compact(
            'stats',
            'jadwalHariIni',
            'izinTerbaru',
            'chartData',
        ));
    }

    // ─────────────────────────────────────────────
    // ANGGOTA
    // ─────────────────────────────────────────────
    private function anggotaDashboard(User $user)
    {
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        // Apakah ada jadwal piket hari ini
        $jadwalHariIni = Jadwal::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        // Sudah absen hari ini?
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->first();

        $sudahAbsen = (bool) $absensiHariIni;

        // Rekap bulan ini
        $rekapBulanIni = $this->rekapAnggotaBulan($user->id, $bulanIni, $tahunIni);

        // Jadwal mendatang (7 hari ke depan)
        $jadwalMendatang = Jadwal::where('user_id', $user->id)
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->take(5)
            ->get();

        // Riwayat absensi terbaru (5)
        $riwayatTerbaru = Absensi::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.user', compact(
            'jadwalHariIni',
            'absensiHariIni',
            'sudahAbsen',
            'rekapBulanIni',
            'jadwalMendatang',
            'riwayatTerbaru',
        ));
    }

    // ─────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────
    private function persenKehadiranBulanIni(int $bulan, int $tahun): int
    {
        $totalJadwal = Jadwal::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->count();

        if ($totalJadwal === 0) return 0;

        $totalHadir = Absensi::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        return (int) round(($totalHadir / $totalJadwal) * 100);
    }

    private function rekapAnggotaBulan(int $userId, int $bulan, int $tahun): array
    {
        $jadwal = Jadwal::where('user_id', $userId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get();

        $total  = $jadwal->count();
        $hadir  = Absensi::where('user_id', $userId)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();
        $izin   = Izin::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->count();
        $alpha  = max(0, $total - $hadir - $izin);

        return compact('total', 'hadir', 'izin', 'alpha');
    }

    private function chartDataBulanan(int $tahun): array
    {
        $hadir = [];
        $izin  = [];
        $alpha = [];

        for ($m = 1; $m <= 12; $m++) {
            $totalJadwal = Jadwal::whereMonth('tanggal', $m)->whereYear('tanggal', $tahun)->count();
            $h = Absensi::whereMonth('created_at', $m)->whereYear('created_at', $tahun)->count();
            $i = Izin::where('status', 'disetujui')->whereMonth('tanggal', $m)->whereYear('tanggal', $tahun)->count();
            $a = max(0, $totalJadwal - $h - $i);

            $hadir[] = $h;
            $izin[]  = $i;
            $alpha[] = $a;
        }

        return compact('hadir', 'izin', 'alpha');
    }
}