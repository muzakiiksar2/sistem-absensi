{{-- resources/views/dashboard/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard — KBMDSI Absensi')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@section('content')

{{-- ── Welcome Banner ── --}}
<div class="relative overflow-hidden rounded-2xl mb-6 anim-fade-up"
     style="background: linear-gradient(135deg, #085240 0%, #026D78 50%, #09637E 100%);">
    {{-- Decorative blobs --}}
    <div class="absolute -top-10 -right-10 w-48 h-48 rounded-full bg-lime/10 pointer-events-none"></div>
    <div class="absolute -bottom-16 -left-8 w-56 h-56 rounded-full bg-sky/10 pointer-events-none"></div>
    <div class="absolute top-4 right-1/3 w-2 h-2 rounded-full bg-mist/40"></div>
    <div class="absolute bottom-6 right-1/4 w-3 h-3 rounded-full bg-lime/30"></div>

    <div class="relative z-10 flex items-end justify-between flex-wrap gap-4 px-8 py-7">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.15em] uppercase text-lime/80 mb-2">
                <i class="fas fa-leaf mr-1.5"></i>KBMDSI · Sistem Absensi Piket
            </p>
            <h1 class="text-2xl font-light text-white mb-1 leading-snug"
                style="font-family:'Fraunces',serif;">
                Selamat Datang,
                <em class="italic font-normal text-sky">{{ Auth::user()->name }}</em>
            </h1>
            <p class="text-[13px] text-white/45 font-light">
                {{ Auth::user()->isAdmin() ? 'Panel Admin — Kelola absensi dan jadwal piket' : 'Catat kehadiranmu dan pantau riwayat absensi' }}
            </p>
        </div>
        <div class="bg-white/[0.08] border border-white/[0.12] rounded-xl px-5 py-3 text-right backdrop-blur-sm">
            <p class="text-[10px] text-white/35 tracking-widest uppercase font-light mb-1">Hari ini</p>
            <p class="text-sm font-semibold text-white">{{ now()->translatedFormat('l') }}</p>
            <p class="text-[12px] text-white/60 font-light">{{ now()->translatedFormat('d F Y') }}</p>
        </div>
    </div>
</div>

@if(Auth::user()->isAdmin())
{{-- ════════════ ADMIN DASHBOARD ════════════ --}}

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 anim-fade-up" style="animation-delay:.05s">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-forest/10 flex items-center justify-center">
                <i class="fas fa-users text-forest text-sm"></i>
            </div>
            <span class="text-[10px] font-medium text-lime bg-lime/10 px-2 py-0.5 rounded-full">Total</span>
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">{{ $stats['total_anggota'] ?? 0 }}</p>
        <p class="text-[12px] text-ink-faint font-light">Total Anggota</p>
    </div>

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 anim-fade-up" style="animation-delay:.1s">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-teal/10 flex items-center justify-center">
                <i class="fas fa-calendar-check text-teal text-sm"></i>
            </div>
            <span class="text-[10px] font-medium text-teal bg-teal/10 px-2 py-0.5 rounded-full">Hari ini</span>
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">{{ $stats['hadir_hari_ini'] ?? 0 }}</p>
        <p class="text-[12px] text-ink-faint font-light">Hadir Hari Ini</p>
    </div>

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 anim-fade-up" style="animation-delay:.15s">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                <i class="fas fa-hourglass-half text-amber-500 text-sm"></i>
            </div>
            @php $pendingIzin = $stats['izin_menunggu'] ?? 0; @endphp
            @if($pendingIzin > 0)
            <span class="text-[10px] font-medium text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full animate-pulse">Perlu aksi</span>
            @endif
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">{{ $pendingIzin }}</p>
        <p class="text-[12px] text-ink-faint font-light">Izin Menunggu</p>
    </div>

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 anim-fade-up" style="animation-delay:.2s">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-ocean/10 flex items-center justify-center">
                <i class="fas fa-chart-line text-ocean text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">{{ $stats['kehadiran_bulan_ini'] ?? 0 }}%</p>
        <p class="text-[12px] text-ink-faint font-light">Kehadiran Bulan Ini</p>
    </div>

</div>

{{-- Charts + Recent --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

    {{-- Grafik kehadiran bulanan --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-line p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-[10px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-0.5">Statistik</p>
                <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                    Kehadiran Bulanan
                </h3>
            </div>
            <div class="flex items-center gap-3 text-[11px] text-ink-faint">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-forest inline-block"></span>Hadir</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-mist inline-block"></span>Izin</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-300 inline-block"></span>Alpha</span>
            </div>
        </div>
        <canvas id="attendanceChart" height="90"></canvas>
    </div>

    {{-- Izin terbaru --}}
    <div class="bg-white rounded-xl border border-line p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[14px] font-semibold text-ink" style="font-family:'Fraunces',serif;">Izin Terbaru</h3>
            <a href="{{ route('izin.index') }}" class="text-[11px] text-teal hover:text-forest font-medium no-underline transition">
                Lihat semua →
            </a>
        </div>
        <div class="space-y-3">
            @forelse($izinTerbaru ?? [] as $izin)
            <div class="flex items-start gap-3 p-3 rounded-lg bg-surface border border-line/60">
                <div class="w-7 h-7 rounded-full bg-teal/15 flex items-center justify-center shrink-0 mt-0.5">
                    <span class="text-[11px] font-bold text-teal">{{ strtoupper(substr($izin->user->name, 0, 1)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[12px] font-medium text-ink truncate">{{ $izin->user->name }}</p>
                    <p class="text-[11px] text-ink-faint truncate">{{ Str::limit($izin->alasan, 30) }}</p>
                </div>
                <span class="badge-{{ strtolower($izin->status) }} text-[10px] px-2 py-0.5 rounded-full font-medium shrink-0">
                    {{ ucfirst($izin->status) }}
                </span>
            </div>
            @empty
            <div class="text-center py-6 text-ink-faint">
                <i class="fas fa-inbox text-2xl mb-2 opacity-40"></i>
                <p class="text-[12px]">Belum ada pengajuan izin</p>
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- Jadwal piket hari ini (admin) --}}
<div class="bg-white rounded-xl border border-line p-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-[10px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-0.5">Hari ini</p>
            <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                Jadwal Piket — {{ now()->translatedFormat('l, d F Y') }}
            </h3>
        </div>
        <a href="{{ route('jadwal.index') }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-forest text-white text-[12px] font-medium no-underline hover:bg-forest-dark transition">
            <i class="fas fa-calendar-plus text-[10px]"></i> Kelola Jadwal
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-[13px]">
            <thead>
                <tr class="border-b border-line">
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Anggota</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">NIM</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Sesi</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Foto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($jadwalHariIni ?? [] as $jadwal)
                <tr class="hover:bg-surface/60 transition">
                    <td class="px-4 py-3 font-medium text-ink">{{ $jadwal->user->name }}</td>
                    <td class="px-4 py-3 text-ink-muted font-light">{{ $jadwal->user->nim ?? '-' }}</td>
                    <td class="px-4 py-3 text-ink-muted">{{ $jadwal->sesi ?? 'Pagi' }}</td>
                    <td class="px-4 py-3">
                        @if($jadwal->absensi)
                            <span class="badge-hadir text-[11px] px-2.5 py-1 rounded-full font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Hadir
                            </span>
                        @elseif(isset($jadwal->izin) && $jadwal->izin)
                            <span class="badge-izin text-[11px] px-2.5 py-1 rounded-full font-medium">
                                <i class="fas fa-file-alt mr-1"></i>Izin
                            </span>
                        @else
                            <span class="badge-menunggu text-[11px] px-2.5 py-1 rounded-full font-medium">
                                <i class="fas fa-clock mr-1"></i>Belum Absen
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($jadwal->absensi && $jadwal->absensi->foto_path)
                        <a href="{{ Storage::url($jadwal->absensi->foto_path) }}" target="_blank"
                           class="inline-flex items-center gap-1 text-[11px] text-teal hover:text-forest font-medium no-underline">
                            <i class="fas fa-image"></i> Lihat
                        </a>
                        @else
                        <span class="text-ink-faint text-[11px]">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-ink-faint text-[13px]">
                        <i class="fas fa-calendar-xmark text-2xl mb-2 opacity-40 block"></i>
                        Tidak ada jadwal piket hari ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@else
{{-- ════════════ ANGGOTA DASHBOARD ════════════ --}}

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Left: Status & Quick Action --}}
    <div class="lg:col-span-1 space-y-4">

        {{-- Status absensi hari ini --}}
        <div class="bg-white rounded-xl border border-line p-5">
            <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-3">Status Hari Ini</p>

            @if(isset($absensiHariIni) && $absensiHariIni)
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
            @elseif(isset($jadwalHariIni) && $jadwalHariIni)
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
                      hover:bg-forest-dark transition-all duration-150 shadow-sm">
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

        {{-- Statistik pribadi --}}
        <div class="bg-white rounded-xl border border-line p-5">
            <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-3">Rekap Bulan Ini</p>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[13px] text-ink-muted">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span> Hadir
                    </div>
                    <span class="text-[13px] font-bold text-ink">{{ $rekapBulanIni['hadir'] ?? 0 }}x</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[13px] text-ink-muted">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky shrink-0"></span> Izin
                    </div>
                    <span class="text-[13px] font-bold text-ink">{{ $rekapBulanIni['izin'] ?? 0 }}x</span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 text-[13px] text-ink-muted">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400 shrink-0"></span> Alpha
                    </div>
                    <span class="text-[13px] font-bold text-ink">{{ $rekapBulanIni['alpha'] ?? 0 }}x</span>
                </div>
                <div class="mt-2 pt-2 border-t border-line flex items-center justify-between">
                    <span class="text-[12px] font-medium text-ink-muted">Total Piket</span>
                    <span class="text-[13px] font-bold text-forest">{{ $rekapBulanIni['total'] ?? 0 }}x</span>
                </div>
            </div>
        </div>

        {{-- Quick actions --}}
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
                <a href="{{ route('jadwal.index') }}"
                   class="flex items-center gap-3 p-3 rounded-lg border border-line hover:border-ocean/30 hover:bg-ocean/5 transition no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-ocean/10 flex items-center justify-center group-hover:bg-ocean/20 transition">
                        <i class="fas fa-calendar-week text-ocean text-sm"></i>
                    </div>
                    <span class="text-[13px] font-medium text-ink">Lihat Jadwal</span>
                    <i class="fas fa-chevron-right text-[10px] text-ink-faint ml-auto"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- Right: Riwayat kehadiran --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Jadwal piket ke depan --}}
        <div class="bg-white rounded-xl border border-line p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                    <i class="fas fa-calendar-week text-teal mr-2"></i>Jadwal Piketku
                </h3>
                <a href="{{ route('jadwal.index') }}" class="text-[11px] text-teal hover:text-forest font-medium no-underline transition">Lihat semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($jadwalMendatang ?? [] as $jadwal)
                <div class="flex items-center gap-4 p-3 rounded-xl
                            {{ $jadwal->tanggal->isToday() ? 'bg-forest/5 border border-forest/20' : 'bg-surface border border-line/60' }}">
                    <div class="text-center w-14 shrink-0">
                        <p class="text-[10px] font-semibold uppercase text-ink-faint">{{ $jadwal->tanggal->format('M') }}</p>
                        <p class="text-xl font-bold leading-none {{ $jadwal->tanggal->isToday() ? 'text-forest' : 'text-ink' }}"
                           style="font-family:'Fraunces',serif;">
                            {{ $jadwal->tanggal->format('d') }}
                        </p>
                        <p class="text-[9px] text-ink-faint uppercase">{{ $jadwal->tanggal->shortDayName }}</p>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium text-ink">Piket Sekretariat</p>
                        <p class="text-[11px] text-ink-faint font-light">Sesi: {{ $jadwal->sesi ?? 'Pagi' }}</p>
                    </div>
                    @if($jadwal->tanggal->isToday())
                    <a href="{{ route('absensi.create') }}"
                       class="shrink-0 px-3 py-1.5 bg-forest text-white text-[11px] font-semibold rounded-lg no-underline hover:bg-forest-dark transition">
                        Absen
                    </a>
                    @else
                    <span class="text-[11px] text-ink-faint shrink-0">{{ $jadwal->tanggal->diffForHumans() }}</span>
                    @endif
                </div>
                @empty
                <div class="text-center py-6 text-ink-faint">
                    <i class="fas fa-calendar-check text-3xl mb-2 opacity-30 block text-forest"></i>
                    <p class="text-[13px]">Tidak ada jadwal piket mendatang</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Riwayat absensi terbaru --}}
        <div class="bg-white rounded-xl border border-line p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                    <i class="fas fa-history text-ocean mr-2"></i>Riwayat Absensi
                </h3>
                <a href="{{ route('absensi.riwayat') }}" class="text-[11px] text-teal hover:text-forest font-medium no-underline transition">Lihat semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($riwayatTerbaru ?? [] as $absen)
                <div class="flex items-center gap-4 p-3 rounded-xl bg-surface border border-line/60">
                    <div class="text-center w-14 shrink-0">
                        <p class="text-[10px] font-semibold uppercase text-ink-faint">{{ $absen->created_at->format('M') }}</p>
                        <p class="text-xl font-bold leading-none text-ink" style="font-family:'Fraunces',serif;">{{ $absen->created_at->format('d') }}</p>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-medium text-ink">Piket Sekretariat</p>
                        <p class="text-[11px] text-ink-faint font-light">{{ $absen->created_at->format('H:i') }} WIB</p>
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
                <div class="text-center py-6 text-ink-faint">
                    <i class="fas fa-clipboard-list text-3xl mb-2 opacity-30 block text-ocean"></i>
                    <p class="text-[13px]">Belum ada riwayat absensi</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endif

@endsection

@push('scripts')
@if(Auth::user()->isAdmin())
<script>
    const ctx = document.getElementById('attendanceChart');
    if (ctx) {
        const labels = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        const dataHadir  = @json($chartData['hadir'] ?? array_fill(0,12,0));
        const dataIzin   = @json($chartData['izin'] ?? array_fill(0,12,0));
        const dataAlpha  = @json($chartData['alpha'] ?? array_fill(0,12,0));

        const grad1 = ctx.getContext('2d').createLinearGradient(0,0,0,220);
        grad1.addColorStop(0,'rgba(8,82,64,.25)');
        grad1.addColorStop(1,'rgba(8,82,64,0)');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label:'Hadir',  data:dataHadir,  backgroundColor:'#085240', borderRadius:4, borderSkipped:false },
                    { label:'Izin',   data:dataIzin,   backgroundColor:'#7AB2B2', borderRadius:4, borderSkipped:false },
                    { label:'Alpha',  data:dataAlpha,  backgroundColor:'#fca5a5', borderRadius:4, borderSkipped:false },
                ]
            },
            options: {
                responsive:true,
                interaction:{ mode:'index', intersect:false },
                plugins:{
                    legend:{ display:false },
                    tooltip:{
                        backgroundColor:'#085240',
                        padding:10, cornerRadius:8,
                        titleFont:{ size:12, family:'Plus Jakarta Sans' },
                        bodyFont:{ size:12, family:'Plus Jakarta Sans' },
                    }
                },
                scales:{
                    y:{ beginAtZero:true, stacked:false,
                        grid:{ color:'#dbe8e5' },
                        ticks:{ font:{ size:11 }, color:'#8fada6' } },
                    x:{ grid:{ display:false },
                        ticks:{ font:{ size:11 }, color:'#8fada6' } }
                },
                animation:{ duration:1000, easing:'easeInOutQuart' }
            }
        });
    }
</script>
@endif
@endpush