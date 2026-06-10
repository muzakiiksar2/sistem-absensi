{{-- resources/views/jadwal/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Jadwal Piket — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-calendar-alt mr-1.5"></i>Jadwal
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Jadwal Piket Sekretariat
        </h1>
    </div>

    <div class="flex items-center gap-3">
        {{-- Filter minggu --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('jadwal.index', ['minggu' => request('minggu', 0) - 1]) }}"
               class="w-8 h-8 rounded-xl border border-line bg-white flex items-center justify-center text-ink-muted hover:bg-surface hover:text-ink transition no-underline">
                <i class="fas fa-chevron-left text-[11px]"></i>
            </a>
            <span class="text-[13px] font-medium text-ink px-2">
                {{ $startOfWeek->translatedFormat('d M') }} — {{ $endOfWeek->translatedFormat('d M Y') }}
            </span>
            <a href="{{ route('jadwal.index', ['minggu' => request('minggu', 0) + 1]) }}"
               class="w-8 h-8 rounded-xl border border-line bg-white flex items-center justify-center text-ink-muted hover:bg-surface hover:text-ink transition no-underline">
                <i class="fas fa-chevron-right text-[11px]"></i>
            </a>
        </div>

        @if(Auth::user()->isAdmin())
        <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
                class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-forest text-white text-[13px] font-semibold
                       hover:bg-forest-dark transition shadow-sm cursor-pointer border-0">
            <i class="fas fa-calendar-plus text-[11px]"></i> Tambah Jadwal
        </button>
        @endif
    </div>
</div>

{{-- Kalender mingguan --}}
<div class="bg-white rounded-xl border border-line overflow-hidden mb-5">
    {{-- Header hari --}}
    <div class="grid grid-cols-7 border-b border-line">
        @foreach($daysOfWeek as $day)
        <div class="py-3 text-center border-r border-line last:border-r-0
                    {{ $day->isToday() ? 'bg-forest/5' : '' }}">
            <p class="text-[10px] font-semibold uppercase text-ink-faint tracking-wide">
                {{ $day->shortDayName }}
            </p>
            <p class="text-[18px] font-bold leading-tight mt-0.5
                      {{ $day->isToday() ? 'text-forest' : 'text-ink' }}"
               style="font-family:'Fraunces',serif;">
                {{ $day->format('d') }}
            </p>
            @if($day->isToday())
            <div class="w-1.5 h-1.5 rounded-full bg-lime mx-auto mt-0.5"></div>
            @endif
        </div>
        @endforeach
    </div>

    {{-- Jadwal per hari --}}
    <div class="grid grid-cols-7 min-h-[200px]">
        @foreach($daysOfWeek as $day)
        <div class="border-r border-line last:border-r-0 p-2 space-y-1
                    {{ $day->isToday() ? 'bg-forest/[0.02]' : '' }}
                    {{ $day->isWeekend() ? 'bg-surface/40' : '' }}">
            @php
                $jadwalHari = $jadwalPerHari[$day->format('Y-m-d')] ?? collect();
            @endphp
            @if($jadwalHari->isEmpty())
            @if(!$day->isWeekend())
            <p class="text-[10px] text-ink-faint/50 text-center pt-4">—</p>
            @else
            <p class="text-[10px] text-ink-faint/40 text-center pt-4 italic">libur</p>
            @endif
            @else
            @foreach($jadwalHari as $jadwal)
            <div class="rounded-lg p-2 text-[11px] leading-snug
                        {{ $jadwal->absensi ? 'bg-emerald-50 border border-emerald-200' : 'bg-teal/10 border border-teal/20' }}">
                <p class="font-semibold text-ink truncate">{{ $jadwal->user->name }}</p>
                <p class="text-ink-faint mt-0.5">{{ $jadwal->sesi ?? 'Pagi' }}</p>
                @if($jadwal->absensi)
                <span class="text-emerald-600 font-medium">✓ Hadir</span>
                @elseif(isset($jadwal->izin) && $jadwal->izin && $jadwal->izin->status === 'disetujui')
                <span class="text-ocean font-medium">• Izin</span>
                @endif
            </div>
            @endforeach
            @endif

            {{-- Tambah jadwal di hari ini (admin) --}}
            @if(Auth::user()->isAdmin() && !$day->isPast() && !$day->isWeekend())
            <button onclick="setTanggal('{{ $day->format('Y-m-d') }}')"
                    class="w-full mt-1 py-1 rounded-lg border border-dashed border-line text-[10px] text-ink-faint
                           hover:border-teal/40 hover:text-teal hover:bg-teal/5 transition cursor-pointer border bg-transparent">
                <i class="fas fa-plus"></i>
            </button>
            @endif
        </div>
        @endforeach
    </div>
</div>

{{-- Daftar jadwal bulan ini --}}
<div class="bg-white rounded-xl border border-line overflow-hidden">
    <div class="px-6 py-4 border-b border-line">
        <h3 class="text-[14px] font-semibold text-ink">Daftar Jadwal Mendatang</h3>
    </div>
    <div class="divide-y divide-line">
        @forelse($jadwalMendatang as $jadwal)
        <div class="flex items-center gap-5 px-6 py-3.5 hover:bg-surface/60 transition">
            <div class="text-center w-14 shrink-0">
                <p class="text-[10px] font-semibold uppercase text-ink-faint">{{ $jadwal->tanggal->format('M') }}</p>
                <p class="text-xl font-bold leading-tight {{ $jadwal->tanggal->isToday() ? 'text-forest' : 'text-ink' }}"
                   style="font-family:'Fraunces',serif;">{{ $jadwal->tanggal->format('d') }}</p>
                <p class="text-[9px] uppercase text-ink-faint">{{ $jadwal->tanggal->shortDayName }}</p>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-semibold text-ink">{{ $jadwal->user->name }}</p>
                <p class="text-[12px] text-ink-faint">Sesi {{ $jadwal->sesi ?? 'Pagi' }} — Sekretariat KBMDSI</p>
            </div>
            @if($jadwal->absensi)
            <span class="badge-hadir text-[11px] px-2.5 py-1 rounded-full font-medium">
                <i class="fas fa-check-circle mr-1"></i>Hadir
            </span>
            @elseif($jadwal->tanggal->isPast())
            <span class="badge-alpha text-[11px] px-2.5 py-1 rounded-full font-medium">
                <i class="fas fa-times-circle mr-1"></i>Alpha
            </span>
            @else
            <span class="text-[11px] text-ink-faint">{{ $jadwal->tanggal->diffForHumans() }}</span>
            @endif

            @if(Auth::user()->isAdmin())
            <form action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" method="POST"
                  onsubmit="return confirm('Hapus jadwal ini?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-7 h-7 rounded-lg border border-red-200 bg-red-50 text-red-400
                               hover:bg-red-500 hover:text-white hover:border-red-500 transition cursor-pointer border text-[11px]">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
            @endif
        </div>
        @empty
        <div class="px-6 py-10 text-center text-ink-faint">
            <i class="fas fa-calendar-check text-3xl mb-2 opacity-30 block text-forest"></i>
            <p class="text-[13px]">Tidak ada jadwal mendatang</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Modal Tambah Jadwal (Admin) --}}
