{{-- resources/views/izin/index.blade.php  (Admin: daftar semua pengajuan izin) --}}
@extends('layouts.app')
@section('title', 'Pengajuan Izin — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-envelope-open-text mr-1.5"></i>Pengelolaan
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Pengajuan Izin Anggota
        </h1>
    </div>
    {{-- Filter status --}}
    <div class="flex items-center gap-2">
        @foreach(['semua' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $val => $label)
        <a href="{{ route('admin.izin.index', ['status' => $val]) }}"
           class="px-3 py-1.5 rounded-xl text-[12px] font-medium no-underline transition
                  {{ request('status', 'semua') === $val
                     ? 'bg-forest text-white shadow-sm'
                     : 'bg-white border border-line text-ink-muted hover:bg-surface' }}">
            {{ $label }}
            @if($val === 'menunggu' && isset($countMenunggu) && $countMenunggu > 0)
            <span class="ml-1 bg-lime text-forest text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $countMenunggu }}</span>
            @endif
        </a>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-xl border border-line overflow-hidden">
    @if($izin->isEmpty())
    <div class="py-16 text-center text-ink-faint">
        <i class="fas fa-inbox text-4xl mb-3 opacity-30 block"></i>
        <p class="text-[14px] font-medium text-ink-muted mb-1">Tidak ada pengajuan izin</p>
        <p class="text-[12px]">Belum ada anggota yang mengajukan izin</p>
    </div>
    @else
    <div class="divide-y divide-line">
        @foreach($izin as $item)
        <div class="p-5 hover:bg-surface/50 transition" x-data="{ expanded: false }">
            <div class="flex items-start gap-4">
                {{-- Avatar --}}
                <div class="w-10 h-10 rounded-full bg-teal/15 flex items-center justify-center shrink-0 mt-0.5">
                    <span class="text-[13px] font-bold text-teal">
                        {{ strtoupper(substr($item->user->name, 0, 1)) }}
                    </span>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 flex-wrap">
                        <p class="text-[14px] font-semibold text-ink">{{ $item->user->name }}</p>
                        <span class="text-[11px] text-ink-faint">{{ $item->user->nim ?? '' }}</span>
                        <span class="badge-{{ strtolower($item->status) }} text-[11px] px-2.5 py-0.5 rounded-full font-semibold">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                    <p class="text-[12px] text-ink-muted mt-1">
                        <i class="fas fa-calendar text-ink-faint mr-1.5"></i>
                        Piket: <strong>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}</strong>
                    </p>
                    <p class="text-[13px] text-ink-muted mt-1.5 line-clamp-2">
                        <i class="fas fa-quote-left text-ink-faint mr-1.5 text-[10px]"></i>
                        {{ $item->alasan }}
                    </p>
                    <p class="text-[11px] text-ink-faint mt-1">
                        Diajukan {{ $item->created_at->diffForHumans() }}
                    </p>

                    {{-- Bukti pendukung --}}
                    @if($item->bukti_path)
                    <a href="{{ Storage::url($item->bukti_path) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 mt-2 text-[12px] text-teal hover:text-forest font-medium no-underline">
                        <i class="fas fa-paperclip"></i> Lihat Bukti Pendukung
                    </a>
                    @endif
                </div>

                {{-- Actions --}}
                @if($item->status === 'menunggu')
                <div class="flex items-center gap-2 shrink-0">
                    <form action="{{ route('admin.izin.approve', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-forest text-white text-[12px] font-semibold
                                       hover:bg-forest-dark transition cursor-pointer border-0">
                            <i class="fas fa-check text-[10px]"></i> Setujui
                        </button>
                    </form>
                    <button @click="expanded = !expanded"
                            class="flex items-center gap-1.5 px-3 py-2 rounded-xl border border-red-200 bg-red-50 text-red-600 text-[12px] font-semibold
                                   hover:bg-red-100 transition cursor-pointer border">
                        <i class="fas fa-times text-[10px]"></i> Tolak
                    </button>
                </div>
                @else
                <div class="text-[12px] text-ink-faint shrink-0 mt-1">
                    {{ $item->updated_at->diffForHumans() }}
                </div>
                @endif
            </div>

            {{-- Tolak form (collapsible) --}}
            @if($item->status === 'menunggu')
            <div x-show="expanded"
                 x-cloak
                 x-transition
                 class="mt-4 pl-14">
                <form action="{{ route('admin.izin.reject', $item->id) }}" method="POST"
                      class="flex items-start gap-3 bg-red-50 border border-red-200 rounded-xl p-4">
                    @csrf
                    @method('PATCH')
                    <textarea name="catatan_admin" rows="2" required
                              placeholder="Tulis alasan penolakan (opsional tapi disarankan)..."
                              class="flex-1 rounded-xl border border-red-200 px-3 py-2 text-[12px] text-ink resize-none
                                     focus:outline-none focus:border-red-300 bg-white"></textarea>
                    <button type="submit"
                            class="px-4 py-2 bg-red-500 text-white text-[12px] font-semibold rounded-xl
                                   hover:bg-red-600 transition cursor-pointer border-0 shrink-0">
                        Konfirmasi Tolak
                    </button>
                </form>
            </div>
            @endif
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