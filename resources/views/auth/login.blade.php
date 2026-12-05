<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-white">Masuk ke Akun</h2>
        <p class="mt-1 text-xs text-slate-400">Gunakan email dan kata sandi yang telah terdaftar</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">
                Alamat Email
            </label>
            <input id="email"
                   class="block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-semibold text-slate-300">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-amber-400 hover:text-amber-300 transition" href="{{ route('password.request') }}">
                        Lupa sandi?
                    </a>
                @endif
            </div>

            <input id="password"
                   class="block w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-500/20"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded border-slate-700 bg-slate-800 text-red-600 shadow-sm focus:ring-red-500"
                       name="remember">
                <span class="ms-2 text-xs text-slate-400 select-none">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full flex items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 hover:shadow-red-600/50 focus:outline-none focus:ring-2 focus:ring-amber-500">
                Masuk (Log In)
            </button>
        </div>

        <div class="pt-4 border-t border-slate-800 text-center">
            <p class="text-xs text-slate-400">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="font-bold text-amber-400 hover:text-amber-300 transition">
                    Daftar Akun Baru &rarr;
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