@if(Auth::user()->isAdmin())
<div id="modal-tambah"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="text-[15px] font-semibold text-ink">
                <i class="fas fa-calendar-plus text-teal mr-2"></i>Tambah Jadwal Piket
            </h3>
            <button onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                    class="w-8 h-8 rounded-xl border border-line flex items-center justify-center text-ink-faint hover:text-ink hover:bg-surface transition cursor-pointer border bg-transparent">
                <i class="fas fa-times text-[12px]"></i>
            </button>
        </div>
        <form action="{{ route('admin.jadwal.store') }}" method="POST" class="p-6">
            @csrf
            <div class="mb-4">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    Anggota <span class="text-red-500">*</span>
                </label>
                <select name="user_id" required
                        class="w-full h-11 px-4 rounded-xl border border-line text-[13px] text-ink
                               focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white">
                    <option value="">-- Pilih anggota --</option>
                    @foreach($anggota ?? [] as $ang)
                    <option value="{{ $ang->id }}">{{ $ang->name }} {{ $ang->nim ? "({$ang->nim})" : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" id="input-tanggal"
                       min="{{ now()->format('Y-m-d') }}"
                       class="w-full h-11 px-4 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white" required>
            </div>
            <div class="mb-6">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">Sesi</label>
                <select name="sesi"
                        class="w-full h-11 px-4 rounded-xl border border-line text-[13px] text-ink
                               focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white">
                    <option value="Pagi">Pagi (07.00–12.00)</option>
                    <option value="Siang">Siang (12.00–17.00)</option>
                    <option value="Sore">Sore (15.00–18.00)</option>
                </select>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="flex items-center gap-2 px-5 py-2.5 bg-forest text-white text-[13px] font-semibold
                               rounded-xl hover:bg-forest-dark transition cursor-pointer border-0">
                    <i class="fas fa-save"></i> Simpan Jadwal
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                        class="px-4 py-2.5 border border-line rounded-xl text-[13px] text-ink-muted
                               hover:bg-surface transition cursor-pointer border bg-transparent">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    function setTanggal(tanggal) {
        document.getElementById('input-tanggal').value = tanggal;
        document.getElementById('modal-tambah').classList.remove('hidden');
    }
</script>
@endpush