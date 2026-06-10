<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — KBMDSI Absensi</title>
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
                        forest: { DEFAULT: '#085240', dark: '#063b2e', light: '#0a6b52' },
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
            bottom: -120px; left: -60px;
            width: 280px; height: 280px;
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

        {{-- Accent bar atas --}}
        <div class="absolute top-0 left-0 right-0 h-[3px]"
             style="background: linear-gradient(90deg, #9AB34C, #7AB2B2, #9CD5FF)"></div>

        {{-- Brand --}}
        <div class="flex items-center gap-3 relative z-10">
            <div class="w-12 h-12 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center">
                <i class="fas fa-leaf text-lime text-lg"></i>
            </div>
            <div>
                <div class="text-[15px] font-semibold tracking-wide text-white"
                     style="font-family:'Fraunces',serif;">
                    KBMDSI
                </div>
                <div class="text-[11px] font-light text-white/40 tracking-widest mt-[1px]">
                    Sistem Absensi Piket
                </div>
            </div>
        </div>

        {{-- Headline --}}
        <div class="relative z-10">
            <h1 class="text-[clamp(2rem,3vw,2.7rem)] leading-[1.2] font-light mb-4 text-white"
                style="font-family:'Fraunces',serif;">
                Absensi Piket<br>
                <em class="italic font-light" style="color:#9CD5FF">Sekretariat</em><br>
                KBMDSI
            </h1>
            <p class="text-[13px] leading-[1.8] text-white/45 max-w-[280px] font-light">
                Sistem absensi digital untuk anggota Keluarga Besar Mahasiswa Departemen Sistem Informasi Universitas Brawijaya.
            </p>
        </div>

        {{-- Feature list --}}
        <div class="relative z-10 flex flex-col gap-3">
            @foreach([
                ['fa-camera',        'Absen dengan foto kehadiran'],
                ['fa-history',       'Pantau riwayat absensi kapan saja'],
                ['fa-file-alt',      'Ajukan izin ketidakhadiran'],
                ['fa-calendar-week', 'Lihat jadwal piket'],
            ] as [$icon, $label])
            <div class="flex items-center gap-3 text-[13px] text-white/50 font-light">
                <span class="w-7 h-7 rounded-lg bg-white/[0.07] flex items-center justify-center shrink-0">
                    <i class="fas {{ $icon }} text-lime text-[11px]"></i>
                </span>
                {{ $label }}
            </div>
            @endforeach
        </div>
    </aside>

    {{-- ── Panel Kanan ── --}}
    <main class="flex items-center justify-center p-8 pt-16 md:pt-8 bg-surface">
        <div class="w-full max-w-[380px]">

            {{-- Mobile brand --}}
            <div class="flex items-center gap-2 mb-8 md:hidden">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                     style="background:#085240">
                    <i class="fas fa-leaf text-lime text-sm"></i>
                </div>
                <span class="text-[14px] font-semibold text-ink" style="font-family:'Fraunces',serif;">KBMDSI</span>
            </div>

            {{-- Header --}}
            <div class="mb-8">
                <p class="text-[11px] font-semibold tracking-[0.12em] uppercase mb-2" style="color:#9AB34C">
                    Absensi Piket
                </p>
                <h2 class="text-[1.8rem] font-light text-ink leading-[1.2]"
                    style="font-family:'Fraunces',serif;">
                    Selamat datang
                </h2>
                <p class="text-[13px] text-ink-faint mt-1 font-light">Masuk untuk mencatat kehadiranmu</p>
            </div>

            {{-- Alert sukses --}}
            @if(session('success'))
            <div id="flash-success"
                 class="flex items-center gap-2 rounded-xl px-4 py-3 text-[13px] mb-5
                        bg-emerald-50 text-emerald-800 border border-emerald-200">
                <i class="fas fa-check-circle text-emerald-500 shrink-0"></i>
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    const el = document.getElementById('flash-success');
                    if (el) { el.style.opacity = '0'; el.style.transition = 'opacity .5s'; }
                }, 3000);
            </script>
            @endif

            {{-- Alert error --}}
            @if(session('error'))
            <div class="flex items-center gap-2 rounded-xl px-4 py-3 text-[13px] mb-5
                        bg-red-50 text-red-800 border border-red-200">
                <i class="fas fa-exclamation-circle text-red-400 shrink-0"></i>
                {{ session('error') }}
            </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email"
                           class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                        Email
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           placeholder="nim@student.ub.ac.id"
                           required autocomplete="email"
                           class="w-full h-11 px-4 rounded-xl border border-line bg-white
                                  text-[14px] text-ink placeholder-ink-faint outline-none
                                  transition focus:border-teal/50 focus:ring-2 focus:ring-teal/10
                                  {{ $errors->has('email') ? 'border-red-300 bg-red-50' : '' }}">
                    @error('email')
                    <p class="text-[12px] text-red-500 mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password"
                           class="block text-[12px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password"
                               placeholder="••••••••"
                               required autocomplete="current-password"
                               class="w-full h-11 px-4 pr-11 rounded-xl border border-line bg-white
                                      text-[14px] text-ink placeholder-ink-faint outline-none
                                      transition focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
                        <button type="button"
                                onclick="togglePwd()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 flex items-center justify-center
                                       text-ink-faint hover:text-ink transition cursor-pointer bg-transparent border-0">
                            <i id="eye-icon" class="fas fa-eye text-[13px]"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="relative w-full h-12 mt-2 overflow-hidden rounded-xl
                               text-white text-[14px] font-semibold tracking-wide
                               transition hover:opacity-90 active:scale-[0.99] cursor-pointer border-0"
                        style="background: linear-gradient(135deg, #085240, #026D78)">
                    <i class="fas fa-arrow-right-to-bracket mr-2 text-[12px]"></i>Masuk
                    {{-- Lime underbar --}}
                    <span class="absolute bottom-0 left-0 right-0 h-[2.5px]"
                          style="background: linear-gradient(90deg,#9AB34C,#7AB2B2)"></span>
                </button>
            </form>

            {{-- Footer --}}
            <p class="mt-6 text-center text-[13px] text-ink-faint">
                Belum punya akun?
                <a href="{{ route('auth.register') }}"
                   class="font-semibold no-underline transition"
                   style="color:#085240"
                   onmouseover="this.style.color='#9AB34C'"
                   onmouseout="this.style.color='#085240'">
                    Daftar sekarang
                </a>
            </p>

            {{-- Copyright --}}
            <p class="mt-8 text-center text-[11px] text-ink-faint/60">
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
    </script>
</body>
</html>