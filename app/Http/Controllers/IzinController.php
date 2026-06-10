<?php
// app/Http/Controllers/IzinController.php

namespace App\Http\Controllers;

use App\Models\Izin;
use App\Models\Jadwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class IzinController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // [ANGGOTA] Form ajukan izin — UC-06
    // GET /izin/buat
    // ─────────────────────────────────────────────────────────────────
    public function create()
    {
        $user = Auth::user();

        // Jadwal mendatang milik user (belum lewat, belum diizinkan)
        $jadwalMendatang = Jadwal::where('user_id', $user->id)
            ->whereDate('tanggal', '>=', today())
            ->whereDoesntHave('izin', fn($q) => $q->whereIn('status', ['menunggu', 'disetujui']))
            ->whereDoesntHave('absensi')
            ->orderBy('tanggal')
            ->get();

        // Izin terakhir milik user
        $izinTerakhir = Izin::where('user_id', $user->id)
            ->latest()
            ->first();

        return view('izin.create', compact('jadwalMendatang', 'izinTerakhir'));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ANGGOTA] Simpan pengajuan izin
    // POST /izin
    // ─────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'jadwal_id' => 'required|exists:jadwals,id',
            'alasan'    => 'required|string|min:10|max:1000',
            'bukti'     => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'jadwal_id.required' => 'Pilih jadwal piket yang akan diizinkan.',
            'alasan.required'    => 'Alasan izin wajib diisi.',
            'alasan.min'         => 'Alasan terlalu singkat, minimal 10 karakter.',
        ]);

        // Pastikan jadwal milik user ini
        $jadwal = Jadwal::where('id', $request->jadwal_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Cek sudah ada izin menunggu/disetujui untuk jadwal ini
        $sudahAda = Izin::where('jadwal_id', $jadwal->id)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($sudahAda) {
            return redirect()->route('izin.create')
                ->with('error', 'Kamu sudah mengajukan izin untuk jadwal piket ini.');
        }

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('izin/' . $user->id, 'public');
        }

        Izin::create([
            'user_id'   => $user->id,
            'jadwal_id' => $jadwal->id,
            'tanggal'   => $jadwal->tanggal,
            'alasan'    => $request->alasan,
            'bukti_path'=> $buktiPath,
            'status'    => 'menunggu',
        ]);

        return redirect()->route('izin.riwayat')
            ->with('success', 'Pengajuan izin berhasil dikirim. Tunggu validasi admin.');
    }

    // ─────────────────────────────────────────────────────────────────
    // [ANGGOTA] Riwayat izin sendiri
    // GET /izin/saya
    // ─────────────────────────────────────────────────────────────────
    public function riwayat()
    {
        $izin = Izin::where('user_id', Auth::id())
            ->with('jadwal')
            ->latest()
            ->paginate(10);

        return view('izin.riwayat', compact('izin'));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Daftar semua pengajuan izin — UC-10
    // GET /admin/izin
    // ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $status = $request->input('status', 'semua');

        $query = Izin::with(['user', 'jadwal'])->latest();

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $izin = $query->paginate(15);

        $countMenunggu = Izin::where('status', 'menunggu')->count();

        return view('izin.index', compact('izin', 'status', 'countMenunggu'));
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Setujui izin — UC-10
    // PATCH /admin/izin/{id}/setujui
    // ─────────────────────────────────────────────────────────────────
    public function approve(int $id)
    {
        $izin = Izin::findOrFail($id);

        $izin->update([
            'status'        => 'disetujui',
            'catatan_admin' => null,
        ]);

        return redirect()->route('admin.izin.index')
            ->with('success', "Izin {$izin->user->name} telah disetujui.");
    }

    // ─────────────────────────────────────────────────────────────────
    // [ADMIN] Tolak izin — UC-10
    // PATCH /admin/izin/{id}/tolak
    // ─────────────────────────────────────────────────────────────────
    public function reject(Request $request, int $id)
    {
        $izin = Izin::findOrFail($id);

        $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $izin->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.izin.index')
            ->with('success', "Izin {$izin->user->name} telah ditolak.");
    }
}