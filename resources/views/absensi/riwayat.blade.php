{{-- resources/views/absensi/riwayat.blade.php --}}
@extends('layouts.app')
@section('title', 'Riwayat Kehadiran — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-history mr-1.5"></i>Riwayat Kehadiran
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Kehadiran Saya
        </h1>
    </div>
    <a href="{{ route('absensi.create') }}"
       class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-forest text-white text-[13px] font-semibold no-underline hover:bg-forest-dark transition shadow-sm">
        <i class="fas fa-camera text-[11px]"></i> Absen Sekarang
    </a>
</div>

{{-- Rekap singkat --}}
<div class="grid grid-cols-3 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-emerald-200 p-4 text-center">
        <p class="text-2xl font-bold text-emerald-600 mb-0.5" style="font-family:'Fraunces',serif;">{{ $rekap['hadir'] ?? 0 }}</p>
        <p class="text-[11px] text-ink-faint font-light">Hadir</p>
    </div>
    <div class="bg-white rounded-xl border border-sky/40 p-4 text-center">
        <p class="text-2xl font-bold text-ocean mb-0.5" style="font-family:'Fraunces',serif;">{{ $rekap['izin'] ?? 0 }}</p>
        <p class="text-[11px] text-ink-faint font-light">Izin</p>
    </div>
    <div class="bg-white rounded-xl border border-red-200 p-4 text-center">
        <p class="text-2xl font-bold text-red-500 mb-0.5" style="font-family:'Fraunces',serif;">{{ $rekap['alpha'] ?? 0 }}</p>
        <p class="text-[11px] text-ink-faint font-light">Alpha</p>
    </div>
</div>

{{-- Daftar riwayat --}}
<div class="bg-white rounded-xl border border-line overflow-hidden">
    <div class="px-6 py-4 border-b border-line">
        <h3 class="text-[14px] font-semibold text-ink">Semua Riwayat Absensi</h3>
    </div>

    @if($riwayat->isEmpty())
    <div class="py-16 text-center text-ink-faint">
        <i class="fas fa-clipboard-list text-4xl mb-3 opacity-30 block text-ocean"></i>
        <p class="text-[14px] font-medium text-ink-muted mb-1">Belum ada riwayat absensi</p>
        <p class="text-[12px]">Lakukan absensi pertamamu sekarang</p>
        <a href="{{ route('absensi.create') }}"
           class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-forest text-white text-[13px] font-semibold rounded-xl no-underline hover:bg-forest-dark transition">
            <i class="fas fa-camera"></i> Absen Sekarang
        </a>
    </div>
    @else
    <div class="divide-y divide-line">
        @foreach($riwayat as $item)
        <div class="flex items-center gap-5 px-6 py-4 hover:bg-surface/60 transition group">
            {{-- Tanggal --}}
            <div class="text-center w-14 shrink-0">
                <p class="text-[10px] font-semibold uppercase text-ink-faint">
                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('M') : $item->created_at->format('M') }}
                </p>
                <p class="text-2xl font-bold leading-tight text-ink" style="font-family:'Fraunces',serif;">
                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->format('d') : $item->created_at->format('d') }}
                </p>
                <p class="text-[9px] uppercase text-ink-faint">
                    {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->shortDayName : $item->created_at->shortDayName }}
                </p>
            </div>

            {{-- Divider --}}
            <div class="w-px h-12 bg-line shrink-0"></div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-semibold text-ink">Piket Sekretariat KBMDSI</p>
                <p class="text-[12px] text-ink-faint font-light mt-0.5">
                    @if($item->created_at)
                        <i class="fas fa-clock mr-1 opacity-60"></i>{{ $item->created_at->format('H:i') }} WIB
                    @endif
                    @if(isset($item->catatan) && $item->catatan)
                        <span class="ml-2 text-ink-faint">— {{ $item->catatan }}</span>
                    @endif
                </p>
            </div>

            {{-- Foto --}}
            @if(isset($item->foto_path) && $item->foto_path)
            <a href="{{ Storage::url($item->foto_path) }}" target="_blank"
               class="shrink-0 w-12 h-12 rounded-xl overflow-hidden border-2 border-line
                      group-hover:border-teal/40 transition">
                <img src="{{ Storage::url($item->foto_path) }}"
                     class="w-full h-full object-cover" alt="Foto absen">
            </a>
            @endif

            {{-- Status --}}
            <div class="shrink-0">
                @php $status = $item->status ?? 'hadir'; @endphp
                <span class="badge-{{ strtolower($status) }} text-[12px] px-3 py-1.5 rounded-full font-semibold">
                    @if($status === 'hadir')
                        <i class="fas fa-check-circle mr-1.5"></i>Hadir
                    @elseif($status === 'izin')
                        <i class="fas fa-file-alt mr-1.5"></i>Izin
                    @else
                        <i class="fas fa-times-circle mr-1.5"></i>Alpha
                    @endif
                </span>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($riwayat->hasPages())
    <div class="px-6 py-4 border-t border-line">
        {{ $riwayat->links() }}
    </div>
    @endif
    @endif
</div>

@endsection