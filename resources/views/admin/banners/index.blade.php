<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    Kelola Banner Halaman Portal
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Sesuaikan slide banner portal dengan produk menu toko, unggah foto baru, atau atur judul dan tombol sesuai kebutuhan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="POST" action="{{ route('admin.banners.sync') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-amber-400 bg-amber-100 px-4 py-2 text-xs font-bold text-amber-900 transition hover:bg-amber-200 dark:border-amber-500/40 dark:bg-amber-500/15 dark:text-amber-300 dark:hover:bg-amber-500/25">
                        🔄 Sinkronkan 4 Banner dari Menu Toko
                    </button>
                </form>

                <a href="{{ route('dashboard') }}"
                   class="inline-flex w-fit items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    &larr; Kembali ke Dashboard
                </a>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                    <p class="font-bold">Periksa kembali data banner berikut:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Info Banner Otomatis Jika Belum Ada Banner Kustom --}}
            @if ($banners->isEmpty())
                <div class="rounded-2xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-950/30 dark:text-amber-200">
                    <p class="font-bold">Portal saat ini menampilkan banner otomatis dari produk menu toko.</p>
                    <p class="mt-1 text-xs leading-relaxed">
                        Anda dapat menekan tombol <strong>"Sinkronkan 4 Banner dari Menu Toko"</strong> di atas untuk langsung menyalin produk unggulan ke daftar slide agar bisa diedit satu per satu, atau menambah banner baru lewat formulir di bawah.
                    </p>
                </div>
            @endif

            {{-- Daftar Slide Banner yang Tersimpan --}}
            @if ($banners->isNotEmpty())
                <section class="space-y-6">
                    @foreach ($banners as $banner)
                        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                            <div class="grid grid-cols-1 lg:grid-cols-12">
                                {{-- Preview Gambar Slide --}}
                                <div class="relative min-h-[200px] bg-slate-950 lg:col-span-4">
                                    <img src="{{ $banner->resolvedImageUrl() }}"
                                         alt="{{ $banner->title }}"
                                         class="h-full w-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/20 to-transparent"></div>
                                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2">
                                        <span class="rounded-full bg-black/70 px-3 py-1 text-[11px] font-bold text-white">
                                            Urutan #{{ $banner->sort_order }}
                                        </span>
                                        <span class="rounded-full px-3 py-1 text-[11px] font-bold {{ $banner->is_active ? 'bg-emerald-600 text-white' : 'bg-slate-700 text-slate-200' }}">
                                            {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Form Edit Banner --}}
                                <div class="p-6 lg:col-span-8">
                                    <form method="POST"
                                          action="{{ route('admin.banners.update', $banner) }}"
                                          enctype="multipart/form-data"
                                          class="space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Hubungkan ke Produk Menu Toko (Opsional)
                                                </label>
                                                <select name="product_id"
                                                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                                    <option value="">-- Tidak Terhubung ke Produk Spesifik --</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}" {{ (int) $banner->product_id === (int) $product->id ? 'selected' : '' }}>
                                                            {{ $product->name }} (Rp {{ number_format((float) $product->price, 0, ',', '.') }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Judul Banner
                                                </label>
                                                <input name="title"
                                                       type="text"
                                                       required
                                                       maxlength="255"
                                                       value="{{ $banner->title }}"
                                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Label / Badge Harga
                                                </label>
                                                <input name="badge_text"
                                                       type="text"
                                                       maxlength="120"
                                                       value="{{ $banner->badge_text }}"
                                                       placeholder="Contoh: Ayam Crispy • Rp 13.000"
                                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Teks Tombol CTA
                                                </label>
                                                <input name="button_text"
                                                       type="text"
                                                       maxlength="80"
                                                       value="{{ $banner->button_text }}"
                                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Urutan Tampil
                                                </label>
                                                <input name="sort_order"
                                                       type="number"
                                                       min="0"
                                                       max="100"
                                                       value="{{ $banner->sort_order }}"
                                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Deskripsi Singkat Banner
                                            </label>
                                            <textarea name="subtitle"
                                                      rows="2"
                                                      maxlength="2000"
                                                      class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs leading-relaxed text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">{{ $banner->subtitle }}</textarea>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Tautan Tombol Kustom (Opsional)
                                                </label>
                                                <input name="button_url"
                                                       type="text"
                                                       maxlength="500"
                                                       value="{{ $banner->button_url }}"
                                                       placeholder="Kosongkan untuk otomatis ke produk terkait"
                                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                            </div>

                                            <div>
                                                <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                    Ganti Foto Banner (JPG/PNG/WEBP, Maks 3MB)
                                                </label>
                                                <input name="image"
                                                       type="file"
                                                       accept="image/*"
                                                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-700 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300">
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-3 dark:border-slate-800">
                                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                                                <input type="hidden" name="is_active" value="0">
                                                <input type="checkbox"
                                                       name="is_active"
                                                       value="1"
                                                       {{ $banner->is_active ? 'checked' : '' }}
                                                       class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                                <span>Tampilkan Banner di Portal</span>
                                            </label>

                                            <button type="submit"
                                                    class="rounded-xl bg-amber-500 px-5 py-2 text-xs font-extrabold text-slate-950 transition hover:bg-amber-400">
                                                Simpan Perubahan Banner
                                            </button>
                                        </div>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.banners.destroy', $banner) }}"
                                          onsubmit="return confirm('Hapus banner {{ $banner->title }}?')"
                                          class="mt-2 flex justify-end">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs font-semibold text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                            Hapus Slide Ini
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            {{-- Tambah Banner Baru --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                <h3 class="text-base font-extrabold text-slate-900 dark:text-white">
                    + Tambah Slide Banner Portal Baru
                </h3>
                <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                    Pilih produk menu toko untuk otomatis mengisi detail atau tulis judul serta unggah gambar banner Anda sendiri.
                </p>

                <form method="POST"
                      action="{{ route('admin.banners.store') }}"
                      enctype="multipart/form-data"
                      class="mt-5 space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="new_product_id" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Pilih Produk Menu Toko (Opsional)
                            </label>
                            <select id="new_product_id"
                                    name="product_id"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                <option value="">-- Kustom / Tanpa Produk Spesifik --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} (Rp {{ number_format((float) $product->price, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="new_title" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Judul Banner (Kosongkan jika ikut nama produk)
                            </label>
                            <input id="new_title"
                                   name="title"
                                   type="text"
                                   maxlength="255"
                                   placeholder="Contoh: AYAM CRISPY SAUS KEJU"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="new_badge" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Label / Badge Harga
                            </label>
                            <input id="new_badge"
                                   name="badge_text"
                                   type="text"
                                   maxlength="120"
                                   placeholder="Otomatis dari produk"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>

                        <div>
                            <label for="new_button_text" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Teks Tombol CTA
                            </label>
                            <input id="new_button_text"
                                   name="button_text"
                                   type="text"
                                   maxlength="80"
                                   value="JELAJAH MENU"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>

                        <div>
                            <label for="new_sort_order" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Urutan Tampil
                            </label>
                            <input id="new_sort_order"
                                   name="sort_order"
                                   type="number"
                                   min="0"
                                   max="100"
                                   value="{{ $banners->count() + 1 }}"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="new_subtitle" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                            Deskripsi Singkat Banner
                        </label>
                        <textarea id="new_subtitle"
                                  name="subtitle"
                                  rows="2"
                                  maxlength="2000"
                                  placeholder="Kosongkan untuk mengambil deskripsi produk terpilih..."
                                  class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white"></textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="new_button_url" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Tautan Tombol (Opsional)
                            </label>
                            <input id="new_button_url"
                                   name="button_url"
                                   type="text"
                                   maxlength="500"
                                   placeholder="Kosongkan untuk otomatis ke halaman menu/produk"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        </div>

                        <div>
                            <label for="new_image" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Upload Gambar Banner (Opsional)
                            </label>
                            <input id="new_image"
                                   name="image"
                                   type="file"
                                   accept="image/*"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-700 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-300">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   checked
                                   class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                            <span>Langsung Aktifkan di Portal</span>
                        </label>

                        <button type="submit"
                                class="rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-2.5 text-xs font-bold text-white shadow-lg shadow-red-600/20 transition hover:from-red-500 hover:to-amber-500">
                            Simpan Banner Baru
                        </button>
                    </div>
                </form>
            </section>

        </div>
    </div>
</x-app-layout>
