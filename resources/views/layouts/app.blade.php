<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? "D'Celup Chicken Crispy" }}</title>

    {{-- Script Pencegah Kedipan Tema (Anti-Flicker Script) --}}
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-red-600 selection:text-white dark:bg-slate-950 dark:text-slate-100"
      x-data="{
          sidebarOpen: false,
          isDark: localStorage.getItem('theme') !== 'light',
          toggleTheme() {
              this.isDark = !this.isDark;
              if (this.isDark) {
                  document.documentElement.classList.add('dark');
                  document.documentElement.classList.remove('light');
                  localStorage.setItem('theme', 'dark');
              } else {
                  document.documentElement.classList.remove('dark');
                  document.documentElement.classList.add('light');
                  localStorage.setItem('theme', 'light');
              }
          }
      }">

    @php
        $adminPendingCount = $pendingOrdersCount ?? (Auth::check() && Auth::user()->isStaff() ? \App\Models\Order::where('status', 'pending')->count() : 0);
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">

        {{-- Mobile Top Bar --}}
        <header class="sticky top-0 z-40 flex h-16 w-full shrink-0 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur lg:hidden dark:border-slate-800 dark:bg-slate-950/95">
            <div class="flex items-center gap-3">
                <button type="button"
                        @click="sidebarOpen = true"
                        class="rounded-xl p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-amber-500 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-white"
                        aria-label="Buka Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="{{ Auth::check() ? route('dashboard') : route('home') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-dcelup.jpg') }}" alt="D'Celup Chicken Crispy" class="h-9 w-9 rounded-xl object-cover ring-1 ring-amber-500/30">
                    <div>
                        <span class="block text-base font-extrabold leading-none tracking-wider text-slate-900 dark:text-white">D'Celup</span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-amber-600 dark:text-amber-400">Chicken Crispy</span>
                    </div>
                </a>
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @if (Auth::user()->isStaff() && $adminPendingCount > 0)
                        <a href="{{ route('admin.orders.index') }}"
                           class="relative inline-flex items-center rounded-lg border border-red-500/30 bg-red-950/40 p-2 text-red-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white shadow-sm ring-1 ring-slate-900">
                                {{ $adminPendingCount }}
                            </span>
                        </a>
                    @endif
                @endauth

                @if (!Auth::check() || !Auth::user()->isStaff())
                    <a href="{{ route('cart.index') }}"
                       class="relative rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-white"
                       aria-label="Keranjang">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835L5.55 6.75m0 0h13.11c.956 0 1.713.862 1.55 1.804l-1.5 8.25a1.5 1.5 0 01-1.475 1.232H8.116a1.5 1.5 0 01-1.475-1.232L5.55 6.75zm2.816 12.75a.75.75 0 100 1.5.75.75 0 000-1.5zm8.25 0a.75.75 0 100 1.5.75.75 0 000-1.5z" />
                        </svg>
                        @if (($customerCartCount ?? 0) > 0)
                            <span class="absolute top-0.5 right-0.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white shadow-sm">
                                {{ $customerCartCount > 99 ? '99+' : $customerCartCount }}
                            </span>
                        @endif
                    </a>
                @endif

                {{-- Theme Switcher Mobile --}}
                <button type="button"
                        @click="toggleTheme()"
                        class="rounded-xl p-2 text-slate-400 hover:bg-slate-900 hover:text-amber-400 focus:outline-none transition"
                        :title="isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
                        aria-label="Ganti Tema">
                    <svg x-show="isDark" class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg x-show="!isDark" x-cloak class="h-5 w-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                @auth
                    {{-- User Dropdown Pop-up Mobile --}}
                    <div class="relative" x-data="{ mobileUserOpen: false }" @click.outside="mobileUserOpen = false" @keydown.escape.window="mobileUserOpen = false">
                        <button type="button"
                                @click="mobileUserOpen = !mobileUserOpen"
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-tr from-red-600 to-amber-600 text-xs font-bold text-white shadow-md focus:outline-none"
                                :aria-expanded="mobileUserOpen"
                                aria-label="Menu Akun">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </button>

                        <div x-cloak
                             x-show="mobileUserOpen"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 top-full mt-2 w-64 origin-top-right rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl backdrop-blur-md z-50 dark:border-slate-800 dark:bg-slate-900/95">
                            
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-2.5 mb-2 dark:border-slate-800/80 dark:bg-slate-950/60">
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-bold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                                    <p class="truncate text-[11px] text-slate-600 dark:text-slate-400">{{ Auth::user()->email }}</p>
                                    <span class="mt-1 inline-flex items-center rounded border px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider {{ Auth::user()->isStaff() ? 'border-amber-300 bg-amber-100 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400' : 'border-emerald-300 bg-emerald-100 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-400' }}">
                                        {{ Auth::user()->roleLabel() }}
                                    </span>
                                </div>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Profil Akun</span>
                            </a>

                            @if (!Auth::user()->isStaff())
                                <a href="{{ route('addresses.index') }}"
                                   class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                    <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Alamat Saya</span>
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}"
                                   class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                    <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Dashboard Bisnis</span>
                                </a>

                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.store.edit') }}"
                                       class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                        <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Alamat Outlet Toko</span>
                                    </a>
                                @endif
                            @endif

                            <div class="my-1.5 border-t border-slate-200 dark:border-slate-800/80"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-600/20 dark:hover:text-red-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>Keluar (Logout)</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </header>

        {{-- Mobile Backdrop --}}
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden"
             style="display: none;">
        </div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200 bg-white text-slate-800 transition-transform duration-300 ease-in-out lg:static lg:h-screen lg:w-64 lg:shrink-0 lg:sticky lg:top-0 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-200">

            {{-- Brand / Logo --}}
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 px-5 dark:border-slate-800/80">
                <a href="{{ Auth::check() ? route('dashboard') : route('home') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-dcelup.jpg') }}" alt="D'Celup Chicken Crispy" class="h-10 w-10 rounded-xl object-cover shadow-md ring-1 ring-amber-500/30">
                    <div>
                        <span class="block text-base font-extrabold leading-tight tracking-wider text-slate-900 dark:text-white">
                            D'Celup
                        </span>
                        <span class="block text-[10px] font-bold uppercase tracking-widest text-amber-600 dark:text-amber-400">
                            Chicken Crispy
                        </span>
                    </div>
                </a>

                <button type="button"
                        @click="sidebarOpen = false"
                        class="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 hover:text-slate-900 lg:hidden dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-white"
                        aria-label="Tutup Menu">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation Links --}}
            <nav class="flex-1 space-y-6 overflow-y-auto px-4 py-5">

                {{-- Group Admin & Pengelola Outlet --}}
                @auth
                    @if (Auth::user()->isStaff())
                        <div>
                            <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">
                                {{ Auth::user()->isAdmin() ? 'Menu Administrator' : 'Menu Pengelola Outlet' }}
                            </p>

                            <div class="mt-2 space-y-1">
                                <a href="{{ route('dashboard') }}"
                                   class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                        </svg>
                                        <span>Dashboard</span>
                                    </div>
                                </a>

                                <a href="{{ route('admin.orders.index') }}"
                                   class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.orders.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                    <div class="flex items-center gap-3">
                                        <svg class="h-5 w-5 {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                        </svg>
                                        <span>Kelola Pesanan</span>
                                    </div>

                                    @if ($adminPendingCount > 0)
                                        <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-red-600 px-1.5 text-xs font-bold text-white shadow-sm ring-2 ring-white dark:ring-slate-950">
                                            {{ $adminPendingCount > 99 ? '99+' : $adminPendingCount }}
                                        </span>
                                    @endif
                                </a>

                                <a href="{{ route('admin.products.index') }}"
                                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.products.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                    <svg class="h-5 w-5 {{ request()->routeIs('admin.products.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <span>Kelola Produk</span>
                                </a>

                                <a href="{{ route('admin.reports.weekly') }}"
                                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                    <svg class="h-5 w-5 {{ request()->routeIs('admin.reports.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <span>Rekapan Mingguan</span>
                                </a>

                                @if (Auth::user()->isAdmin())
                                    <a href="{{ route('admin.banners.index') }}"
                                       class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.banners.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                        <svg class="h-5 w-5 {{ request()->routeIs('admin.banners.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Banner Portal</span>
                                    </a>

                                    <a href="{{ route('admin.vouchers.edit') }}"
                                       class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.vouchers.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                        <svg class="h-5 w-5 {{ request()->routeIs('admin.vouchers.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                        </svg>
                                        <span>Voucher Promo</span>
                                    </a>

                                    <a href="{{ route('admin.users.index') }}"
                                       class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                        <svg class="h-5 w-5 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>Pengelola Outlet</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                @endauth

                {{-- Group Menu Utama Toko --}}
                <div>
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        Menu Utama
                    </p>

                    <div class="mt-2 space-y-1">
                        @auth
                            @if (!Auth::user()->isStaff())
                                <a href="{{ route('dashboard') }}"
                                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                    <svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            @endif
                        @endauth

                        <a href="{{ route('products.index') }}"
                           class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                            <svg class="h-5 w-5 {{ request()->routeIs('products.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span>Produk</span>
                        </a>

                        <a href="{{ route('promos.index') }}"
                           class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('promos.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                            <svg class="h-5 w-5 {{ request()->routeIs('promos.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>Promo</span>
                        </a>

                        @if (!Auth::check() || !Auth::user()->isStaff())
                            <a href="{{ route('cart.index') }}"
                               class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('cart.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                <svg class="h-5 w-5 {{ request()->routeIs('cart.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>Keranjang</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Group Aktivitas Pesanan & Akun --}}
                @auth
                    <div>
                        <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Aktivitas & Pesanan
                        </p>

                        <div class="mt-2 space-y-1">
                            <a href="{{ route('orders.index') }}"
                               class="group flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('orders.*') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                <div class="flex items-center gap-3">
                                    <svg class="h-5 w-5 {{ request()->routeIs('orders.*') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Pesanan</span>
                                </div>

                                @if (Auth::user()->isStaff() && $adminPendingCount > 0)
                                    <span class="inline-flex h-2 w-2 rounded-full bg-red-600 ring-2 ring-white dark:ring-slate-950" title="{{ $adminPendingCount }} pesanan baru"></span>
                                @endif
                            </a>

                            @if (!Auth::user()->isStaff())
                                <a href="{{ route('dashboard') }}"
                                   class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-red-600 to-amber-600 text-white shadow-lg shadow-red-600/30' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                                    <svg class="h-5 w-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-500 group-hover:text-amber-600 dark:text-slate-400 dark:group-hover:text-amber-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endauth

            </nav>

            {{-- Sidebar Footer --}}
            <div class="border-t border-slate-200 p-4 dark:border-slate-800/80">
                @guest
                    <div class="mb-3 flex flex-col gap-2">
                        <a href="{{ route('login') }}"
                           class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-300 dark:hover:border-slate-500 dark:hover:bg-slate-800 dark:hover:text-white">
                            Daftar
                        </a>
                    </div>
                @endguest

                {{-- Theme Switcher Sidebar --}}
                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-700 dark:border-slate-800 dark:bg-slate-900/60 dark:text-slate-400">
                    <span class="flex items-center gap-1.5 font-medium">
                        <span x-show="isDark">🌙 Mode Gelap</span>
                        <span x-show="!isDark" x-cloak>☀️ Mode Terang</span>
                    </span>
                    <button type="button"
                            @click="toggleTheme()"
                            class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                            :class="isDark ? 'bg-amber-500' : 'bg-slate-400'"
                            role="switch"
                            :aria-checked="isDark">
                        <span class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                              :class="isDark ? 'translate-x-4' : 'translate-x-0'"></span>
                    </button>
                </div>
            </div>

        </aside>

        {{-- Main Content Area --}}
        <div class="flex min-w-0 flex-1 flex-col bg-slate-50 dark:bg-slate-950">

            {{-- Desktop Header Bar --}}
            <header class="sticky top-0 z-50 hidden h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white/95 text-slate-700 backdrop-blur-md px-6 lg:flex dark:border-slate-800 dark:bg-slate-950/95 dark:text-slate-300">
                <div class="flex min-w-0 items-center gap-3 text-sm text-slate-500 dark:text-slate-400">
                    @if (Auth::check() && !Auth::user()->isStaff())
                        <a href="{{ route('addresses.index', ['redirect_to' => url()->current()]) }}"
                           class="group inline-flex max-w-md items-center gap-2 rounded-xl border border-red-200 bg-red-50/70 px-3 py-1.5 text-xs font-semibold text-slate-800 transition hover:border-red-400 hover:bg-red-100/70 dark:border-amber-500/30 dark:bg-slate-900 dark:text-slate-100 dark:hover:border-amber-400"
                           title="Ubah Alamat Pengiriman & Buka Real-Time Maps">
                            <svg class="h-4 w-4 shrink-0 text-red-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                            </svg>
                            <span class="customer-location-label truncate font-bold text-slate-900 dark:text-white">
                                {{ $customerLocationText ?? 'Pilih Alamat Pengiriman Anda' }}
                            </span>
                            <svg class="h-3.5 w-3.5 shrink-0 text-slate-500 transition group-hover:translate-x-0.5 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <span class="font-bold text-slate-900 tracking-wide dark:text-white">D'Celup Chicken Crispy</span>
                        <span>&bull;</span>
                        <span class="capitalize font-semibold text-amber-600 dark:text-amber-400">
                            {{ str_replace(['admin.', '.'], ['Admin ', ' / '], request()->route()?->getName() ?? 'Dashboard') }}
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    @if (!Auth::check() || !Auth::user()->isStaff())
                        <a href="{{ route('cart.index') }}"
                           class="relative rounded-xl p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-white"
                           title="Keranjang Belanja">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @if (($customerCartCount ?? 0) > 0)
                                <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white shadow-sm ring-1 ring-white dark:ring-slate-950">
                                    {{ $customerCartCount > 99 ? '99+' : $customerCartCount }}
                                </span>
                            @endif
                        </a>
                    @endif

                    {{-- Theme Toggle Desktop --}}
                    <button type="button"
                            @click="toggleTheme()"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-amber-500 hover:text-amber-600 focus:outline-none shadow-sm cursor-pointer dark:border-slate-800 dark:bg-slate-900/90 dark:text-slate-300 dark:hover:border-amber-400 dark:hover:text-amber-400"
                            :title="isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'"
                            aria-label="Ganti Tema">
                        <svg x-show="isDark" class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg x-show="!isDark" x-cloak class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <span x-show="isDark" class="text-[11px] font-medium text-slate-200">Gelap</span>
                        <span x-show="!isDark" x-cloak class="text-[11px] font-medium text-slate-800">Terang</span>
                    </button>

                    @auth
                        {{-- User Dropdown Pop-up di Kanan Atas --}}
                        <div class="relative z-50" x-data="{ userMenuOpen: false }" @click.outside="userMenuOpen = false" @keydown.escape.window="userMenuOpen = false">
                            <button type="button"
                                    @click="userMenuOpen = !userMenuOpen"
                                    class="group flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-100 py-1.5 pl-2 pr-3 text-xs transition hover:border-amber-500 hover:bg-slate-200/80 focus:outline-none focus:ring-2 focus:ring-amber-500/30 cursor-pointer dark:border-slate-800 dark:bg-slate-900/90 dark:hover:border-amber-500/50 dark:hover:bg-slate-800/80"
                                    :aria-expanded="userMenuOpen"
                                    aria-haspopup="true">
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gradient-to-tr from-red-600 to-amber-600 font-bold text-white shadow-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="text-left">
                                    <span class="block font-bold text-slate-800 leading-tight group-hover:text-slate-900 transition dark:text-slate-200 dark:group-hover:text-white">{{ Auth::user()->name }}</span>
                                    <span class="inline-block text-[9px] font-bold uppercase tracking-wider {{ Auth::user()->isStaff() ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                                        {{ Auth::user()->roleLabel() }}
                                    </span>
                                </div>
                                <svg class="h-4 w-4 text-slate-500 transition-transform duration-200 dark:text-slate-400" :class="userMenuOpen ? 'rotate-180 text-amber-600 dark:text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            {{-- Pop-up Dropdown Modal Profile & Logout --}}
                            <div x-cloak
                                 x-show="userMenuOpen"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute right-0 top-full mt-2 w-72 origin-top-right rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl z-[100] ring-1 ring-black/5 dark:border-slate-700 dark:bg-slate-900 dark:ring-white/10"
                                 style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">

                                {{-- User Info Header --}}
                                <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3 mb-2 dark:border-slate-800 dark:bg-slate-950/80">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-red-600 to-amber-600 text-sm font-extrabold text-white shadow-md shadow-red-600/30">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                                        <span class="mt-1 inline-flex items-center rounded border px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wider {{ Auth::user()->isStaff() ? 'border-amber-300 bg-amber-100 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400' : 'border-emerald-300 bg-emerald-100 text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-400' }}">
                                            {{ Auth::user()->roleLabel() }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Links Menu --}}
                                <div class="space-y-1">
                                    <a href="{{ route('profile.edit') }}"
                                       class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                        <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <div>
                                            <span class="block font-medium">Profil Akun</span>
                                            <span class="text-[10px] text-slate-500 font-normal">Kelola data diri & sandi</span>
                                        </div>
                                    </a>

                                    @if (!Auth::user()->isStaff())
                                        <a href="{{ route('addresses.index') }}"
                                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <div>
                                                <span class="block font-medium">Alamat Saya</span>
                                                <span class="text-[10px] text-slate-500 font-normal">Kelola alamat &amp; titik peta</span>
                                            </div>
                                        </a>
                                    @endif

                                    @if (Auth::user()->isStaff())
                                        <a href="{{ route('dashboard') }}"
                                           class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                            </svg>
                                            <div>
                                                <span class="block font-medium">Dashboard Bisnis</span>
                                                <span class="text-[10px] text-slate-500 font-normal">Ringkasan transaksi</span>
                                            </div>
                                        </a>

                                        @if (Auth::user()->isAdmin())
                                            <a href="{{ route('admin.store.edit') }}"
                                               class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white">
                                                <svg class="h-4 w-4 text-slate-500 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <div>
                                                    <span class="block font-medium">Alamat Outlet Toko</span>
                                                    <span class="text-[10px] text-slate-500 font-normal">Atur alamat &amp; titik Google Maps</span>
                                                </div>
                                            </a>
                                        @endif
                                    @endif
                                </div>

                                <div class="my-2 border-t border-slate-200 dark:border-slate-800/80"></div>

                                {{-- Logout Action --}}
                                <form method="POST" action="{{ route('logout') }}" class="w-full">
                                    @csrf
                                    <button type="submit"
                                            class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-700 cursor-pointer dark:text-red-400 dark:hover:bg-red-600/20 dark:hover:text-red-300">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span>Keluar (Logout)</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    @endauth
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
                @if (Auth::check() && !Auth::user()->isStaff() && !request()->routeIs('addresses.*'))
                    <div class="border-b border-slate-200 bg-white/95 px-4 py-2.5 backdrop-blur lg:hidden dark:border-slate-800 dark:bg-slate-900/95">
                        <a href="{{ route('addresses.index', ['redirect_to' => url()->current()]) }}"
                           class="flex items-center justify-between gap-2 text-xs font-bold text-slate-800 dark:text-slate-100">
                            <div class="flex min-w-0 items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-red-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                                </svg>
                                <span class="customer-location-label truncate text-slate-900 dark:text-white">{{ $customerLocationText ?? 'Pilih Alamat Pengiriman Anda' }}</span>
                            </div>
                            <span class="shrink-0 text-slate-500 dark:text-slate-400">&rsaquo;</span>
                        </a>
                    </div>
                @endif

                @if (session('success'))
                    <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                        <div class="rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-950/50 dark:text-emerald-300">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                        <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                @isset($header)
                    <div class="border-b border-slate-200 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-900/60">
                        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                {{ $slot ?? '' }}
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="mt-auto border-t border-slate-800 bg-slate-950 text-slate-400">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <div class="flex flex-col items-center justify-between gap-4 text-xs text-slate-400 sm:flex-row">
                        <p>&copy; {{ date('Y') }} D'Celup Chicken Crispy. All rights reserved.</p>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('home') }}" class="hover:text-amber-400">Beranda</a>
                            <a href="{{ route('products.index') }}" class="hover:text-amber-400">Produk</a>
                            <a href="{{ route('promos.index') }}" class="hover:text-amber-400">Promo</a>
                            <a href="{{ $storeSetting->resolvedMapsUrl() }}" target="_blank" rel="noopener noreferrer" class="hover:text-amber-400">Lokasi Toko ↗</a>
                        </div>
                    </div>
                </div>
            </footer>

        </div>

    </div>

            @stack('scripts')

            @if (Auth::check() && !Auth::user()->isStaff() && empty($activeCustomerAddress) && empty($customerGpsPreview))
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        if (!navigator.geolocation) return;

                        navigator.geolocation.getCurrentPosition(async function (pos) {
                            const lat = pos.coords.latitude.toFixed(6);
                            const lng = pos.coords.longitude.toFixed(6);

                            try {
                                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1&accept-language=id`, {
                                    headers: { 'Accept': 'application/json' }
                                });
                                if (!res.ok) return;
                                const data = await res.json();
                                const addr = data.address || {};
                                const shortLabel = data.name || addr.road || addr.neighbourhood || addr.suburb || addr.village || 'Lokasi Anda';
                                const fullAddress = data.display_name || `${lat}, ${lng}`;

                                document.querySelectorAll('.customer-location-label').forEach(function (el) {
                                    const combined = shortLabel ? `${shortLabel}, ${fullAddress}` : fullAddress;
                                    el.textContent = combined.length > 46 ? combined.slice(0, 43) + '...' : combined;
                                });

                                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                                if (csrfToken) {
                                    fetch("{{ route('addresses.gps-preview') }}", {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': csrfToken,
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            label: shortLabel,
                                            address: fullAddress,
                                            latitude: lat,
                                            longitude: lng
                                        })
                                    });
                                }
                            } catch (e) {
                                // Abaikan bila jaringan offline
                            }
                        }, function () {}, { enableHighAccuracy: false, timeout: 6000, maximumAge: 120000 });
                    });
                </script>
            @endif
        </body>
</html>
