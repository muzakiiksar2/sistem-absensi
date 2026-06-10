{{-- resources/views/data/data-pengguna.blade.php --}}
@extends('layouts.app')
@section('title', 'Data Anggota — KBMDSI')

@section('content')

<div class="flex items-start justify-between mb-6">
    <div>
        <p class="text-[11px] font-semibold tracking-[0.1em] uppercase text-teal/70 mb-1">
            <i class="fas fa-users mr-1.5"></i>Data Master
        </p>
        <h1 class="text-2xl font-light text-ink" style="font-family:'Fraunces',serif;">
            Data Anggota KBMDSI
        </h1>
    </div>

    {{-- Tambah anggota --}}
    <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
            class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-forest text-white
                   text-[13px] font-semibold hover:bg-forest-dark transition shadow-sm cursor-pointer border-0">
        <i class="fas fa-user-plus text-[11px]"></i> Tambah Anggota
    </button>
</div>

{{-- Filter & Search --}}
<form method="GET" action="{{ route('admin.anggota.index') }}"
      class="flex items-center gap-3 mb-5 flex-wrap">
    <div class="relative flex-1 min-w-[200px]">
        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-ink-faint text-[12px]"></i>
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama, NIM, atau email..."
               class="w-full h-10 pl-9 pr-4 rounded-xl border border-line bg-white text-[13px] text-ink
                      placeholder-ink-faint focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
    </div>
    <select name="role"
            class="h-10 px-3 rounded-xl border border-line bg-white text-[13px] text-ink
                   focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
        <option value="">Semua Role</option>
        <option value="user"  {{ request('role') === 'user'  ? 'selected' : '' }}>Anggota</option>
        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
    <button type="submit"
            class="h-10 px-4 bg-forest text-white text-[13px] font-medium rounded-xl
                   hover:bg-forest-dark transition cursor-pointer border-0">
        <i class="fas fa-filter mr-1.5"></i>Filter
    </button>
    @if(request('search') || request('role'))
    <a href="{{ route('admin.anggota.index') }}"
       class="h-10 px-4 border border-line rounded-xl text-[13px] text-ink-muted no-underline
              hover:bg-surface transition flex items-center">
        <i class="fas fa-times mr-1.5"></i>Reset
    </a>
    @endif
</form>

