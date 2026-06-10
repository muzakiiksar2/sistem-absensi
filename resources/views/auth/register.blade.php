<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — KBMDSI Absensi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'display': ['"Fraunces"', 'serif'],
                        'sans':    ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        forest: { DEFAULT: '#085240', dark: '#063b2e' },
                        teal:   { DEFAULT: '#026D78', dark: '#015760' },
                        ocean:  { DEFAULT: '#09637E' },
                        lime:   { DEFAULT: '#9AB34C', dark: '#7d9239' },
                        mist:   { DEFAULT: '#7AB2B2' },
                        sky:    { DEFAULT: '#9CD5FF' },
                        surface:'#f4f7f6',
                        line:   '#dbe8e5',
                        ink: { DEFAULT: '#1a2e28', muted: '#4a6b62', faint: '#8fada6' },
                    },
                }
            }
        }
    </script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 40px #ffffff inset !important;
            -webkit-text-fill-color: #1a2e28 !important;
        }

        .panel-deco::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 320px; height: 320px;
            border: 1px solid rgba(154,179,76,0.15);
            border-radius: 50%;
            pointer-events: none;
        }
        .panel-deco::after {
            content: '';
            position: absolute;
            bottom: -100px; left: -50px;
            width: 260px; height: 260px;
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 50%;
            pointer-events: none;
        }
    </style>
