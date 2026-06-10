<?php
// app/Http/Controllers/JadwalController.php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // [SEMUA] Lihat jadwal piket — UC-07 / UC-09
    // GET /jadwal
    // ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        // Offset minggu (0 = minggu ini, -1 = minggu lalu, +1 = minggu depan)
        $offsetMinggu = (int) $request->input('minggu', 0);

        $startOfWeek = Carbon::now()->startOfWeek()->addWeeks($offsetMinggu);
        $endOfWeek   = Carbon::now()->endOfWeek()->addWeeks($offsetMinggu);

        // Semua hari dalam minggu ini (Senin–Minggu)
        $daysOfWeek = collect(CarbonPeriod::create($startOfWeek, $endOfWeek));

        // Semua jadwal minggu ini
        $jadwalMingguIni = Jadwal::with(['user', 'absensi', 'izin'])
            ->whereBetween('tanggal', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->get();

        // Group by tanggal agar mudah ditampilkan di kalender
        $jadwalPerHari = $jadwalMingguIni->groupBy(fn($j) => Carbon::parse($j->tanggal)->format('Y-m-d'));

        // Jadwal mendatang (list bawah kalender)
        $query = Jadwal::with(['user', 'absensi'])
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal');

        // Anggota hanya lihat jadwal miliknya
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $jadwalMendatang = $query->take(20)->get();

        // Daftar anggota untuk dropdown tambah jadwal (admin)
        $anggota = Auth::user()->isAdmin()
            ? User::where('role', 'user')->orderBy('name')->get()
            : collect();

        return view('jadwal.index', compact(
            'daysOfWeek',
            'startOfWeek',
            'endOfWeek',
            'jadwalPerHari',
            'jadwalMendatang',
            'anggota',
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Simpan jadwal baru — UC-09
    // POST /admin/jadwal
    // ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'sesi'    => 'required|in:Pagi,Siang,Sore',
        ], [
            'user_id.required' => 'Pilih anggota.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'sesi.required'    => 'Pilih sesi piket.',
        ]);

        // Cek sudah ada jadwal di tanggal+sesi yang sama untuk anggota ini
        $sudahAda = Jadwal::where('user_id', $request->user_id)
            ->where('tanggal', $request->tanggal)
            ->where('sesi', $request->sesi)
            ->exists();

        if ($sudahAda) {
            return redirect()->route('jadwal.index')
                ->with('error', 'Anggota ini sudah memiliki jadwal piket di tanggal dan sesi tersebut.');
        }

        Jadwal::create([
            'user_id' => $request->user_id,
            'tanggal' => $request->tanggal,
            'sesi'    => $request->sesi,
        ]);

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Hapus jadwal — UC-09
    // DELETE /admin/jadwal/{id}
    // ─────────────────────────────────────────────────────────────────
    public function destroy(int $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        // Jangan hapus jika sudah ada absensi
        if ($jadwal->absensi) {
            return redirect()->route('jadwal.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah ada absensi.');
        }

        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal piket berhasil dihapus.');
    }
}