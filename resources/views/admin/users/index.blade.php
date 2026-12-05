<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    Manajemen Pengelola Outlet
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Tambah dan kelola akun operator pengelola outlet untuk memproses pesanan dan stok produk harian.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Pengelola Outlet
                </a>
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    &larr; Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Ringkasan Statistik Akun Pengelola --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Akun Pengelola</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['total_staff'] }}</p>
                </div>
                <div class="rounded-2xl border border-cyan-200 bg-cyan-50/50 p-5 shadow-sm dark:border-cyan-500/30 dark:bg-cyan-950/20 dark:shadow-xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-cyan-800 dark:text-cyan-400">Pengelola Outlet</p>
                    <p class="mt-2 text-3xl font-extrabold text-cyan-900 dark:text-cyan-300">{{ $stats['outlet_managers'] }}</p>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-5 shadow-sm dark:border-amber-500/30 dark:bg-amber-950/20 dark:shadow-xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-800 dark:text-amber-400">Administrator</p>
                    <p class="mt-2 text-3xl font-extrabold text-amber-900 dark:text-amber-300">{{ $stats['admins'] }}</p>
                </div>
            </div>

            {{-- Filter & Pencarian --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.users.index') }}"
                           class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ empty($roleFilter) ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-sm' : 'border border-slate-300 bg-slate-100 text-slate-700 hover:bg-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                            Semua Staf
                        </a>
                        <a href="{{ route('admin.users.index', ['role' => \App\Models\User::ROLE_OUTLET_MANAGER]) }}"
                           class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $roleFilter === \App\Models\User::ROLE_OUTLET_MANAGER ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-sm' : 'border border-slate-300 bg-slate-100 text-slate-700 hover:bg-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                            Pengelola Outlet
                        </a>
                        <a href="{{ route('admin.users.index', ['role' => \App\Models\User::ROLE_ADMIN]) }}"
                           class="rounded-xl px-3.5 py-2 text-xs font-bold transition {{ $roleFilter === \App\Models\User::ROLE_ADMIN ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-sm' : 'border border-slate-300 bg-slate-100 text-slate-700 hover:bg-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                            Administrator
                        </a>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="search"
                               name="search"
                               value="{{ $search }}"
                               placeholder="Cari nama atau email..."
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 sm:w-64 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        <button type="submit"
                                class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white transition hover:bg-slate-800 dark:bg-amber-500 dark:text-slate-950 dark:hover:bg-amber-400">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Akun Pengelola --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                @if ($users->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                            <thead class="bg-slate-50 dark:bg-slate-950/80">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Nama</th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Email</th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Peran</th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Status</th>
                                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Dibuat</th>
                                    <th class="px-5 py-3.5 text-center text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                                @foreach ($users as $staff)
                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-bold text-slate-900 dark:text-white">
                                            {{ $staff->name }}
                                            @if ((int) $staff->id === (int) auth()->id())
                                                <span class="ml-1.5 rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">Anda</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 dark:text-slate-300">
                                            {{ $staff->email }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex rounded-full border px-2.5 py-1 text-xs font-bold {{ $staff->isAdmin() ? 'border-amber-300 bg-amber-100 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300' : 'border-cyan-300 bg-cyan-100 text-cyan-800 dark:border-cyan-500/30 dark:bg-cyan-500/10 dark:text-cyan-300' }}">
                                                {{ $staff->roleLabel() }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <span class="inline-flex rounded-full border border-emerald-300 bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
                                                Aktif &amp; Terverifikasi
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500 dark:text-slate-400">
                                            {{ $staff->created_at?->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-center text-sm">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('admin.users.edit', $staff) }}"
                                                   class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                                    Edit
                                                </a>
                                                @if ((int) $staff->id !== (int) auth()->id())
                                                    <form method="POST"
                                                          action="{{ route('admin.users.destroy', $staff) }}"
                                                          onsubmit="return confirm('Yakin ingin menghapus akun pengelola {{ $staff->name }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="rounded-lg border border-red-300 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white dark:border-red-500/30 dark:bg-red-950/40 dark:text-red-300 dark:hover:bg-red-600 dark:hover:text-white">
                                                            Hapus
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

                    @if ($users->hasPages())
                        <div class="border-t border-slate-200 px-5 py-4 dark:border-slate-800">
                            {{ $users->links() }}
                        </div>
                    @endif
                @else
                    <div class="px-6 py-14 text-center">
                        <p class="text-sm font-bold text-slate-700 dark:text-slate-300">
                            Belum ada akun pengelola outlet yang sesuai.
                        </p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            Klik tombol <strong>Tambah Pengelola Outlet</strong> untuk membuat akun baru.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
