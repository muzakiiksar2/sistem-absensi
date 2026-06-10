{{-- resources/views/absensi/index.blade.php  (admin: rekap semua anggota) --}}
@extends('layouts.app')
@section('title', 'Rekap Absensi — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-clipboard-list mr-1.5"></i>Pengelolaan
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Rekap Absensi Anggota
        </h1>
    </div>

    {{-- Filter bulan --}}
    <form method="GET" action="{{ route('admin.absensi.index') }}"
          class="flex items-center gap-2">
        <select name="bulan"
                class="h-9 px-3 rounded-xl border border-line text-[13px] text-ink
                       focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white">
            @foreach(range(1,12) as $b)
            <option value="{{ $b }}" {{ request('bulan', now()->month) == $b ? 'selected' : '' }}>
                {{ \Carbon\Carbon::createFromDate(null, $b, 1)->translatedFormat('F') }}
            </option>
            @endforeach
        </select>
        <select name="tahun"
                class="h-9 px-3 rounded-xl border border-line text-[13px] text-ink
                       focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white">
            @foreach(range(now()->year - 1, now()->year + 1) as $y)
            <option value="{{ $y }}" {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        <button type="submit"
                class="h-9 px-4 bg-forest text-white text-[13px] font-medium rounded-xl
                       hover:bg-forest-dark transition cursor-pointer border-0">
            <i class="fas fa-filter mr-1.5"></i>Filter
        </button>
    </form>
</div>

{{-- Summary cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-line p-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
            </div>
            <div>
                <p class="text-xl font-bold text-ink" style="font-family:'Fraunces',serif;">{{ $summary['hadir'] ?? 0 }}</p>
                <p class="text-[11px] text-ink-faint">Total Hadir</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-line p-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-sky/20 flex items-center justify-center">
                <i class="fas fa-file-alt text-ocean text-sm"></i>
            </div>
            <div>
                <p class="text-xl font-bold text-ink" style="font-family:'Fraunces',serif;">{{ $summary['izin'] ?? 0 }}</p>
                <p class="text-[11px] text-ink-faint">Total Izin</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-line p-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center">
                <i class="fas fa-times-circle text-red-400 text-sm"></i>
            </div>
            <div>
                <p class="text-xl font-bold text-ink" style="font-family:'Fraunces',serif;">{{ $summary['alpha'] ?? 0 }}</p>
                <p class="text-[11px] text-ink-faint">Total Alpha</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-line p-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-lime/20 flex items-center justify-center">
                <i class="fas fa-percent text-forest text-sm"></i>
            </div>
            <div>
                <p class="text-xl font-bold text-ink" style="font-family:'Fraunces',serif;">
                    {{ $summary['persen'] ?? 0 }}%
                </p>
                <p class="text-[11px] text-ink-faint">Kehadiran</p>
            </div>
        </div>
    </div>
</div>

{{-- Tabel rekap --}}
<div class="bg-white rounded-xl border border-line overflow-hidden">
    <div class="px-6 py-4 border-b border-line flex items-center justify-between">
        <h3 class="text-[14px] font-semibold text-ink">
            Rekap — {{ \Carbon\Carbon::createFromDate(null, (int)request('bulan', now()->month), 1)->translatedFormat('F') }}
            {{ request('tahun', now()->year) }}
        </h3>
        <a href="{{ route('admin.absensi.export', ['bulan' => request('bulan', now()->month), 'tahun' => request('tahun', now()->year)]) }}"
           class="flex items-center gap-2 px-3 py-1.5 bg-lime text-forest text-[12px] font-semibold rounded-xl no-underline hover:bg-lime-dark transition">
            <i class="fas fa-file-excel"></i> Export
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-[13px]">
            <thead>
                <tr class="bg-surface border-b border-line">
                    <th class="text-left px-6 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Anggota</th>
                    <th class="text-left px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">NIM</th>
                    <th class="text-center px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Hadir</th>
                    <th class="text-center px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Izin</th>
                    <th class="text-center px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Alpha</th>
                    <th class="text-center px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Total</th>
                    <th class="text-center px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Kehadiran</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($rekap ?? [] as $row)
                <tr class="hover:bg-surface/60 transition">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-teal/15 flex items-center justify-center shrink-0">
                                <span class="text-[11px] font-bold text-teal">{{ strtoupper(substr($row->name, 0, 1)) }}</span>
                            </div>
                            <span class="font-medium text-ink">{{ $row->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-ink-muted font-light">{{ $row->nim ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-block px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold text-[12px]">
                            {{ $row->total_hadir ?? 0 }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-block px-2 py-0.5 rounded-md bg-sky/20 text-ocean font-semibold text-[12px]">
                            {{ $row->total_izin ?? 0 }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-block px-2 py-0.5 rounded-md bg-red-50 text-red-600 font-semibold text-[12px]">
                            {{ $row->total_alpha ?? 0 }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-center font-medium text-ink">
                        {{ ($row->total_hadir ?? 0) + ($row->total_izin ?? 0) + ($row->total_alpha ?? 0) }}
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        @php
                            $total = ($row->total_hadir ?? 0) + ($row->total_izin ?? 0) + ($row->total_alpha ?? 0);
                            $persen = $total > 0 ? round(($row->total_hadir / $total) * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-line rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all"
                                     style="width:{{ $persen }}%; background: {{ $persen >= 80 ? '#085240' : ($persen >= 60 ? '#9AB34C' : '#fca5a5') }}"></div>
                            </div>
                            <span class="text-[11px] font-medium text-ink w-9 text-right">{{ $persen }}%</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-right">
                        <a href="{{ route('admin.absensi.anggota', $row->id) }}"
                           class="text-[12px] text-teal hover:text-forest font-medium no-underline transition">
                            Detail →
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-ink-faint">
                        <i class="fas fa-table text-3xl mb-2 opacity-30 block"></i>
                        <p class="text-[13px]">Belum ada data absensi untuk periode ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection