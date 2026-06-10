{{-- resources/views/izin/riwayat.blade.php --}}
@extends('layouts.app')
@section('title', 'Riwayat Izin — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-file-alt mr-1.5"></i>Perizinan
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Riwayat Izin Saya
        </h1>
    </div>
    <a href="{{ route('izin.create') }}"
       class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal text-white
              text-[13px] font-semibold no-underline hover:bg-teal-dark transition shadow-sm">
        <i class="fas fa-plus text-[11px]"></i> Ajukan Izin Baru
    </a>
</div>

{{-- Summary --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-line p-4 text-center">
        <p class="text-2xl font-bold text-amber-500 mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $izin->where('status', 'menunggu')->count() }}
        </p>
        <p class="text-[11px] text-ink-faint font-light">Menunggu</p>
    </div>
    <div class="bg-white rounded-xl border border-emerald-200 p-4 text-center">
        <p class="text-2xl font-bold text-emerald-600 mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $izin->where('status', 'disetujui')->count() }}
        </p>
        <p class="text-[11px] text-ink-faint font-light">Disetujui</p>
    </div>
    <div class="bg-white rounded-xl border border-red-200 p-4 text-center">
        <p class="text-2xl font-bold text-red-500 mb-0.5" style="font-family:'Fraunces',serif;">
            {{ $izin->where('status', 'ditolak')->count() }}
        </p>
        <p class="text-[11px] text-ink-faint font-light">Ditolak</p>
    </div>
</div>

{{-- List izin --}}
<div class="bg-white rounded-xl border border-line overflow-hidden">

    @if($izin->isEmpty())
    <div class="py-16 text-center text-ink-faint">
        <i class="fas fa-file-alt text-4xl mb-3 opacity-30 block text-teal"></i>
        <p class="text-[14px] font-medium text-ink-muted mb-1">Belum ada pengajuan izin</p>
        <p class="text-[12px] mb-4">Ajukan izin jika kamu tidak dapat hadir piket</p>
        <a href="{{ route('izin.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal text-white
                  text-[13px] font-semibold rounded-xl no-underline hover:bg-teal-dark transition">
            <i class="fas fa-plus"></i> Ajukan Izin
        </a>
    </div>

    @else
    <div class="divide-y divide-line">
        @foreach($izin as $item)
        <div class="p-5 hover:bg-surface/50 transition">
            <div class="flex items-start gap-4">

                {{-- Status icon --}}
                <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 mt-0.5
                            {{ $item->status === 'disetujui' ? 'bg-emerald-100' :
                               ($item->status === 'ditolak'  ? 'bg-red-100' : 'bg-amber-100') }}">
                    <i class="fas {{ $item->status === 'disetujui' ? 'fa-check text-emerald-500' :
                                     ($item->status === 'ditolak'  ? 'fa-times text-red-400' :
                                      'fa-clock text-amber-500') }} text-sm"></i>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 flex-wrap mb-1">
                        <p class="text-[14px] font-semibold text-ink">
                            Piket {{ $item->jadwal ? \Carbon\Carbon::parse($item->jadwal->tanggal)->translatedFormat('l, d F Y') : \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}
                        </p>
                        <span class="badge-{{ strtolower($item->status) }} text-[11px] px-2.5 py-0.5 rounded-full font-semibold">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>

                    @if($item->jadwal)
                    <p class="text-[12px] text-ink-faint mb-1.5">
                        <i class="fas fa-clock mr-1 opacity-60"></i>Sesi {{ $item->jadwal->sesi ?? 'Pagi' }}
                    </p>
                    @endif

                    <p class="text-[13px] text-ink-muted leading-relaxed">
                        <i class="fas fa-quote-left text-ink-faint mr-1.5 text-[10px]"></i>
                        {{ $item->alasan }}
                    </p>

                    {{-- Catatan admin jika ditolak --}}
                    @if($item->status === 'ditolak' && $item->catatan_admin)
                    <div class="mt-2 px-3 py-2 rounded-lg bg-red-50 border border-red-200">
                        <p class="text-[12px] text-red-700">
                            <i class="fas fa-comment mr-1.5"></i>
                            <span class="font-semibold">Catatan Admin:</span> {{ $item->catatan_admin }}
                        </p>
                    </div>
                    @endif

                    <div class="flex items-center gap-4 mt-2">
                        <p class="text-[11px] text-ink-faint">
                            <i class="fas fa-calendar mr-1 opacity-60"></i>
                            Diajukan {{ $item->created_at->diffForHumans() }}
                        </p>

                        {{-- Bukti pendukung --}}
                        @if($item->bukti_path)
                        <a href="{{ Storage::url($item->bukti_path) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 text-[12px] text-teal hover:text-forest font-medium no-underline">
                            <i class="fas fa-paperclip text-[11px]"></i> Lihat Bukti
                        </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>

    @if($izin->hasPages())
    <div class="px-6 py-4 border-t border-line">
        {{ $izin->links() }}
    </div>
    @endif
    @endif

</div>

@endsection