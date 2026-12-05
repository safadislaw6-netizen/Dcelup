<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    Edit Akun Pengelola: {{ $user->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Perbarui informasi akun, peran, atau atur ulang kata sandi pengelola outlet.
                </p>
            </div>

            <a href="{{ route('admin.users.index') }}"
               class="inline-flex w-fit items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                    <p class="font-bold">Periksa kembali data akun berikut:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-bold text-slate-800 dark:text-slate-200">
                            Nama Lengkap
                        </label>
                        <input id="name"
                               name="name"
                               type="text"
                               required
                               maxlength="255"
                               value="{{ old('name', $user->name) }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-bold text-slate-800 dark:text-slate-200">
                            Email Login
                        </label>
                        <input id="email"
                               name="email"
                               type="email"
                               required
                               maxlength="255"
                               value="{{ old('email', $user->email) }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    </div>

                    <div>
                        <label for="role" class="mb-1.5 block text-sm font-bold text-slate-800 dark:text-slate-200">
                            Peran Akun
                        </label>
                        <select id="role"
                                name="role"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            <option value="{{ \App\Models\User::ROLE_OUTLET_MANAGER }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_OUTLET_MANAGER)>
                                Pengelola Outlet (Kelola Pesanan, Produk &amp; Stok)
                            </option>
                            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_ADMIN)>
                                Administrator (Akses Penuh Outlet &amp; Pengelola)
                            </option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-bold text-slate-800 dark:text-slate-200">
                                Kata Sandi Baru <span class="text-xs font-normal text-slate-500">(Opsional)</span>
                            </label>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   autocomplete="new-password"
                                   placeholder="Kosongkan jika tidak diganti"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-bold text-slate-800 dark:text-slate-200">
                                Konfirmasi Kata Sandi Baru
                            </label>
                            <input id="password_confirmation"
                                   name="password_confirmation"
                                   type="password"
                                   autocomplete="new-password"
                                   placeholder="Ulangi kata sandi baru"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5 dark:border-slate-800">
                        <a href="{{ route('admin.users.index') }}"
                           class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            Batal
                        </a>
                        <button type="submit"
                                class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                            Perbarui Akun
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
