{{-- resources/views/izin/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Ajukan Izin — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-file-alt mr-1.5"></i>Perizinan
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Ajukan Izin Ketidakhadiran
        </h1>
    </div>
    <a href="{{ route('dashboard') }}"
        class="flex items-center gap-2 px-4 py-2 rounded-xl border border-line text-[13px] text-ink-muted no-underline hover:bg-surface transition">
        <i class="fas fa-arrow-left text-[11px]"></i> Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info --}}
    <div class="lg:col-span-1 space-y-4">
        <div class="bg-white rounded-xl border border-line p-5">
            <h3 class="text-[13px] font-semibold text-ink mb-4 pb-3 border-b border-line">
                <i class="fas fa-info-circle text-teal mr-2"></i>Ketentuan Izin
            </h3>
            <ul class="space-y-2.5 text-[12px] text-ink-muted font-light">
                <li class="flex items-start gap-2">
                    <i class="fas fa-circle-dot text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Izin hanya berlaku untuk jadwal piket yang sudah ditentukan
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-circle-dot text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Alasan izin harus diisi dengan jelas dan valid
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-circle-dot text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Admin akan memvalidasi pengajuan izin kamu
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-circle-dot text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Ajukan sebelum hari piket jika memungkinkan
                </li>
            </ul>
        </div>

        {{-- Status izin sebelumnya --}}
        @if(isset($izinTerakhir) && $izinTerakhir)
        <div class="bg-white rounded-xl border border-line p-5">
            <h3 class="text-[13px] font-semibold text-ink mb-3">Izin Terakhir</h3>
            <div class="flex items-center justify-between mb-2">
                <span class="text-[12px] text-ink-faint">Tanggal</span>
                <span class="text-[12px] font-medium text-ink">
                    {{ \Carbon\Carbon::parse($izinTerakhir->tanggal)->translatedFormat('d M Y') }}
                </span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[12px] text-ink-faint">Status</span>
                <span class="badge-{{ strtolower($izinTerakhir->status) }} text-[11px] px-2.5 py-0.5 rounded-full font-medium">
                    {{ ucfirst($izinTerakhir->status) }}
                </span>
            </div>
        </div>
        @endif
    </div>

    {{-- Form --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-line overflow-hidden">
            <div class="px-6 py-4 border-b border-line bg-surface/50">
                <h2 class="text-[15px] font-semibold text-ink">
                    <i class="fas fa-pen-to-square text-teal mr-2"></i>Form Pengajuan Izin
                </h2>
            </div>

            <form action="{{ route('izin.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf

                {{-- Pilih tanggal piket yang akan diizinkan --}}
                <div class="mb-5">
                    <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                        Tanggal Piket yang Diizinkan <span class="text-red-500">*</span>
                    </label>
                    @if(isset($jadwalMendatang) && $jadwalMendatang->isNotEmpty())
                    <select name="jadwal_id"
                            class="w-full h-11 px-4 rounded-xl border border-line text-[13px] text-ink
                                   focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white
                                   {{ $errors->has('jadwal_id') ? 'border-red-300' : '' }}" required>
                        <option value="">-- Pilih jadwal piket --</option>
                        @foreach($jadwalMendatang as $jadwal)
                        <option value="{{ $jadwal->id }}" {{ old('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('l, d F Y') }}
                            — Sesi {{ $jadwal->sesi ?? 'Pagi' }}
                        </option>
                        @endforeach
                    </select>
                    @else
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-amber-50 border border-amber-200 text-[13px] text-amber-700">
                        <i class="fas fa-info-circle"></i>
                        Tidak ada jadwal piket mendatang yang tersedia.
                    </div>
                    @endif
                    @error('jadwal_id')
                    <p class="text-[12px] text-red-500 mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alasan --}}
                <div class="mb-5">
                    <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                        Alasan Izin <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alasan" rows="5" required
                              placeholder="Jelaskan alasan ketidakhadiran kamu dengan detail..."
                              class="w-full rounded-xl border border-line px-4 py-3 text-[13px] text-ink
                                     placeholder-ink-faint resize-none
                                     focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 transition
                                     {{ $errors->has('alasan') ? 'border-red-300 bg-red-50' : '' }}">{{ old('alasan') }}</textarea>
                    @error('alasan')
                    <p class="text-[12px] text-red-500 mt-1.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bukti pendukung (opsional) --}}
                <div class="mb-6">
                    <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                        Bukti Pendukung
                        <span class="text-ink-faint font-normal normal-case">(opsional — surat dokter, dll.)</span>
                    </label>
                    <div class="flex items-center gap-3 p-4 rounded-xl border border-dashed border-line hover:border-teal/40 hover:bg-teal/5 transition cursor-pointer"
                         onclick="document.getElementById('bukti').click()">
                        <div class="w-9 h-9 rounded-lg bg-ocean/10 flex items-center justify-center shrink-0">
                            <i class="fas fa-paperclip text-ocean text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] font-medium text-ink" id="bukti-name">Klik untuk lampirkan file</p>
                            <p class="text-[11px] text-ink-faint">JPG, PNG, PDF • Maks. 2 MB</p>
                        </div>
                    </div>
                    <input type="file" id="bukti" name="bukti" accept="image/*,.pdf" class="hidden">
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="flex items-center gap-2 px-6 py-3 rounded-xl
                                   bg-teal text-white text-[13px] font-semibold
                                   hover:bg-teal-dark transition-all duration-150 shadow-sm cursor-pointer border-0">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Pengajuan Izin
                    </button>
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-3 rounded-xl border border-line text-[13px] text-ink-muted no-underline hover:bg-surface transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('bukti').addEventListener('change', function() {
        const file = this.files[0];
        const nameEl = document.getElementById('bukti-name');
        if (file) {
            nameEl.textContent = file.name;
            nameEl.classList.add('text-teal');
        }
    });
</script>
@endpush