</head>
<body class="min-h-screen grid grid-cols-1 md:grid-cols-2 bg-surface text-ink">

    {{-- ── Panel Kiri ── --}}
    <aside class="panel-deco relative hidden md:flex flex-col justify-between overflow-hidden px-14 py-12 text-white"
           style="background: linear-gradient(160deg, #085240 0%, #026D78 55%, #09637E 100%);">

        {{-- Accent bar --}}
        <div class="absolute top-0 left-0 right-0 h-[3px]"
             style="background: linear-gradient(90deg, #9AB34C, #7AB2B2, #9CD5FF)"></div>

        {{-- Brand --}}
        <div class="flex items-center gap-3 relative z-10">
            <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center">
                <i class="fas fa-leaf text-lime text-lg"></i>
            </div>
            <div>
                <div class="text-[15px] font-semibold tracking-wide text-white"
                     style="font-family:'Fraunces',serif;">KBMDSI</div>
                <div class="text-[11px] font-light text-white/40 tracking-widest mt-[1px]">
                    Sistem Absensi Piket
                </div>
            </div>
        </div>

        {{-- Headline --}}
        <div class="relative z-10">
            <h1 class="text-[clamp(2rem,3vw,2.7rem)] leading-[1.2] font-light mb-4 text-white"
                style="font-family:'Fraunces',serif;">
                Bergabung<br>
                <em class="italic font-light" style="color:#9CD5FF">bersama</em><br>
                KBMDSI
            </h1>
            <p class="text-[13px] leading-[1.8] text-white/45 max-w-[280px] font-light">
                Daftarkan diri untuk mengakses sistem absensi piket sekretariat KBMDSI.
            </p>
        </div>

        {{-- Steps --}}
        <div class="relative z-10 flex flex-col gap-5">
            @foreach([
                ['01', 'Buat akun',          'Isi data diri dengan NIM dan email kampus'],
                ['02', 'Cek jadwal piket',   'Lihat jadwal piket yang sudah ditentukan'],
                ['03', 'Absen dengan foto',  'Upload foto sebagai bukti kehadiranmu'],
            ] as [$num, $title, $desc])
            <div class="flex gap-3 items-start">
                <span class="shrink-0 w-7 h-7 rounded-lg bg-white/[0.08] flex items-center justify-center
                             text-[11px] font-bold text-lime mt-0.5">
                    {{ $num }}
                </span>
                <div>
                    <p class="text-[13px] font-medium text-white/80 mb-0.5">{{ $title }}</p>
                    <p class="text-[12px] text-white/35 font-light leading-snug">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </aside>

    {{-- ── Panel Kanan ── --}}
    <main class="flex items-center justify-center p-8 pt-16 md:pt-8 bg-surface overflow-y-auto">
        <div class="w-full max-w-[390px] py-4">

            {{-- Mobile brand --}}
            <div class="flex items-center gap-2 mb-6 md:hidden">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#085240">
                    <i class="fas fa-leaf text-lime text-sm"></i>
                </div>
                <span class="text-[14px] font-semibold text-ink" style="font-family:'Fraunces',serif;">KBMDSI</span>
            </div>

            {{-- Header --}}
            <div class="mb-7">
                <p class="text-[11px] font-semibold tracking-[0.12em] uppercase mb-2" style="color:#9AB34C">
                    Pendaftaran Anggota
                </p>
                <h2 class="text-[1.8rem] font-light text-ink leading-[1.2]"
                    style="font-family:'Fraunces',serif;">
                    Buat akun baru
                </h2>
                <p class="text-[13px] text-ink-faint mt-1 font-light">Gunakan email UB untuk mendaftar</p>
            </div>

            {{-- Error global --}}
            @if(session('error'))
            <div class="flex items-center gap-2 rounded-xl px-4 py-3 text-[13px] mb-5
                        bg-red-50 text-red-800 border border-red-200">
                <i class="fas fa-exclamation-circle text-red-400 shrink-0"></i>
                {{ session('error') }}
            </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('register.process') }}" class="space-y-4">
                @csrf

                {{-- Nama --}}
                <div>
                    <label for="name"
                           class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required autocomplete="off"
                           class="w-full h-11 px-4 rounded-xl border bg-white text-[14px] text-ink
                                  placeholder-ink-faint outline-none transition
                                  focus:ring-2 focus:ring-teal/10 focus:border-teal/50
                                  {{ $errors->has('name') ? 'border-red-300 bg-red-50' : 'border-line' }}">
                    @error('name')
                    <p class="text-[12px] text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIM --}}
                <div>
                    <label for="nim"
                           class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                        NIM <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nim" name="nim"
                           value="{{ old('nim') }}"
                           placeholder="245150xxxxxxx"
                           required autocomplete="off" inputmode="numeric"
                           class="w-full h-11 px-4 rounded-xl border bg-white text-[14px] text-ink
                                  placeholder-ink-faint outline-none transition
                                  focus:ring-2 focus:ring-teal/10 focus:border-teal/50
                                  {{ $errors->has('nim') ? 'border-red-300 bg-red-50' : 'border-line' }}">
                    @error('nim')
                    <p class="text-[12px] text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                        Email UB <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nim@student.ub.ac.id"
                           required autocomplete="off"
                           class="w-full h-11 px-4 rounded-xl border bg-white text-[14px] text-ink
                                  placeholder-ink-faint outline-none transition
                                  focus:ring-2 focus:ring-teal/10 focus:border-teal/50
                                  {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-line' }}">
                    <p class="text-[11px] text-ink-faint mt-1.5">
                        <i class="fas fa-info-circle mr-1"></i>
                        Hanya email <span class="font-semibold text-ink-muted">@student.ub.ac.id</span>
                    </p>
                    @error('email')
                    <p class="text-[12px] text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password"
                           class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter"
                               required autocomplete="new-password"
                               oninput="checkStrength(this.value)"
                               class="w-full h-11 px-4 pr-11 rounded-xl border border-line bg-white
                                      text-[14px] text-ink placeholder-ink-faint outline-none transition
                                      focus:ring-2 focus:ring-teal/10 focus:border-teal/50
                                      {{ $errors->has('password') ? 'border-red-300 bg-red-50' : 'border-line' }}">
                        <button type="button" onclick="togglePwd()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 flex items-center justify-center
                                       text-ink-faint hover:text-ink transition cursor-pointer bg-transparent border-0">
                            <i id="eye-icon" class="fas fa-eye text-[13px]"></i>
                        </button>
                    </div>

                    {{-- Strength bar --}}
                    <div class="flex gap-1 mt-2">
                        <div id="s1" class="h-[3px] flex-1 rounded-full bg-line transition-all duration-300"></div>
                        <div id="s2" class="h-[3px] flex-1 rounded-full bg-line transition-all duration-300"></div>
                        <div id="s3" class="h-[3px] flex-1 rounded-full bg-line transition-all duration-300"></div>
                        <div id="s4" class="h-[3px] flex-1 rounded-full bg-line transition-all duration-300"></div>
                    </div>
                    <p id="strength-text" class="text-[11px] text-ink-faint mt-1 h-4"></p>

                    @error('password')
                    <p class="text-[12px] text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="relative w-full h-12 mt-1 overflow-hidden rounded-xl
                               text-white text-[14px] font-semibold tracking-wide
                               transition hover:opacity-90 active:scale-[0.99] cursor-pointer border-0"
                        style="background: linear-gradient(135deg, #085240, #026D78)">
                    <i class="fas fa-user-plus mr-2 text-[12px]"></i>Buat Akun
                    <span class="absolute bottom-0 left-0 right-0 h-[2.5px]"
                          style="background: linear-gradient(90deg,#9AB34C,#7AB2B2)"></span>
                </button>
            </form>

            {{-- Footer --}}
            <p class="mt-6 text-center text-[13px] text-ink-faint">
                Sudah punya akun?
                <a href="{{ route('login') }}"
                   class="font-semibold no-underline transition"
                   style="color:#085240"
                   onmouseover="this.style.color='#9AB34C'"
                   onmouseout="this.style.color='#085240'">
                    Masuk di sini
                </a>
            </p>

            <p class="mt-6 text-center text-[11px] text-ink-faint/60">
                © {{ date('Y') }} KBMDSI · Universitas Brawijaya
            </p>

        </div>
    </main>

    <script>
        function togglePwd() {
            const inp  = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (inp.type === 'password') {
                inp.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                inp.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        const levels = [
            { label: '',               colors: [] },
            { label: 'Terlalu lemah',  colors: ['#e24b4a'] },
            { label: 'Lemah',          colors: ['#ef9f27','#ef9f27'] },
            { label: 'Cukup',          colors: ['#9AB34C','#9AB34C','#9AB34C'] },
            { label: 'Kuat',           colors: ['#085240','#085240','#085240','#085240'] },
        ];

        function checkStrength(v) {
            let score = 0;
            if (v.length >= 8) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/[0-9]/.test(v)) score++;
            if (/[^a-zA-Z0-9]/.test(v)) score++;

            const lvl  = v.length === 0 ? 0 : Math.max(1, score);
            const segs = ['s1','s2','s3','s4'];
            segs.forEach((id, i) => {
                document.getElementById(id).style.background = levels[lvl].colors[i] || '#dbe8e5';
            });

            const el   = document.getElementById('strength-text');
            const clrs = ['','#8fada6','#e24b4a','#7d9239','#085240'];
            el.textContent = levels[lvl].label;
            el.style.color = clrs[lvl] || '';
        }
    </script>
</body>
</html>