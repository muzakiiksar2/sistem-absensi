{{-- resources/views/dashboard/admin.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard Admin — KBMDSI Absensi')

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
                <i class="fas fa-shield-halved mr-1.5"></i>KBMDSI · Panel Admin
            </p>
            <h1 class="text-2xl font-light text-white mb-1 leading-snug"
                style="font-family:'Fraunces',serif;">
                Selamat Datang,
                <em class="italic font-normal text-sky-300">{{ Auth::user()->name }}</em>
            </h1>
            <p class="text-[13px] text-white/50 font-light">Kelola absensi, jadwal, dan data anggota KBMDSI</p>
        </div>
        <div class="bg-white/[0.08] border border-white/[0.12] rounded-xl px-5 py-3 text-right">
            <p class="text-[10px] text-white/35 tracking-widest uppercase font-light mb-1">Hari ini</p>
            <p class="text-sm font-semibold text-white">{{ now()->translatedFormat('l') }}</p>
            <p class="text-[12px] text-white/60 font-light">{{ now()->translatedFormat('d F Y') }}</p>
        </div>
    </div>
</div>

{{-- ── Stat Cards ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-forest/10 flex items-center justify-center">
                <i class="fas fa-users text-forest text-sm"></i>
            </div>
            <span class="text-[10px] font-medium text-lime bg-lime/10 px-2 py-0.5 rounded-full">Total</span>
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $stats['total_anggota'] }}
        </p>
        <p class="text-[12px] text-ink-faint font-light">Total Anggota</p>
    </div>

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-teal/10 flex items-center justify-center">
                <i class="fas fa-calendar-check text-teal text-sm"></i>
            </div>
            <span class="text-[10px] font-medium text-teal bg-teal/10 px-2 py-0.5 rounded-full">Hari ini</span>
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $stats['hadir_hari_ini'] }}
        </p>
        <p class="text-[12px] text-ink-faint font-light">Hadir Hari Ini</p>
    </div>

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                <i class="fas fa-hourglass-half text-amber-500 text-sm"></i>
            </div>
            @if($stats['izin_menunggu'] > 0)
            <span class="text-[10px] font-medium text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full animate-pulse">
                Perlu aksi
            </span>
            @endif
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $stats['izin_menunggu'] }}
        </p>
        <p class="text-[12px] text-ink-faint font-light">Izin Menunggu</p>
    </div>

    <div class="bg-white rounded-xl border border-line p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-ocean/10 flex items-center justify-center">
                <i class="fas fa-chart-line text-ocean text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-ink mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $stats['kehadiran_bulan_ini'] }}%
        </p>
        <p class="text-[12px] text-ink-faint font-light">Kehadiran Bulan Ini</p>
    </div>

</div>

