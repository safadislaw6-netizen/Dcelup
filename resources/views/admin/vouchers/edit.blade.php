<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-slate-900 dark:text-white">
                    Kelola Voucher &amp; Promo Toko
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                    Ubah nominal, deskripsi, status aktif, dan aturan pembelian ulang voucher pelanggan (tanpa kode voucher) serta promo toko.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="inline-flex w-fit items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $shippingType = \App\Services\CustomerVoucherService::TYPE_SHIPPING;
        $foodType = \App\Services\CustomerVoucherService::TYPE_FOOD;
        $shippingVoucher = $vouchers[$shippingType] ?? null;
        $foodVoucher = $vouchers[$foodType] ?? null;
    @endphp

    <div class="min-h-screen bg-slate-50 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
        <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="rounded-2xl border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-950/50 dark:text-red-300">
                    <p class="font-bold">Periksa kembali input berikut:</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Bagian 1: Pengaturan 2 Voucher Akun Pelanggan (Tanpa Kode) --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                <div class="flex flex-col gap-2 border-b border-slate-200 pb-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-100 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-300">
                            🎟️ Voucher Pelanggan Otomatis (Tanpa Kode)
                        </span>
                        <h3 class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">
                            Pengaturan 2 Voucher Resmi D'Celup
                        </h3>
                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                            Voucher otomatis aktif untuk pengguna baru (1x pakai lalu hangus) dan terbuka kembali setelah memenuhi target pembelian per akun.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.vouchers.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Siklus Pembelian per Akun --}}
                    <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-4 sm:p-5 dark:border-amber-500/30 dark:bg-amber-950/20">
                        <label for="voucher_purchases_per_cycle" class="block text-sm font-bold text-slate-900 dark:text-white">
                            Target Pembelian untuk Membuka Voucher Kembali (per Akun)
                        </label>
                        <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">
                            Ketika pelanggan mencapai jumlah pembelian ini (default: 10 kali), voucher periode sebelumnya yang tidak dipakai akan hangus dan kedua voucher terbuka kembali.
                        </p>
                        <div class="mt-3 flex items-center gap-3">
                            <input id="voucher_purchases_per_cycle"
                                   name="voucher_purchases_per_cycle"
                                   type="number"
                                   min="1"
                                   max="100"
                                   required
                                   value="{{ old('voucher_purchases_per_cycle', $purchasesPerCycle) }}"
                                   class="w-32 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">kali pembelian</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        {{-- Card Edit Voucher Gratis Ongkir --}}
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 space-y-4 dark:border-slate-800 dark:bg-slate-950/70">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
                                        🚚 Voucher 1 &bull; Gratis Ongkir
                                    </span>
                                    <h4 class="text-base font-extrabold text-slate-900 dark:text-white">
                                        Potongan Ongkos Kirim
                                    </h4>
                                </div>

                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                                    <input type="hidden" name="vouchers[{{ $shippingType }}][is_active]" value="0">
                                    <input type="checkbox"
                                           name="vouchers[{{ $shippingType }}][is_active]"
                                           value="1"
                                           {{ old("vouchers.{$shippingType}.is_active", $shippingVoucher['is_active'] ?? true) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                    <span>Aktif</span>
                                </label>
                            </div>

                            <div>
                                <label for="shipping_title" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Nama Voucher
                                </label>
                                <input id="shipping_title"
                                       name="vouchers[{{ $shippingType }}][title]"
                                       type="text"
                                       required
                                       maxlength="150"
                                       value="{{ old("vouchers.{$shippingType}.title", $shippingVoucher['title'] ?? 'Voucher Gratis Ongkir') }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="shipping_amount" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Nominal Potongan Ongkir (Rp)
                                </label>
                                <input id="shipping_amount"
                                       name="vouchers[{{ $shippingType }}][amount]"
                                       type="number"
                                       min="0"
                                       max="500000"
                                       step="500"
                                       required
                                       value="{{ old("vouchers.{$shippingType}.amount", (int) ($shippingVoucher['amount'] ?? 5000)) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="shipping_description" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Deskripsi Voucher
                                </label>
                                <textarea id="shipping_description"
                                          name="vouchers[{{ $shippingType }}][description]"
                                          rows="3"
                                          maxlength="1000"
                                          class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs leading-relaxed text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ old("vouchers.{$shippingType}.description", $shippingVoucher['description'] ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- Card Edit Voucher Potongan Makanan --}}
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 space-y-4 dark:border-slate-800 dark:bg-slate-950/70">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-400">
                                        🍗 Voucher 2 &bull; Potongan Makanan
                                    </span>
                                    <h4 class="text-base font-extrabold text-slate-900 dark:text-white">
                                        Potongan Harga Makanan
                                    </h4>
                                </div>

                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                                    <input type="hidden" name="vouchers[{{ $foodType }}][is_active]" value="0">
                                    <input type="checkbox"
                                           name="vouchers[{{ $foodType }}][is_active]"
                                           value="1"
                                           {{ old("vouchers.{$foodType}.is_active", $foodVoucher['is_active'] ?? true) ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                    <span>Aktif</span>
                                </label>
                            </div>

                            <div>
                                <label for="food_title" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Nama Voucher
                                </label>
                                <input id="food_title"
                                       name="vouchers[{{ $foodType }}][title]"
                                       type="text"
                                       required
                                       maxlength="150"
                                       value="{{ old("vouchers.{$foodType}.title", $foodVoucher['title'] ?? 'Voucher Potongan Harga Makanan') }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="food_amount" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Nominal Potongan Makanan (Rp)
                                </label>
                                <input id="food_amount"
                                       name="vouchers[{{ $foodType }}][amount]"
                                       type="number"
                                       min="0"
                                       max="500000"
                                       step="500"
                                       required
                                       value="{{ old("vouchers.{$foodType}.amount", (int) ($foodVoucher['amount'] ?? 5000)) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="food_description" class="mb-1.5 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Deskripsi Voucher
                                </label>
                                <textarea id="food_description"
                                          name="vouchers[{{ $foodType }}][description]"
                                          rows="3"
                                          maxlength="1000"
                                          class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs leading-relaxed text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ old("vouchers.{$foodType}.description", $foodVoucher['description'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end border-t border-slate-200 pt-4 dark:border-slate-800">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-red-600 to-amber-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/20 transition hover:from-red-500 hover:to-amber-500">
                            Simpan Pengaturan Voucher
                        </button>
                    </div>
                </form>
            </section>

            {{-- Bagian 2: Kelola Promo Toko (Daftar Promotions di Portal & Halaman Promo) --}}
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-800 dark:bg-slate-900/90 dark:shadow-xl">
                <div class="border-b border-slate-200 pb-5 dark:border-slate-800">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-300 bg-red-100 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                        🔥 Promo Toko
                    </span>
                    <h3 class="mt-2 text-lg font-extrabold text-slate-900 dark:text-white">
                        Edit &amp; Kelola Promo Aktif Toko
                    </h3>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">
                        Promo yang aktif dan berada dalam rentang tanggal berlaku akan ditampilkan otomatis pada bagian promo Portal dan halaman Promo.
                    </p>
                </div>

                {{-- Daftar Promo Toko Existing --}}
                @if ($promotions->isNotEmpty())
                    <div class="mt-6 space-y-5">
                        @foreach ($promotions as $promotion)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 dark:border-slate-800 dark:bg-slate-950/70">
                                <form method="POST" action="{{ route('admin.vouchers.promotions.update', $promotion) }}" class="space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                        <div class="sm:col-span-2">
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Nama Promo
                                            </label>
                                            <input name="name"
                                                   type="text"
                                                   required
                                                   maxlength="255"
                                                   value="{{ $promotion->name }}"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Tipe Potongan
                                            </label>
                                            <select name="type"
                                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                                <option value="percentage" {{ $promotion->type === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                                                <option value="fixed" {{ $promotion->type === 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Nilai Diskon
                                            </label>
                                            <input name="value"
                                                   type="number"
                                                   min="0"
                                                   step="1"
                                                   required
                                                   value="{{ (int) $promotion->value }}"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Mulai Berlaku
                                            </label>
                                            <input name="start_at"
                                                   type="datetime-local"
                                                   required
                                                   value="{{ optional($promotion->start_at)->format('Y-m-d\TH:i') }}"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Berakhir Pada
                                            </label>
                                            <input name="end_at"
                                                   type="datetime-local"
                                                   required
                                                   value="{{ optional($promotion->end_at)->format('Y-m-d\TH:i') }}"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        </div>

                                        <div>
                                            <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                                Min. Belanja (Rp)
                                            </label>
                                            <input name="minimum_purchase"
                                                   type="number"
                                                   min="0"
                                                   step="500"
                                                   value="{{ (int) ($promotion->minimum_purchase ?? 0) }}"
                                                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        </div>

                                        <div class="flex items-end pb-2">
                                            <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                                                <input type="hidden" name="is_active" value="0">
                                                <input type="checkbox"
                                                       name="is_active"
                                                       value="1"
                                                       {{ $promotion->is_active ? 'checked' : '' }}
                                                       class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                                <span>Promo Aktif</span>
                                            </label>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                            Deskripsi Promo
                                        </label>
                                        <textarea name="description"
                                                  rows="2"
                                                  maxlength="2000"
                                                  class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">{{ $promotion->description }}</textarea>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-end gap-3 pt-1">
                                        <button type="submit"
                                                class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-extrabold text-slate-950 transition hover:bg-amber-400">
                                            Simpan Perubahan Promo
                                        </button>
                                    </div>
                                </form>

                                <form method="POST"
                                      action="{{ route('admin.vouchers.promotions.destroy', $promotion) }}"
                                      onsubmit="return confirm('Hapus promo {{ $promotion->name }}?')"
                                      class="mt-2 flex justify-end">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs font-semibold text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">
                                        Hapus Promo
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 text-sm text-slate-500 dark:text-slate-400">
                        Belum ada data promo toko tersimpan. Tambahkan promo baru di formulir di bawah ini.
                    </p>
                @endif

                {{-- Tambah Promo Toko Baru --}}
                <div class="mt-8 border-t border-slate-200 pt-6 dark:border-slate-800">
                    <h4 class="text-sm font-extrabold text-slate-900 dark:text-white">
                        + Tambah Promo Toko Baru
                    </h4>

                    <form method="POST" action="{{ route('admin.vouchers.promotions.store') }}" class="mt-4 space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="sm:col-span-2">
                                <label for="new_promo_name" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Nama Promo
                                </label>
                                <input id="new_promo_name"
                                       name="name"
                                       type="text"
                                       required
                                       maxlength="255"
                                       placeholder="Contoh: Promo Akhir Pekan D'Celup"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="new_promo_type" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Tipe Potongan
                                </label>
                                <select id="new_promo_type"
                                        name="type"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                    <option value="percentage">Persentase (%)</option>
                                    <option value="fixed">Nominal (Rp)</option>
                                </select>
                            </div>

                            <div>
                                <label for="new_promo_value" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Nilai Diskon
                                </label>
                                <input id="new_promo_value"
                                       name="value"
                                       type="number"
                                       min="0"
                                       step="1"
                                       required
                                       value="10"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-bold text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div>
                                <label for="new_promo_start" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Mulai Berlaku
                                </label>
                                <input id="new_promo_start"
                                       name="start_at"
                                       type="datetime-local"
                                       required
                                       value="{{ now()->format('Y-m-d\TH:i') }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="new_promo_end" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Berakhir Pada
                                </label>
                                <input id="new_promo_end"
                                       name="end_at"
                                       type="datetime-local"
                                       required
                                       value="{{ now()->addDays(14)->format('Y-m-d\TH:i') }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div>
                                <label for="new_promo_min" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Min. Belanja (Rp)
                                </label>
                                <input id="new_promo_min"
                                       name="minimum_purchase"
                                       type="number"
                                       min="0"
                                       step="500"
                                       value="0"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </div>

                            <div class="flex items-end pb-2">
                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox"
                                           name="is_active"
                                           value="1"
                                           checked
                                           class="h-4 w-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                    <span>Aktifkan Promo</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="new_promo_desc" class="mb-1 block text-xs font-bold text-slate-700 dark:text-slate-300">
                                Deskripsi Promo
                            </label>
                            <textarea id="new_promo_desc"
                                      name="description"
                                      rows="2"
                                      maxlength="2000"
                                      placeholder="Keterangan singkat promo toko..."
                                      class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-900 focus:border-amber-500 focus:ring-amber-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white"></textarea>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="rounded-xl border border-slate-300 bg-slate-900 px-5 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700">
                                Tambah Promo Toko
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
