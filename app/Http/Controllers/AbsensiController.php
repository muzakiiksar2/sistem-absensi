<?php
// app/Http/Controllers/AbsensiController.php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\User;
use App\Models\Izin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // [ANGGOTA] Form absen piket — UC-02
    // GET /absensi/piket
    // ─────────────────────────────────────────────────────────────────
    public function create()
    {
        $user = Auth::user();

        // Cek jadwal piket hari ini untuk user ini
        $jadwalHariIni = Jadwal::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->first();

        // Cek sudah absen hari ini belum
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->first();

        $sudahAbsen = (bool) $absensiHariIni;

        return view('absensi.create', compact(
            'jadwalHariIni',
            'absensiHariIni',
            'sudahAbsen',
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ANGGOTA] Simpan absensi — UC-02 store
    // POST /absensi/piket
    // ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $user = Auth::user();

        // Cek jadwal
        $jadwal = Jadwal::where('user_id', $user->id)
            ->whereDate('tanggal', today())
            ->firstOrFail();

        // Cek sudah absen
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->exists();

        if ($sudahAbsen) {
            return redirect()->route('absensi.create')
                ->with('error', 'Kamu sudah melakukan absensi hari ini.');
        }

        // Validasi — foto wajib (Alternative Flow: AF-1)
        $request->validate([
            'foto'    => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'catatan' => 'nullable|string|max:255',
        ], [
            'foto.required' => 'Foto kehadiran wajib dilampirkan.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format file tidak valid. Gunakan JPG atau PNG.',
            'foto.max'      => 'Ukuran foto maksimal 5 MB.',
        ]);

        // Simpan foto
        $fotoPath = $request->file('foto')->store('absensi/' . $user->id, 'public');

        // Simpan absensi
        Absensi::create([
            'user_id'   => $user->id,
            'jadwal_id' => $jadwal->id,
            'foto_path' => $fotoPath,
            'catatan'   => $request->catatan,
            'tanggal'   => today(),
            'status'    => 'hadir',
        ]);

        return redirect()->route('absensi.riwayat')
            ->with('success', 'Absensi berhasil dicatat! Status kamu: Hadir.');
    }

    // ─────────────────────────────────────────────────────────────────
    // [ANGGOTA] Riwayat kehadiran sendiri — UC-05
    // GET /absensi/riwayat
    // ─────────────────────────────────────────────────────────────────
    public function riwayat()
    {
        $user = Auth::user();

        // Gabungkan absensi + izin jadi satu riwayat
        $absensi = Absensi::where('user_id', $user->id)
            ->orderByDesc('tanggal')
            ->paginate(15);

        // Rekap keseluruhan
        $rekap = [
            'hadir' => Absensi::where('user_id', $user->id)->where('status', 'hadir')->count(),
            'izin'  => Izin::where('user_id', $user->id)->where('status', 'disetujui')->count(),
            'alpha' => $this->hitungAlpha($user->id),
        ];

        return view('absensi.riwayat', [
            'riwayat' => $absensi,
            'rekap'   => $rekap,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Rekap absensi semua anggota — UC-08
    // GET /admin/absensi
    // ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        // Ambil semua user (anggota), hitung rekap per user
        $rekap = User::where('role', 'user')
            ->get()
            ->map(function ($user) use ($bulan, $tahun) {
                $hadir = Absensi::where('user_id', $user->id)
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->where('status', 'hadir')
                    ->count();

                $izin = Izin::where('user_id', $user->id)
                    ->where('status', 'disetujui')
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->count();

                $totalJadwal = Jadwal::where('user_id', $user->id)
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun)
                    ->count();

                $alpha = max(0, $totalJadwal - $hadir - $izin);

                $user->total_hadir = $hadir;
                $user->total_izin  = $izin;
                $user->total_alpha = $alpha;

                return $user;
            });

        // Summary total semua anggota
        $totalHadir = $rekap->sum('total_hadir');
        $totalIzin  = $rekap->sum('total_izin');
        $totalAlpha = $rekap->sum('total_alpha');
        $totalSemua = $totalHadir + $totalIzin + $totalAlpha;

        $summary = [
            'hadir'  => $totalHadir,
            'izin'   => $totalIzin,
            'alpha'  => $totalAlpha,
            'persen' => $totalSemua > 0 ? round(($totalHadir / $totalSemua) * 100) : 0,
        ];

        return view('absensi.index', compact('rekap', 'summary'));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Detail absensi satu anggota
    // GET /admin/absensi/anggota/{userId}
    // ─────────────────────────────────────────────────────────────────
    public function showAnggota(int $userId)
    {
        $anggota = User::findOrFail($userId);

        $riwayat = Absensi::where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->paginate(20);

        $rekap = [
            'hadir' => Absensi::where('user_id', $userId)->where('status', 'hadir')->count(),
            'izin'  => Izin::where('user_id', $userId)->where('status', 'disetujui')->count(),
            'alpha' => $this->hitungAlpha($userId),
        ];

        return view('absensi.riwayat', compact('anggota', 'riwayat', 'rekap'));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Export rekap ke CSV sederhana
    // GET /admin/absensi/export
    // ─────────────────────────────────────────────────────────────────
    public function export(Request $request)
    {
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        $users = User::where('role', 'user')->get();

        $namaBulan = Carbon::createFromDate(null, (int)$bulan, 1)->translatedFormat('F');
        $filename  = "rekap-absensi-{$namaBulan}-{$tahun}.csv";

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($users, $bulan, $tahun) {
            $handle = fopen('php://output', 'w');

            // Header CSV
            fputcsv($handle, ['Nama', 'NIM', 'Hadir', 'Izin', 'Alpha', 'Total Jadwal', '% Kehadiran']);

            foreach ($users as $user) {
                $hadir = Absensi::where('user_id', $user->id)
                    ->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)
                    ->where('status', 'hadir')->count();
                $izin = Izin::where('user_id', $user->id)
                    ->where('status', 'disetujui')
                    ->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->count();
                $total = Jadwal::where('user_id', $user->id)
                    ->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun)->count();
                $alpha  = max(0, $total - $hadir - $izin);
                $persen = $total > 0 ? round(($hadir / $total) * 100) . '%' : '0%';

                fputcsv($handle, [$user->name, $user->nim ?? '-', $hadir, $izin, $alpha, $total, $persen]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ─────────────────────────────────────────────────────────────────
    // HELPER
    // ─────────────────────────────────────────────────────────────────
    private function hitungAlpha(int $userId): int
    {
        $totalJadwal = Jadwal::where('user_id', $userId)
            ->whereDate('tanggal', '<=', today())
            ->count();
        $hadir = Absensi::where('user_id', $userId)->where('status', 'hadir')->count();
        $izin  = Izin::where('user_id', $userId)->where('status', 'disetujui')->count();

        return max(0, $totalJadwal - $hadir - $izin);
    }
}