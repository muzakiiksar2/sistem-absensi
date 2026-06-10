{{-- resources/views/absensi/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Absen Piket — KBMDSI')

@section('content')

{{-- Page Header --}}
<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-camera mr-1.5"></i>Absensi Piket
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Form Absen Piket
        </h1>
        <p class="text-[13px] text-ink-faint font-light mt-1">
            {{ now()->translatedFormat('l, d F Y') }}
        </p>
    </div>
    <a href="{{ route('dashboard') }}"
       class="flex items-center gap-2 px-4 py-2 rounded-xl border border-line text-[13px] text-ink-muted no-underline hover:bg-surface transition">
        <i class="fas fa-arrow-left text-[11px]"></i> Kembali
    </a>
</div>

{{-- Cek jadwal piket --}}
@if(!isset($jadwalHariIni) || !$jadwalHariIni)
<div class="bg-amber-50 border border-amber-200 rounded-xl p-6 text-center">
    <i class="fas fa-calendar-times text-3xl text-amber-400 mb-3 block"></i>
    <h3 class="text-[15px] font-semibold text-amber-800 mb-1">Tidak Ada Jadwal Piket</h3>
    <p class="text-[13px] text-amber-600">Kamu tidak memiliki jadwal piket hari ini.</p>
    <a href="{{ route('jadwal.index') }}"
       class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-amber-500 text-white text-[13px] font-medium rounded-xl no-underline hover:bg-amber-600 transition">
        Lihat Jadwal Piket
    </a>
</div>

@elseif(isset($sudahAbsen) && $sudahAbsen)
<div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 text-center">
    <i class="fas fa-check-circle text-4xl text-emerald-400 mb-3 block"></i>
    <h3 class="text-[16px] font-semibold text-emerald-800 mb-1">Absensi Sudah Tercatat!</h3>
    <p class="text-[13px] text-emerald-600 mb-4">
        Kamu sudah melakukan absen hari ini pukul {{ $absensiHariIni->created_at->format('H:i') }} WIB.
    </p>
    @if($absensiHariIni->foto_path)
    <img src="{{ Storage::url($absensiHariIni->foto_path) }}"
         alt="Foto Absen"
         class="w-40 h-40 object-cover rounded-xl border-4 border-emerald-200 mx-auto mb-4">
    @endif
    <a href="{{ route('absensi.riwayat') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-forest text-white text-[13px] font-semibold rounded-xl no-underline hover:bg-forest-dark transition">
        <i class="fas fa-history"></i> Lihat Riwayat
    </a>
</div>

@else
{{-- Form Absensi --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Jadwal --}}
    <div class="lg:col-span-1 space-y-4">
        <div class="bg-white rounded-xl border border-line p-5">
            <h3 class="text-[13px] font-semibold text-ink mb-4 pb-3 border-b border-line">
                <i class="fas fa-calendar-day text-teal mr-2"></i>Info Jadwal Hari Ini
            </h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[12px] text-ink-faint">Tanggal</span>
                    <span class="text-[12px] font-medium text-ink">{{ now()->translatedFormat('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[12px] text-ink-faint">Sesi</span>
                    <span class="text-[12px] font-medium text-ink">{{ $jadwalHariIni->sesi ?? 'Pagi' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[12px] text-ink-faint">Lokasi</span>
                    <span class="text-[12px] font-medium text-ink">Sekretariat KBMDSI</span>
                </div>
            </div>
        </div>

        <div class="bg-forest/5 border border-forest/20 rounded-xl p-4">
            <p class="text-[12px] font-semibold text-forest mb-2">
                <i class="fas fa-info-circle mr-1.5"></i>Petunjuk Absensi
            </p>
            <ul class="space-y-1.5 text-[12px] text-ink-muted font-light">
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Foto harus menampilkan wajah yang jelas
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Pastikan kamu berada di sekretariat
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Format foto: JPG, PNG, atau JPEG
                </li>
                <li class="flex items-start gap-2">
                    <i class="fas fa-check-circle text-lime mt-0.5 shrink-0 text-[10px]"></i>
                    Ukuran maksimal: 5 MB
                </li>
            </ul>
        </div>
    </div>

    {{-- Form --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-line overflow-hidden">
            <div class="px-6 py-4 border-b border-line bg-surface/50">
                <h2 class="text-[15px] font-semibold text-ink">
                    <i class="fas fa-camera text-forest mr-2"></i>Upload Foto Kehadiran
                </h2>
                <p class="text-[12px] text-ink-faint mt-0.5">Foto wajib dilampirkan sebagai bukti kehadiran</p>
            </div>

            <form action="{{ route('absensi.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <input type="hidden" name="jadwal_id" value="{{ $jadwalHariIni->id }}">

                {{-- Upload Area --}}
                <div class="mb-5">
                    <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                        Foto Kehadiran <span class="text-red-500">*</span>
                    </label>

                    <div id="upload-area"
                         class="relative border-2 border-dashed border-line rounded-xl p-8 text-center
                                hover:border-teal/50 hover:bg-teal/5 transition-all duration-200 cursor-pointer group"
                         onclick="document.getElementById('foto').click()">
                        <div id="upload-placeholder">
                            <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-teal/10 flex items-center justify-center group-hover:bg-teal/20 transition">
                                <i class="fas fa-cloud-upload-alt text-2xl text-teal"></i>
                            </div>
                            <p class="text-[14px] font-medium text-ink mb-1">Klik untuk upload foto</p>
                            <p class="text-[12px] text-ink-faint">atau drag & drop di sini</p>
                            <p class="text-[11px] text-ink-faint/70 mt-2">JPG, PNG, JPEG • Maks. 5 MB</p>
                        </div>
                        <img id="preview-img" src="#" alt="Preview"
                             class="hidden w-48 h-48 object-cover rounded-xl mx-auto border-4 border-teal/30">
                    </div>

                    <input type="file"
                           id="foto"
                           name="foto"
                           accept="image/jpeg,image/png,image/jpg"
                           class="hidden"
                           required>

                    @error('foto')
                    <p class="text-[12px] text-red-500 mt-1.5">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                    @enderror
                </div>

                {{-- Catatan (opsional) --}}
                <div class="mb-6">
                    <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                        Catatan <span class="text-ink-faint font-normal normal-case">(opsional)</span>
                    </label>
                    <textarea name="catatan" rows="3"
                              placeholder="Tambahkan catatan jika diperlukan..."
                              class="w-full rounded-xl border border-line px-4 py-3 text-[13px] text-ink
                                     placeholder-ink-faint focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10
                                     transition resize-none">{{ old('catatan') }}</textarea>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="flex items-center gap-2 px-6 py-3 rounded-xl
                                   bg-forest text-white text-[13px] font-semibold
                                   hover:bg-forest-dark transition-all duration-150 shadow-sm
                                   disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer border-0">
                        <i class="fas fa-paper-plane"></i>
                        Kirim Absensi
                    </button>
                    <a href="{{ route('izin.create') }}"
                       class="flex items-center gap-2 px-4 py-3 rounded-xl border border-line
                              text-[13px] text-ink-muted no-underline hover:bg-surface transition">
                        <i class="fas fa-file-alt text-[11px]"></i>
                        Ajukan Izin Saja
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    const fotoInput  = document.getElementById('foto');
    const previewImg = document.getElementById('preview-img');
    const placeholder = document.getElementById('upload-placeholder');
    const uploadArea  = document.getElementById('upload-area');

    fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran file terlalu besar! Maksimal 5 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = (ev) => {
            previewImg.src = ev.target.result;
            previewImg.classList.remove('hidden');
            placeholder.classList.add('hidden');
            uploadArea.classList.add('border-teal/50', 'bg-teal/5');
        };
        reader.readAsDataURL(file);
    });

    // Drag & Drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('border-teal/50', 'bg-teal/5', 'scale-[1.01]');
    });
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('scale-[1.01]');
    });
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('scale-[1.01]');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fotoInput.files = files;
            fotoInput.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush