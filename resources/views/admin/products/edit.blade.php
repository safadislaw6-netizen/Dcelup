<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <nav class="mb-2 flex items-center text-xs font-semibold text-slate-400">
                    <a href="{{ route('admin.products.index') }}" class="hover:text-amber-400 transition">Manajemen Produk</a>
                    <span class="mx-2 text-slate-600">/</span>
                    <span class="text-amber-400">Edit Produk</span>
                </nav>
                <h2 class="text-xl font-black text-white">
                    Edit Produk: {{ $product->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-400">
                    Perbarui informasi harga, stok, foto, dan status menu D'Celup.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-900 px-4 py-2 text-sm font-semibold text-slate-200 shadow-sm transition hover:bg-slate-800 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>

                <form
                    method="POST"
                    action="{{ route('admin.products.destroy', $product) }}"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini secara permanen?')"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-xl border border-red-500/30 bg-red-950/40 px-4 py-2 text-sm font-semibold text-red-400 transition hover:bg-red-900/60"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-950 py-8 text-slate-100">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Error Summary --}}
            @if (isset($errors) && $errors->any())
                <div class="mb-6 rounded-2xl border border-red-500/30 bg-red-500/10 p-5 text-sm text-red-300 shadow-sm">
                    <div class="flex items-center gap-2 font-bold text-red-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        Terdapat kesalahan pada isian formulir:
                    </div>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Informasi Utama --}}
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">
                        Informasi Utama Produk
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Nama Produk --}}
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-slate-300">
                                Nama Produk <span class="text-red-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $product->name) }}"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white placeholder-slate-500 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('name') border-red-500 @enderror"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- SKU --}}
                        <div>
                            <label for="sku" class="block text-sm font-semibold text-slate-300">
                                SKU (Kode Produk) <span class="text-red-400">*</span>
                            </label>
                            <input
                                type="text"
                                id="sku"
                                name="sku"
                                value="{{ old('sku', $product->sku) }}"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white placeholder-slate-500 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('sku') border-red-500 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">Kode unik pengidentifikasi stok produk.</p>
                            @error('sku')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-slate-300">
                                Kategori <span class="text-red-400">*</span>
                            </label>
                            <select
                                id="category_id"
                                name="category_id"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('category_id') border-red-500 @enderror"
                            >
                                <option value="" class="bg-slate-900 text-slate-400">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" class="bg-slate-900 text-white" @selected(old('category_id', $product->category_id) == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-semibold text-slate-300">
                                Deskripsi Produk
                            </label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white placeholder-slate-500 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('description') border-red-500 @enderror"
                            >{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Harga & Stok --}}
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">
                        Harga & Inventaris
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Harga Jual --}}
                        <div>
                            <label for="price" class="block text-sm font-semibold text-slate-300">
                                Harga Jual (Rp) <span class="text-red-400">*</span>
                            </label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-bold text-amber-400">
                                    Rp
                                </span>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price', (int)$product->price) }}"
                                    min="0"
                                    step="100"
                                    required
                                    class="w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 pl-11 pr-3.5 text-sm text-white placeholder-slate-500 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('price') border-red-500 @enderror"
                                >
                            </div>
                            @error('price')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Harga Pembanding (Coret) --}}
                        <div>
                            <label for="compare_price" class="block text-sm font-semibold text-slate-300">
                                Harga Coret / Pembanding (Rp)
                            </label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-bold text-slate-500">
                                    Rp
                                </span>
                                <input
                                    type="number"
                                    id="compare_price"
                                    name="compare_price"
                                    value="{{ old('compare_price', $product->compare_price ? (int)$product->compare_price : '') }}"
                                    min="0"
                                    step="100"
                                    placeholder="Opsional, harus >= harga jual"
                                    class="w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 pl-11 pr-3.5 text-sm text-white placeholder-slate-500 shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('compare_price') border-red-500 @enderror"
                                >
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Gunakan untuk menampilkan harga diskon tercoret.</p>
                            @error('compare_price')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Jumlah Stok --}}
                        <div>
                            <label for="stock" class="block text-sm font-semibold text-slate-300">
                                Jumlah Stok <span class="text-red-400">*</span>
                            </label>
                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                value="{{ old('stock', $product->stock) }}"
                                min="0"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('stock') border-red-500 @enderror"
                            >
                            @error('stock')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Minimum Stok --}}
                        <div>
                            <label for="minimum_stock" class="block text-sm font-semibold text-slate-300">
                                Batas Minimum Stok <span class="text-red-400">*</span>
                            </label>
                            <input
                                type="number"
                                id="minimum_stock"
                                name="minimum_stock"
                                value="{{ old('minimum_stock', $product->minimum_stock) }}"
                                min="0"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('minimum_stock') border-red-500 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">Sistem akan menandai "Stok Menipis" jika stok mencapai angka ini.</p>
                            @error('minimum_stock')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Gambar & Visibilitas --}}
                <div class="rounded-3xl border border-slate-800 bg-slate-900/90 p-6 shadow-xl">
                    <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">
                        Foto & Pengaturan Visibilitas
                    </h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Upload Gambar & Preview --}}
                        <div class="sm:col-span-2">
                            <label for="image" class="block text-sm font-semibold text-slate-300">
                                Foto Produk
                            </label>

                            @if ($product->image)
                                <div class="mb-3 mt-2 flex items-center gap-4 rounded-2xl border border-slate-800 bg-slate-950/80 p-3">
                                    <div class="h-16 w-16 overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="h-full w-full object-cover"
                                        >
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-white">Foto Saat Ini</p>
                                        <p class="text-xs text-slate-400">Pilih file baru di bawah ini jika ingin mengganti foto saat ini.</p>
                                    </div>
                                </div>
                            @endif

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="mt-1.5 block w-full text-sm text-slate-400 file:mr-4 file:rounded-xl file:border file:border-amber-500/30 file:bg-amber-500/10 file:px-4 file:py-2.5 file:text-sm file:font-bold file:text-amber-400 hover:file:bg-amber-500/20 cursor-pointer"
                            >
                            <p class="mt-1 text-xs text-slate-500">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
                            @error('image')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status Aktif --}}
                        <div>
                            <label for="is_active" class="block text-sm font-semibold text-slate-300">
                                Status Publikasi <span class="text-red-400">*</span>
                            </label>
                            <select
                                id="is_active"
                                name="is_active"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                            >
                                <option value="1" class="bg-slate-900 text-white" @selected(old('is_active', $product->is_active ? '1' : '0') === '1')>Aktif (Tampil di Katalog)</option>
                                <option value="0" class="bg-slate-900 text-white" @selected(old('is_active', $product->is_active ? '1' : '0') === '0')>Nonaktif (Disembunyikan)</option>
                            </select>
                            @error('is_active')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Produk Unggulan --}}
                        <div>
                            <label for="is_featured" class="block text-sm font-semibold text-slate-300">
                                Jadikan Produk Unggulan? <span class="text-red-400">*</span>
                            </label>
                            <select
                                id="is_featured"
                                name="is_featured"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500"
                            >
                                <option value="0" class="bg-slate-900 text-white" @selected(old('is_featured', $product->is_featured ? '1' : '0') === '0')>Tidak</option>
                                <option value="1" class="bg-slate-900 text-white" @selected(old('is_featured', $product->is_featured ? '1' : '0') === '1')>Ya (Tampil di Bagian Unggulan)</option>
                            </select>
                            @error('is_featured')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Urutan Sortir --}}
                        <div>
                            <label for="sort_order" class="block text-sm font-semibold text-slate-300">
                                Urutan Tampilan (Sort Order) <span class="text-red-400">*</span>
                            </label>
                            <input
                                type="number"
                                id="sort_order"
                                name="sort_order"
                                value="{{ old('sort_order', $product->sort_order) }}"
                                min="0"
                                required
                                class="mt-1.5 w-full rounded-xl border border-slate-800 bg-slate-950 py-2.5 px-3.5 text-sm text-white shadow-sm focus:border-amber-500 focus:ring-1 focus:ring-amber-500 @error('sort_order') border-red-500 @enderror"
                            >
                            <p class="mt-1 text-xs text-slate-500">Angka lebih kecil tampil lebih awal.</p>
                            @error('sort_order')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('admin.products.index') }}"
                       class="rounded-xl border border-slate-700 bg-slate-900 px-5 py-2.5 text-sm font-semibold text-slate-200 shadow-sm transition hover:bg-slate-800 hover:text-white">
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-2.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:from-red-500 hover:to-amber-500 focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 focus:ring-offset-slate-950"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
