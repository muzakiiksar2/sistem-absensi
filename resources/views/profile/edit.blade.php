{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Profil — KBMDSI')

@section('content')

<div class="max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-6">
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-user-circle mr-1.5"></i>Akun
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Edit Profil
        </h1>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl border border-line overflow-hidden">

        {{-- Top bar warna --}}
        <div class="h-1.5 w-full" style="background: linear-gradient(90deg, #085240, #026D78, #09637E, #9AB34C)"></div>

        {{-- Avatar section --}}
        <div class="flex items-center gap-5 px-8 py-6 border-b border-line bg-surface/40">
            <div class="w-16 h-16 rounded-full flex items-center justify-center shrink-0 text-2xl font-bold text-white"
                 style="background: linear-gradient(135deg, #085240, #026D78)">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-[15px] font-semibold text-ink">{{ Auth::user()->name }}</p>
                <p class="text-[12px] text-ink-faint mt-0.5">{{ Auth::user()->email }}</p>
                <span class="inline-block mt-1 text-[10px] font-semibold px-2 py-0.5 rounded-full
                             {{ Auth::user()->isAdmin()
                                ? 'bg-forest/10 text-forest'
                                : 'bg-teal/10 text-teal' }}">
                    {{ Auth::user()->isAdmin() ? 'Admin / Sekretaris' : 'Anggota KBMDSI' }}
                </span>
            </div>
        </div>

        {{-- Form --}}
        <form action="{{ route('profile.update') }}" method="POST" class="px-8 py-6">
            @csrf
            @method('PUT')

            {{-- Success --}}
            @if(session('profile_success'))
            <div class="flex items-center gap-3 mb-5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-[13px] text-emerald-800">
                <i class="fas fa-check-circle text-emerald-500 shrink-0"></i>
                {{ session('profile_success') }}
            </div>
            @endif

            {{-- Nama --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', Auth::user()->name) }}"
                       placeholder="Masukkan nama lengkap"
                       class="w-full h-11 px-4 rounded-xl border text-[14px] text-ink
                              placeholder-ink-faint transition
                              focus:outline-none focus:ring-2 focus:ring-teal/20 focus:border-teal/50
                              {{ $errors->has('name') ? 'border-red-300 bg-red-50' : 'border-line bg-white' }}">
                @error('name')
                <p class="text-[12px] text-red-500 mt-1.5">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
                @enderror
            </div>

            {{-- NIM (readonly) --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    NIM
                    <span class="ml-1 text-[10px] font-normal text-ink-faint normal-case">(tidak dapat diubah)</span>
                </label>
                <input type="text"
                       value="{{ Auth::user()->nim ?? '-' }}"
                       disabled
                       class="w-full h-11 px-4 rounded-xl border border-line bg-surface text-[14px] text-ink-faint cursor-not-allowed">
            </div>

            {{-- Email --}}
            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    Email <span class="text-red-500">*</span>
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email', Auth::user()->email) }}"
                       placeholder="nim@student.ub.ac.id"
                       class="w-full h-11 px-4 rounded-xl border text-[14px] text-ink
                              placeholder-ink-faint transition
                              focus:outline-none focus:ring-2 focus:ring-teal/20 focus:border-teal/50
                              {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-line bg-white' }}">
                <p class="text-[11px] text-ink-faint mt-1.5">
                    <i class="fas fa-info-circle mr-1"></i>
                    Hanya email <span class="font-semibold text-ink-muted">@student.ub.ac.id</span> yang diizinkan
                </p>
                @error('email')
                <p class="text-[12px] text-red-500 mt-1">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
                @enderror
            </div>

            {{-- Divider --}}
            <div class="border-t border-line my-6"></div>

            {{-- Ganti Password --}}
            <p class="text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-4">
                Ganti Password
                <span class="ml-1 text-[10px] font-normal text-ink-faint normal-case">(kosongkan jika tidak ingin mengubah)</span>
            </p>

            <div class="mb-5">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    Password Baru
                </label>
                <input type="password"
                       name="password"
                       placeholder="Minimal 8 karakter"
                       class="w-full h-11 px-4 rounded-xl border text-[14px] text-ink
                              placeholder-ink-faint transition
                              focus:outline-none focus:ring-2 focus:ring-teal/20 focus:border-teal/50
                              {{ $errors->has('password') ? 'border-red-300 bg-red-50' : 'border-line bg-white' }}">
                @error('password')
                <p class="text-[12px] text-red-500 mt-1.5">
                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                </p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-2">
                    Konfirmasi Password Baru
                </label>
                <input type="password"
                       name="password_confirmation"
                       placeholder="Ulangi password baru"
                       class="w-full h-11 px-4 rounded-xl border border-line bg-white text-[14px] text-ink
                              placeholder-ink-faint transition
                              focus:outline-none focus:ring-2 focus:ring-teal/20 focus:border-teal/50">
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="flex items-center gap-2 px-6 py-2.5 rounded-xl
                               bg-forest text-white text-[13px] font-semibold
                               hover:bg-forest-dark transition shadow-sm cursor-pointer border-0">
                    <i class="fas fa-save text-[11px]"></i> Simpan Perubahan
                </button>
                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border border-line text-[13px] text-ink-muted
                          no-underline hover:bg-surface transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>

@endsection