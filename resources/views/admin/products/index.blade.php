<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-black text-white">
                    Manajemen Produk
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Kelola katalog, harga, stok, dan status menu D'Celup.
                </p>
            </div>

            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="mr-2 h-5 w-5" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor"
                     stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 4v16m8-8H4" />
                </svg>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-8 text-slate-100">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="flex items-start gap-3 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-sm text-emerald-400 shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5 shrink-0" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 13l4 4L19 7" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-2xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-5 shadow-xl">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">
                        Total produk
                    </p>
                    <p class="mt-2 text-3xl font-black text-amber-400">
                        {{ number_format($products->total(), 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Sesuai hasil pencarian dan filter
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-5 shadow-xl">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">
                        Kategori tersedia
                    </p>
                    <p class="mt-2 text-3xl font-black text-white">
                        {{ $categories->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Kategori untuk pengelompokan menu
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-5 shadow-xl">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">
                        Produk pada halaman ini
                    </p>
                    <p class="mt-2 text-3xl font-black text-amber-400">
                        {{ $products->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Dari maksimal 10 produk per halaman
                    </p>
                </div>
            </div>

            {{-- Filter dan pencarian --}}
            <section class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                <div class="mb-4">
                    <h3 class="font-bold text-white">
                        Cari dan Filter Produk
                    </h3>
                    <p class="mt-1 text-sm text-slate-400">
                        Cari berdasarkan nama atau SKU, kemudian pilih kategori dan status.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('admin.products.index') }}"
                      class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                    <div class="xl:col-span-2">
                        <label for="search"
                               class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Nama produk atau SKU
                        </label>

                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Contoh: Ayam Crispy atau DCLP-001"
                            class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                        >
                    </div>

                    <div>
                        <label for="category_id"
                               class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Kategori
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                        >
                            <option value="" class="bg-slate-900 text-slate-400">Semua kategori</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    class="bg-slate-900 text-white"
                                    @selected((string) request('category_id') === (string) $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status"
                               class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Status produk
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-xl border border-slate-800 bg-slate-950 px-3.5 py-2.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                        >
                            <option value="" class="bg-slate-900 text-slate-400">Semua status</option>
                            <option value="active" class="bg-slate-900 text-white" @selected(request('status') === 'active')>
                                Aktif
                            </option>
                            <option value="inactive" class="bg-slate-900 text-white" @selected(request('status') === 'inactive')>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="flex flex-wrap gap-2 md:col-span-2 xl:col-span-4 pt-1">
                        <button type="submit"
                                class="inline-flex items-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                            Cari Produk
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                           class="inline-flex items-center rounded-xl border border-slate-700 bg-slate-950 px-5 py-2.5 text-xs font-bold text-slate-300 transition hover:bg-slate-800 hover:text-white">
                            Reset Filter
                        </a>
                    </div>
                </form>
            </section>

            {{-- Tabel produk --}}
            <section class="overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/90 shadow-xl">
                <div class="flex flex-col gap-2 border-b border-slate-800 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-white">
                            Daftar Produk
                        </h3>
                        <p class="mt-1 text-sm text-slate-400">
                            Informasi produk yang tersimpan di katalog toko.
                        </p>
                    </div>

                    <span class="text-xs text-slate-400">
                        @if ($products->total() > 0)
                            Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }}
                            dari {{ $products->total() }} produk
                        @else
                            Tidak ada produk
                        @endif
                    </span>
                </div>

                @if ($products->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-800">
                            <thead class="bg-slate-950/80">
                                <tr>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Produk
                                    </th>
                                    <th class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Kategori / SKU
                                    </th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Harga
                                    </th>
                                    <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Stok
                                    </th>
                                    <th class="px-5 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Status
                                    </th>
                                    <th class="px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-slate-400">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-800">
                                @foreach ($products as $product)
                                    <tr class="transition hover:bg-slate-800/40">
                                        {{-- Nama dan gambar --}}
                                        <td class="px-5 py-4">
                                            <div class="flex min-w-56 items-center gap-3">
                                                <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-800 bg-slate-950">
                                                    @if ($product->image)
                                                        <img
                                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}"
                                                            alt="{{ $product->name }}"
                                                            class="h-full w-full object-cover"
                                                            loading="lazy"
                                                        >
                                                    @else
                                                        <span class="text-xl font-bold text-amber-500/50">D</span>
                                                    @endif
                                                </div>

                                                <div>
                                                    <p class="font-bold text-white">
                                                        {{ $product->name }}
                                                    </p>

                                                    @if ($product->is_featured)
                                                        <span class="mt-1 inline-flex rounded-full border border-amber-500/30 bg-amber-500/10 px-2 py-0.5 text-[10px] font-bold text-amber-400">
                                                            Unggulan
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Kategori dan SKU --}}
                                        <td class="whitespace-nowrap px-5 py-4">
                                            <p class="text-sm font-semibold text-slate-200">
                                                {{ $product->category->name ?? 'Tanpa kategori' }}
                                            </p>
                                            <p class="mt-1 text-xs font-mono text-slate-400">
                                                SKU: {{ $product->sku }}
                                            </p>
                                        </td>

                                        {{-- Harga --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <p class="text-sm font-black text-amber-400">
                                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                                            </p>

                                            @if ($product->compare_price)
                                                <p class="mt-1 text-xs text-slate-500 line-through">
                                                    Rp{{ number_format((float) $product->compare_price, 0, ',', '.') }}
                                                </p>
                                            @endif
                                        </td>

                                        {{-- Stok --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            @if ($product->stock === 0)
                                                <span class="inline-flex rounded-full border border-red-500/30 bg-red-950/40 px-2.5 py-1 text-xs font-bold text-red-400">
                                                    Habis
                                                </span>
                                            @elseif ($product->stock <= $product->minimum_stock)
                                                <span class="inline-flex rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-1 text-xs font-bold text-amber-400">
                                                    {{ $product->stock }} · Menipis
                                                </span>
                                            @else
                                                <span class="text-sm font-bold text-slate-200">
                                                    {{ number_format($product->stock, 0, ',', '.') }}
                                                </span>
                                            @endif

                                            <p class="mt-1 text-[11px] text-slate-500">
                                                Min. {{ $product->minimum_stock }}
                                            </p>
                                        </td>

                                        {{-- Status --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-center">
                                            @if ($product->is_active)
                                                <span class="inline-flex rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-xs font-bold text-emerald-400">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex rounded-full border border-slate-700 bg-slate-800 px-2.5 py-1 text-xs font-bold text-slate-400">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a
                                                    href="{{ route('admin.products.edit', $product) }}"
                                                    class="inline-flex items-center rounded-xl border border-amber-500/30 bg-amber-500/10 px-3 py-1.5 text-xs font-bold text-amber-400 transition hover:bg-amber-500/20"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.products.destroy', $product) }}"
                                                    onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center rounded-xl border border-red-500/30 bg-red-950/40 px-3 py-1.5 text-xs font-bold text-red-400 transition hover:bg-red-900/60"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="border-t border-slate-800 px-5 py-4">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-800 bg-slate-950 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-7 w-7" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor"
                                 stroke-width="1.5">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M20 20l-4-4" />
                            </svg>
                        </div>

                        <h4 class="mt-4 font-bold text-white">
                            Produk tidak ditemukan
                        </h4>

                        <p class="mt-2 text-sm text-slate-400">
                            Coba ubah kata kunci atau filter yang digunakan.
                        </p>

                        <div class="mt-5 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('admin.products.index') }}"
                               class="rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm font-semibold text-slate-300 hover:bg-slate-800 hover:text-white">
                                Reset Filter
                            </a>

                            <a href="{{ route('admin.products.create') }}"
                               class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-4 py-2 text-sm font-bold text-white shadow-md shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500">
                                Tambah Produk
                            </a>
                        </div>
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
