{{-- resources/views/dashboard/user.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard — KBMDSI Absensi')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')

{{-- ── Welcome Banner ── --}}
<div class="relative overflow-hidden rounded-2xl mb-6"
     style="background: linear-gradient(135deg, #085240 0%, #026D78 50%, #09637E 100%);">
    <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full bg-white/5 pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-8 w-56 h-56 rounded-full bg-white/5 pointer-events-none"></div>
    <div class="relative z-10 flex items-end justify-between flex-wrap gap-4 px-8 py-7">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.15em] uppercase text-lime/80 mb-2">
                <i class="fas fa-leaf mr-1.5"></i>KBMDSI · Sistem Absensi Piket
            </p>
            <h1 class="text-2xl font-light text-white mb-1 leading-snug"
                style="font-family:'Fraunces',serif;">
                Selamat Datang,
                <em class="italic font-normal text-sky-300">{{ Auth::user()->name }}</em>
            </h1>
            <p class="text-[13px] text-white/50 font-light">Catat kehadiranmu dan pantau riwayat absensi</p>
        </div>
        <div class="bg-white/[0.08] border border-white/[0.12] rounded-xl px-5 py-3 text-right">
            <p class="text-[10px] text-white/35 tracking-widest uppercase font-light mb-1">Hari ini</p>
            <p class="text-sm font-semibold text-white">{{ now()->translatedFormat('l') }}</p>
            <p class="text-[12px] text-white/60 font-light">{{ now()->translatedFormat('d F Y') }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- ── Kolom Kiri ── --}}
    <div class="lg:col-span-1 space-y-4">

        {{-- Status hari ini --}}
        <div class="bg-white rounded-xl border border-line p-5">
            <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-3">Status Hari Ini</p>

            @if($absensiHariIni)
            <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-[13px] font-semibold text-emerald-800">Sudah Absen</p>
                    <p class="text-[11px] text-emerald-600 font-light mt-0.5">
                        {{ $absensiHariIni->created_at->format('H:i') }} WIB
                    </p>
                </div>
            </div>

            @elseif($jadwalHariIni)
            <div class="flex items-center gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200 mb-3">
                <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                    <i class="fas fa-clock text-amber-500 text-xl"></i>
                </div>
                <div>
                    <p class="text-[13px] font-semibold text-amber-800">Belum Absen</p>
                    <p class="text-[11px] text-amber-600 font-light mt-0.5">Kamu ada jadwal piket hari ini</p>
                </div>
            </div>
            <a href="{{ route('absensi.create') }}"
               class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl
                      bg-forest text-white text-[13px] font-semibold no-underline
                      hover:bg-forest-dark transition shadow-sm">
                <i class="fas fa-camera"></i> Absen Sekarang
            </a>

            @else
            <div class="flex items-center gap-3 p-4 rounded-xl bg-surface border border-line">
                <div class="w-12 h-12 rounded-full bg-line flex items-center justify-center shrink-0">
                    <i class="fas fa-calendar-times text-ink-faint text-xl"></i>
                </div>
                <div>
                    <p class="text-[13px] font-semibold text-ink">Tidak Ada Jadwal</p>
                    <p class="text-[11px] text-ink-faint font-light mt-0.5">Tidak ada piket hari ini</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Rekap bulan ini --}}
        <div class="bg-white rounded-xl border border-line p-5">
            <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-3">Rekap Bulan Ini</p>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[13px] text-ink-muted">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span> Hadir
                    </div>
                    <span class="text-[13px] font-bold text-ink">{{ $rekapBulanIni['hadir'] }}x</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[13px] text-ink-muted">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-400 shrink-0"></span> Izin
                    </div>
                    <span class="text-[13px] font-bold text-ink">{{ $rekapBulanIni['izin'] }}x</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[13px] text-ink-muted">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400 shrink-0"></span> Alpha
                    </div>
                    <span class="text-[13px] font-bold text-ink">{{ $rekapBulanIni['alpha'] }}x</span>
                </div>
                <div class="pt-2 border-t border-line flex items-center justify-between">
                    <span class="text-[12px] font-medium text-ink-muted">Total Piket</span>
                    <span class="text-[13px] font-bold text-forest">{{ $rekapBulanIni['total'] }}x</span>
                </div>
            </div>
        </div>

        {{-- Aksi cepat --}}
        <div class="bg-white rounded-xl border border-line p-5">
            <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-3">Aksi Cepat</p>
            <div class="space-y-2">
                <a href="{{ route('absensi.create') }}"
                   class="flex items-center gap-3 p-3 rounded-lg border border-line hover:border-forest/30 hover:bg-forest/5 transition no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-forest/10 flex items-center justify-center group-hover:bg-forest/20 transition">
                        <i class="fas fa-camera text-forest text-sm"></i>
                    </div>
                    <span class="text-[13px] font-medium text-ink">Absen Piket</span>
                    <i class="fas fa-chevron-right text-[10px] text-ink-faint ml-auto"></i>
                </a>
                <a href="{{ route('izin.create') }}"
                   class="flex items-center gap-3 p-3 rounded-lg border border-line hover:border-teal/30 hover:bg-teal/5 transition no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-teal/10 flex items-center justify-center group-hover:bg-teal/20 transition">
                        <i class="fas fa-file-alt text-teal text-sm"></i>
                    </div>
                    <span class="text-[13px] font-medium text-ink">Ajukan Izin</span>
                    <i class="fas fa-chevron-right text-[10px] text-ink-faint ml-auto"></i>
                </a>
                <a href="{{ route('izin.riwayat') }}"
                   class="flex items-center gap-3 p-3 rounded-lg border border-line hover:border-ocean/30 hover:bg-ocean/5 transition no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-ocean/10 flex items-center justify-center group-hover:bg-ocean/20 transition">
                        <i class="fas fa-folder-open text-ocean text-sm"></i>
                    </div>
                    <span class="text-[13px] font-medium text-ink">Riwayat Izin</span>
                    <i class="fas fa-chevron-right text-[10px] text-ink-faint ml-auto"></i>
                </a>
                <a href="{{ route('jadwal.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg border border-line hover:border-ocean/30 hover:bg-ocean/5 transition no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-ocean/10 flex items-center justify-center group-hover:bg-ocean/20 transition">
                        <i class="fas fa-calendar-week text-ocean text-sm"></i>
                    </div>
                    <span class="text-[13px] font-medium text-ink">Lihat Jadwal</span>
                    <i class="fas fa-chevron-right text-[10px] text-ink-faint ml-auto"></i>
                </a>
                <a href="{{ route('absensi.riwayat') }}"
                   class="flex items-center gap-3 p-3 rounded-lg border border-line hover:border-mist/50 hover:bg-mist/10 transition no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-mist/20 flex items-center justify-center group-hover:bg-mist/30 transition">
                        <i class="fas fa-history text-teal text-sm"></i>
                    </div>
                    <span class="text-[13px] font-medium text-ink">Riwayat Kehadiran</span>
                    <i class="fas fa-chevron-right text-[10px] text-ink-faint ml-auto"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- ── Kolom Kanan ── --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Jadwal mendatang --}}
        <div class="bg-white rounded-xl border border-line p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                    <i class="fas fa-calendar-week text-teal mr-2"></i>Jadwal Piketku
                </h3>
                <a href="{{ route('jadwal.index') }}"
                   class="text-[11px] text-teal hover:text-forest font-medium no-underline transition">
                    Lihat semua →
                </a>
            </div>
            <div class="space-y-2">
                @forelse($jadwalMendatang as $jadwal)
                <div class="flex items-center gap-4 p-3 rounded-xl
                            {{ $jadwal->tanggal->isToday() ? 'bg-forest/5 border border-forest/20' : 'bg-surface border border-line/60' }}">
                    <div class="text-center w-14 shrink-0">
                        <p class="text-[10px] font-semibold uppercase text-ink-faint">{{ $jadwal->tanggal->format('M') }}</p>
                        <p class="text-xl font-bold leading-none {{ $jadwal->tanggal->isToday() ? 'text-forest' : 'text-ink' }}"
                           style="font-family:'Fraunces',serif;">{{ $jadwal->tanggal->format('d') }}</p>
                        <p class="text-[9px] text-ink-faint uppercase">{{ $jadwal->tanggal->shortDayName }}</p>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium text-ink">Piket Sekretariat KBMDSI</p>
                        <p class="text-[11px] text-ink-faint font-light">Sesi: {{ $jadwal->sesi ?? 'Pagi' }}</p>
                    </div>
                    @if($jadwal->tanggal->isToday())
                        @if($absensiHariIni)
                        <span class="badge-hadir text-[11px] px-2.5 py-1 rounded-full font-medium shrink-0">
                            <i class="fas fa-check mr-1"></i>Hadir
                        </span>
                        @else
                        <a href="{{ route('absensi.create') }}"
                           class="shrink-0 px-3 py-1.5 bg-forest text-white text-[11px] font-semibold rounded-lg no-underline hover:bg-forest-dark transition">
                            Absen
                        </a>
                        @endif
                    @else
                    <span class="text-[11px] text-ink-faint shrink-0">{{ $jadwal->tanggal->diffForHumans() }}</span>
                    @endif
                </div>
                @empty
                <div class="text-center py-8 text-ink-faint">
                    <i class="fas fa-calendar-check text-3xl mb-2 opacity-30 block text-forest"></i>
                    <p class="text-[13px]">Tidak ada jadwal piket mendatang</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Riwayat terbaru --}}
        <div class="bg-white rounded-xl border border-line p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                    <i class="fas fa-history text-ocean mr-2"></i>Riwayat Absensi Terbaru
                </h3>
                <a href="{{ route('absensi.riwayat') }}"
                   class="text-[11px] text-teal hover:text-forest font-medium no-underline transition">
                    Lihat semua →
                </a>
            </div>
            <div class="space-y-2">
                @forelse($riwayatTerbaru as $absen)
                <div class="flex items-center gap-4 p-3 rounded-xl bg-surface border border-line/60">
                    <div class="text-center w-14 shrink-0">
                        <p class="text-[10px] font-semibold uppercase text-ink-faint">{{ $absen->created_at->format('M') }}</p>
                        <p class="text-xl font-bold leading-none text-ink" style="font-family:'Fraunces',serif;">
                            {{ $absen->created_at->format('d') }}
                        </p>
                        <p class="text-[9px] text-ink-faint uppercase">{{ $absen->created_at->shortDayName }}</p>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium text-ink">Piket Sekretariat KBMDSI</p>
                        <p class="text-[11px] text-ink-faint font-light">
                            <i class="fas fa-clock mr-1 opacity-60"></i>{{ $absen->created_at->format('H:i') }} WIB
                        </p>
                    </div>
                    @if($absen->foto_path)
                    <a href="{{ Storage::url($absen->foto_path) }}" target="_blank"
                       class="shrink-0 w-10 h-10 rounded-lg overflow-hidden border-2 border-line hover:border-teal transition">
                        <img src="{{ Storage::url($absen->foto_path) }}" class="w-full h-full object-cover" alt="Foto absen">
                    </a>
                    @endif
                    <span class="badge-hadir text-[11px] px-2.5 py-1 rounded-full font-medium shrink-0">
                        <i class="fas fa-check mr-1"></i>Hadir
                    </span>
                </div>
                @empty
                <div class="text-center py-8 text-ink-faint">
                    <i class="fas fa-clipboard-list text-3xl mb-2 opacity-30 block text-ocean"></i>
                    <p class="text-[13px]">Belum ada riwayat absensi</p>
                    <a href="{{ route('absensi.create') }}"
                       class="inline-flex items-center gap-2 mt-3 px-4 py-2 bg-forest text-white text-[12px] font-semibold rounded-xl no-underline hover:bg-forest-dark transition">
                        <i class="fas fa-camera"></i> Absen Sekarang
                    </a>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection