<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ABSENSI KBMDSI')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'display': ['"Fraunces"', 'serif'],
                        'sans': ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        forest:  { DEFAULT: '#085240', dark: '#063b2e', light: '#0a6b52' },
                        teal:    { DEFAULT: '#026D78', dark: '#015760', light: '#037a87' },
                        ocean:   { DEFAULT: '#09637E', dark: '#074f65', light: '#0a7494' },
                        lime:    { DEFAULT: '#9AB34C', dark: '#7d9239', light: '#adc25e' },
                        mist:    { DEFAULT: '#7AB2B2', dark: '#609090', light: '#93c3c3' },
                        sky:     { DEFAULT: '#9CD5FF', dark: '#7ec2f5', light: '#b4e0ff' },
                        surface: '#f4f7f6',
                        line:    '#dbe8e5',
                        ink:     { DEFAULT: '#1a2e28', muted: '#4a6b62', faint: '#8fada6' },
                    },
                }
            }
        }
    </script>

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── Badge status absensi ── */
        .badge-hadir       { background:#ecfdf5; color:#065f46; border:1px solid #6ee7b7; }
        .badge-izin        { background:#eff6ff; color:#1e40af; border:1px solid #93c5fd; }
        .badge-alpha       { background:#fef2f2; color:#991b1b; border:1px solid #fca5a5; }
        .badge-menunggu    { background:#fefce8; color:#854d0e; border:1px solid #fde047; }
        .badge-disetujui   { background:#ecfdf5; color:#065f46; border:1px solid #6ee7b7; }
        .badge-ditolak     { background:#fef2f2; color:#991b1b; border:1px solid #fca5a5; }

        /* ── Navbar active ── */
        .nav-item.active { color:#085240; }
        .nav-item.active .nav-dot { opacity:1; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width:5px; height:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:#dbe8e5; border-radius:99px; }

        /* ── Animations ── */
        @keyframes slideDown {
            from { opacity:0; transform:translateY(-8px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(12px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .anim-slide-down { animation: slideDown 0.3s ease forwards; }
        .anim-fade-up    { animation: fadeUp 0.4s ease forwards; }

        [x-cloak] { display: none !important; }

        /* ── Flash fade ── */
        .flash-fade { transition: opacity 0.5s ease; }
    </style>

    @stack('styles')
</head>
<body class="bg-surface text-ink min-h-screen flex flex-col">

    {{-- ══════════════════════════════════════
         TOP NAVBAR
    ══════════════════════════════════════ --}}
    <header class="sticky top-0 z-50 bg-forest shadow-md"
            x-data="{ mobileOpen: false, profileOpen: false }">

        {{-- Accent line bottom --}}
        <div class="absolute bottom-0 left-0 right-0 h-[2px] bg-gradient-to-r from-lime via-mist to-sky opacity-60"></div>

        <div class="max-w-screen-2xl mx-auto px-4 md:px-6">
            <div class="flex items-center h-16 gap-6">

                {{-- ── Brand ── --}}
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-2.5 shrink-0 no-underline group">
                    <div class="w-8 h-8 rounded-lg bg-lime/20 border border-lime/30 flex items-center justify-center group-hover:bg-lime/30 transition">
                        <i class="fas fa-leaf text-lime text-sm"></i>
                    </div>
                    <div class="hidden sm:block">
                        <div class="text-[13px] font-semibold text-white tracking-wide leading-none">KBMDSI</div>
                        <div class="text-[9px] font-light text-white/40 tracking-widest uppercase mt-[2px]">Absensi Piket</div>
                    </div>
                </a>

                {{-- ── Desktop Nav ── --}}
                <nav class="hidden md:flex items-center gap-1 flex-1">

                    <a href="{{ route('dashboard') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('dashboard*') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-th-large text-[12px]"></i>
                        Dashboard
                    </a>

                    @auth
                    @if(auth()->user()->isAdmin())
                    {{-- Admin menu --}}
                    <a href="{{ route('admin.absensi.index') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('admin.absensi*') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-clipboard-list text-[12px]"></i>
                        Rekap Absensi
                    </a>

                    <a href="{{ route('jadwal.index') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('jadwal*') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-calendar-alt text-[12px]"></i>
                        Jadwal Piket
                    </a>

                    <a href="{{ route('admin.izin.index') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('admin.izin*') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-envelope-open-text text-[12px]"></i>
                        Pengajuan Izin
                        @php $pendingIzin = \App\Models\Izin::where('status', 'menunggu')->count(); @endphp
                        @if($pendingIzin > 0)
                        <span class="ml-1 bg-lime text-forest text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $pendingIzin }}</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.anggota.index') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('admin.anggota*') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-users text-[12px]"></i>
                        Data Anggota
                    </a>

                    @else
                    {{-- Anggota menu --}}
                    <a href="{{ route('absensi.create') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('absensi.create') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-camera text-[12px]"></i>
                        Absen Piket
                    </a>

                    <a href="{{ route('absensi.riwayat') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('absensi.riwayat') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-history text-[12px]"></i>
                        Riwayat Kehadiran
                    </a>

                    <a href="{{ route('izin.create') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('izin.create') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-file-alt text-[12px]"></i>
                        Ajukan Izin
                    </a>

                    <a href="{{ route('jadwal.index') }}"
                       class="nav-item flex items-center gap-2 px-3 py-2 rounded-lg text-[13px] font-medium no-underline transition-all duration-150
                              {{ request()->routeIs('jadwal.index') ? 'bg-white/10 text-white active' : 'text-white/60 hover:text-white hover:bg-white/[0.07]' }}">
                        <i class="fas fa-calendar-week text-[12px]"></i>
                        Jadwal Piket
                    </a>
                    @endif
                    @endauth

                </nav>

                {{-- ── Right side: User menu ── --}}
                @auth
                <div class="ml-auto flex items-center gap-3">

                    {{-- User dropdown --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg bg-white/[0.08] border border-white/10
                                       hover:bg-white/[0.14] transition-all duration-150 cursor-pointer">
                            <div class="w-6 h-6 rounded-full bg-lime/30 flex items-center justify-center shrink-0">
                                <span class="text-[11px] font-bold text-lime">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                                </span>
                            </div>
                            <span class="hidden sm:block text-[12px] font-medium text-white/80 max-w-[120px] truncate">
                                {{ auth()->user()->name ?? '' }}
                            </span>
                            <i class="fas fa-chevron-down text-[9px] text-white/40 transition-transform duration-200"
                               :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open"
                             x-cloak
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="absolute right-0 top-full mt-2 w-52 bg-white rounded-xl shadow-xl border border-line overflow-hidden z-50">

                            {{-- User info --}}
                            <div class="px-4 py-3 bg-forest/5 border-b border-line">
                                <p class="text-[12px] font-semibold text-ink truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-ink-faint mt-0.5">
                                    {{ auth()->user()->isAdmin() ? 'Admin / Sekretaris' : 'Anggota KBMDSI' }}
                                </p>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-[12px] text-ink-muted hover:bg-surface hover:text-ink transition no-underline">
                                <i class="fas fa-user-circle w-4 text-center text-ink-faint"></i>
                                Edit Profil
                            </a>

                            <div class="border-t border-line my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-2.5 text-[12px] text-red-500
                                               hover:bg-red-50 transition cursor-pointer border-0 bg-transparent text-left">
                                    <i class="fas fa-sign-out-alt w-4 text-center"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth

                {{-- ── Mobile hamburger ── --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="md:hidden ml-auto p-2 rounded-lg text-white/60 hover:text-white hover:bg-white/10 transition cursor-pointer border-0 bg-transparent">
                    <i class="fas fa-bars text-sm"></i>
                </button>

            </div>
        </div>

        {{-- ── Mobile Nav ── --}}
        <div x-show="mobileOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden border-t border-white/10 bg-forest/95 backdrop-blur-sm px-4 py-3 space-y-1">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('dashboard*') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-th-large w-4 text-center"></i> Dashboard
            </a>

            @auth
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.absensi.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('absensi*') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-clipboard-list w-4 text-center"></i> Rekap Absensi
            </a>
            <a href="{{ route('jadwal.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('jadwal*') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-calendar-alt w-4 text-center"></i> Jadwal Piket
            </a>
            <a href="{{ route('admin.izin.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('izin*') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-envelope-open-text w-4 text-center"></i> Pengajuan Izin
            </a>
            <a href="{{ route('admin.anggota.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('admin.anggota*') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-users w-4 text-center"></i> Data Anggota
            </a>
            @else
            <a href="{{ route('absensi.create') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('absensi.create') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-camera w-4 text-center"></i> Absen Piket
            </a>
            <a href="{{ route('absensi.riwayat') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('absensi.riwayat') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-history w-4 text-center"></i> Riwayat Kehadiran
            </a>
            <a href="{{ route('izin.create') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('izin.create') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-file-alt w-4 text-center"></i> Ajukan Izin
            </a>
            <a href="{{ route('jadwal.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] no-underline transition
                      {{ request()->routeIs('jadwal.index') ? 'bg-white/10 text-white font-medium' : 'text-white/60 hover:text-white' }}">
                <i class="fas fa-calendar-week w-4 text-center"></i> Jadwal Piket
            </a>
            @endif

            <div class="border-t border-white/10 my-2 pt-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-[13px] text-red-400
                                   hover:bg-red-500/10 transition cursor-pointer border-0 bg-transparent text-left">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i> Keluar
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </header>

    {{-- ══════════════════════════════════════
         PAGE CONTENT
    ══════════════════════════════════════ --}}
    <main class="flex-1 max-w-screen-2xl w-full mx-auto px-4 md:px-8 py-7">

        {{-- Flash Messages --}}
        @if(session('success'))
        <div id="flash-success"
             class="flash-fade flex items-center gap-3 rounded-xl px-4 py-3 text-[13px] mb-5
                    bg-emerald-50 text-emerald-800 border border-emerald-200">
            <i class="fas fa-check-circle text-emerald-500 shrink-0"></i>
            {{ session('success') }}
            <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600 border-0 bg-transparent cursor-pointer">
                <i class="fas fa-times text-[11px]"></i>
            </button>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('flash-success');
                if (el) { el.style.opacity = '0'; setTimeout(() => el.remove(), 500); }
            }, 4000);
        </script>
        @endif

        @if(session('error'))
        <div class="flex items-center gap-3 rounded-xl px-4 py-3 text-[13px] mb-5
                    bg-red-50 text-red-800 border border-red-200">
            <i class="fas fa-exclamation-circle text-red-400 shrink-0"></i>
            {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="flex items-start gap-3 rounded-xl px-4 py-3 text-[13px] mb-5
                    bg-amber-50 text-amber-800 border border-amber-200">
            <i class="fas fa-triangle-exclamation text-amber-400 shrink-0 mt-0.5"></i>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    {{-- ── Footer ── --}}
    <footer class="border-t border-line bg-white py-3 px-6">
        <div class="max-w-screen-2xl mx-auto flex items-center justify-between">
            <p class="text-[11px] text-ink-faint">
                © {{ date('Y') }} KBMDSI — Keluarga Besar Mahasiswa Departemen Sistem Informasi
            </p>
            <p class="text-[11px] text-ink-faint">Universitas Brawijaya</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>