{{-- ── Chart + Izin Terbaru ── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

    {{-- Chart --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-line p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-[10px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-0.5">Statistik</p>
                <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                    Kehadiran Bulanan {{ now()->year }}
                </h3>
            </div>
            <div class="flex items-center gap-3 text-[11px] text-ink-faint">
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-forest inline-block"></span>Hadir
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-mist inline-block"></span>Izin
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-300 inline-block"></span>Alpha
                </span>
            </div>
        </div>
        <canvas id="attendanceChart" height="90"></canvas>
    </div>

    {{-- Izin terbaru --}}
    <div class="bg-white rounded-xl border border-line p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-[14px] font-semibold text-ink" style="font-family:'Fraunces',serif;">Izin Terbaru</h3>
            <a href="{{ route('admin.izin.index') }}"
               class="text-[11px] text-teal hover:text-forest font-medium no-underline transition">
                Lihat semua →
            </a>
        </div>
        <div class="space-y-3">
            @forelse($izinTerbaru as $izin)
            <div class="flex items-start gap-3 p-3 rounded-lg bg-surface border border-line/60">
                <div class="w-7 h-7 rounded-full bg-teal/15 flex items-center justify-center shrink-0 mt-0.5">
                    <span class="text-[11px] font-bold text-teal">
                        {{ strtoupper(substr($izin->user->name, 0, 1)) }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[12px] font-medium text-ink truncate">{{ $izin->user->name }}</p>
                    <p class="text-[11px] text-ink-faint truncate">{{ Str::limit($izin->alasan, 28) }}</p>
                </div>
                <span class="badge-{{ strtolower($izin->status) }} text-[10px] px-2 py-0.5 rounded-full font-medium shrink-0">
                    {{ ucfirst($izin->status) }}
                </span>
            </div>
            @empty
            <div class="text-center py-8 text-ink-faint">
                <i class="fas fa-inbox text-2xl mb-2 opacity-40 block"></i>
                <p class="text-[12px]">Belum ada pengajuan izin</p>
            </div>
            @endforelse
        </div>

        @if($stats['izin_menunggu'] > 0)
        <a href="{{ route('admin.izin.index', ['status' => 'menunggu']) }}"
           class="flex items-center justify-center gap-2 w-full mt-4 py-2 rounded-xl
                  border border-amber-200 bg-amber-50 text-amber-700 text-[12px] font-semibold
                  no-underline hover:bg-amber-100 transition">
            <i class="fas fa-clock text-[11px]"></i>
            {{ $stats['izin_menunggu'] }} izin menunggu validasi
        </a>
        @endif
    </div>

</div>

{{-- ── Jadwal Piket Hari Ini ── --}}
<div class="bg-white rounded-xl border border-line p-6">
    <div class="flex items-center justify-between mb-5">
        <div>
            <p class="text-[10px] font-semibold tracking-[0.1em] uppercase text-forest/60 mb-0.5">Hari ini</p>
            <h3 class="text-[15px] font-semibold text-ink" style="font-family:'Fraunces',serif;">
                Jadwal Piket — {{ now()->translatedFormat('l, d F Y') }}
            </h3>
        </div>
        <a href="{{ route('jadwal.index') }}"
           class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-forest text-white
                  text-[12px] font-medium no-underline hover:bg-forest-dark transition">
            <i class="fas fa-calendar-plus text-[10px]"></i> Kelola Jadwal
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-[13px]">
            <thead>
                <tr class="border-b border-line bg-surface/50">
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Anggota</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">NIM</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Sesi</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Status</th>
                    <th class="text-left px-4 py-2.5 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Foto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($jadwalHariIni as $jadwal)
                <tr class="hover:bg-surface/60 transition">
                    <td class="px-4 py-3 font-medium text-ink">{{ $jadwal->user->name }}</td>
                    <td class="px-4 py-3 text-ink-muted font-light">{{ $jadwal->user->nim ?? '-' }}</td>
                    <td class="px-4 py-3 text-ink-muted">{{ $jadwal->sesi ?? 'Pagi' }}</td>
                    <td class="px-4 py-3">
                        @if($jadwal->absensi)
                        <span class="badge-hadir text-[11px] px-2.5 py-1 rounded-full font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Hadir
                        </span>
                        @elseif($jadwal->izin && $jadwal->izin->status === 'disetujui')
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
                        @if($jadwal->absensi?->foto_path)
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
                    <td colspan="5" class="px-4 py-10 text-center text-ink-faint text-[13px]">
                        <i class="fas fa-calendar-xmark text-2xl mb-2 opacity-40 block"></i>
                        Tidak ada jadwal piket hari ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('attendanceChart');
    if (ctx) {
        const dataHadir = @json($chartData['hadir']);
        const dataIzin  = @json($chartData['izin']);
        const dataAlpha = @json($chartData['alpha']);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                datasets: [
                    { label:'Hadir', data:dataHadir, backgroundColor:'#085240', borderRadius:4, borderSkipped:false },
                    { label:'Izin',  data:dataIzin,  backgroundColor:'#7AB2B2', borderRadius:4, borderSkipped:false },
                    { label:'Alpha', data:dataAlpha, backgroundColor:'#fca5a5', borderRadius:4, borderSkipped:false },
                ]
            },
            options: {
                responsive: true,
                interaction: { mode:'index', intersect:false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#085240',
                        padding: 10, cornerRadius: 8,
                        titleFont: { size:12, family:'Plus Jakarta Sans' },
                        bodyFont:  { size:12, family:'Plus Jakarta Sans' },
                    }
                },
                scales: {
                    y: { beginAtZero:true, grid:{ color:'#dbe8e5' }, ticks:{ font:{ size:11 }, color:'#8fada6' } },
                    x: { grid:{ display:false }, ticks:{ font:{ size:11 }, color:'#8fada6' } }
                },
                animation: { duration:1000, easing:'easeInOutQuart' }
            }
        });
    }
</script>
@endpush