{{-- Tabel --}}
<div class="bg-white rounded-xl border border-line overflow-hidden">
    @if($users->isEmpty())
    <div class="py-16 text-center text-ink-faint">
        <i class="fas fa-users text-4xl mb-3 opacity-30 block"></i>
        <p class="text-[14px] font-medium text-ink-muted mb-1">Tidak ada data anggota</p>
        <p class="text-[12px]">
            {{ request('search') ? 'Coba kata kunci lain' : 'Belum ada anggota terdaftar' }}
        </p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-[13px]">
            <thead>
                <tr class="bg-surface border-b border-line">
                    <th class="text-left px-6 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Anggota</th>
                    <th class="text-left px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">NIM</th>
                    <th class="text-left px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Email</th>
                    <th class="text-left px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Role</th>
                    <th class="text-left px-4 py-3 text-[11px] font-semibold text-ink-faint uppercase tracking-wide">Bergabung</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @foreach($users as $user)
                <tr class="hover:bg-surface/60 transition group">
                    <td class="px-6 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-[12px] font-bold text-white"
                                 style="background: linear-gradient(135deg, #085240, #026D78)">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-ink">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5 text-ink-muted font-light">{{ $user->nim ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-ink-muted font-light">{{ $user->email }}</td>
                    <td class="px-4 py-3.5">
                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full
                                     {{ $user->isAdmin()
                                        ? 'bg-forest/10 text-forest'
                                        : 'bg-teal/10 text-teal' }}">
                            {{ $user->isAdmin() ? 'Admin' : 'Anggota' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-ink-muted font-light">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-2 justify-end opacity-0 group-hover:opacity-100 transition">
                            {{-- Edit --}}
                            <button onclick="openEdit({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->nim }}', '{{ $user->email }}', '{{ $user->role }}')"
                                    class="w-8 h-8 rounded-lg border border-line bg-white text-ink-muted
                                           hover:border-teal/40 hover:text-teal hover:bg-teal/5
                                           transition cursor-pointer flex items-center justify-center text-[12px]">
                                <i class="fas fa-pen"></i>
                            </button>
                            {{-- Hapus --}}
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('admin.anggota.destroy', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus anggota {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-8 h-8 rounded-lg border border-red-200 bg-red-50 text-red-400
                                               hover:bg-red-500 hover:text-white hover:border-red-500
                                               transition cursor-pointer flex items-center justify-center text-[12px]">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-line flex items-center justify-between">
        <p class="text-[12px] text-ink-faint">
            Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} anggota
        </p>
        {{ $users->links() }}
    </div>
    @endif
    @endif
</div>

{{-- ══ Modal Tambah Anggota ══ --}}
<div id="modal-tambah"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="h-1 w-full" style="background:linear-gradient(90deg,#085240,#026D78,#9AB34C)"></div>
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="text-[15px] font-semibold text-ink">
                <i class="fas fa-user-plus text-forest mr-2"></i>Tambah Anggota
            </h3>
            <button onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                    class="w-8 h-8 rounded-xl border border-line flex items-center justify-center
                           text-ink-faint hover:text-ink hover:bg-surface transition cursor-pointer border bg-transparent text-[12px]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" required placeholder="Nama lengkap"
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">NIM *</label>
                <input type="text" name="nim" required placeholder="245150xxxxxxx"
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Email *</label>
                <input type="email" name="email" required placeholder="nim@student.ub.ac.id"
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Role *</label>
                <select name="role" required
                        class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                               focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white">
                    <option value="user">Anggota</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Password *</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter"
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="flex items-center gap-2 px-5 py-2.5 bg-forest text-white text-[13px] font-semibold
                               rounded-xl hover:bg-forest-dark transition cursor-pointer border-0">
                    <i class="fas fa-save"></i> Simpan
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

{{-- ══ Modal Edit Anggota ══ --}}
<div id="modal-edit"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="h-1 w-full" style="background:linear-gradient(90deg,#085240,#026D78,#9AB34C)"></div>
        <div class="px-6 py-4 border-b border-line flex items-center justify-between">
            <h3 class="text-[15px] font-semibold text-ink">
                <i class="fas fa-pen text-teal mr-2"></i>Edit Anggota
            </h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')"
                    class="w-8 h-8 rounded-xl border border-line flex items-center justify-center
                           text-ink-faint hover:text-ink hover:bg-surface transition cursor-pointer border bg-transparent text-[12px]">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="form-edit" action="" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" id="edit-name" required
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">NIM *</label>
                <input type="text" name="nim" id="edit-nim" required
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Email *</label>
                <input type="email" name="email" id="edit-email" required
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">Role *</label>
                <select name="role" id="edit-role"
                        class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                               focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10 bg-white">
                    <option value="user">Anggota</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-ink-muted uppercase tracking-wide mb-1.5">
                    Password Baru
                    <span class="text-ink-faint font-normal normal-case">(kosongkan jika tidak diubah)</span>
                </label>
                <input type="password" name="password" placeholder="Minimal 8 karakter"
                       class="w-full h-10 px-3 rounded-xl border border-line text-[13px] text-ink
                              focus:outline-none focus:border-teal/50 focus:ring-2 focus:ring-teal/10">
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="flex items-center gap-2 px-5 py-2.5 bg-teal text-white text-[13px] font-semibold
                               rounded-xl hover:bg-teal-dark transition cursor-pointer border-0">
                    <i class="fas fa-save"></i> Update
                </button>
                <button type="button"
                        onclick="document.getElementById('modal-edit').classList.add('hidden')"
                        class="px-4 py-2.5 border border-line rounded-xl text-[13px] text-ink-muted
                               hover:bg-surface transition cursor-pointer border bg-transparent">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openEdit(id, name, nim, email, role) {
        document.getElementById('edit-name').value  = name;
        document.getElementById('edit-nim').value   = nim;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-role').value  = role;
        document.getElementById('form-edit').action = '/admin/anggota/' + id;
        document.getElementById('modal-edit').classList.remove('hidden');
    }
</script>
@endpush