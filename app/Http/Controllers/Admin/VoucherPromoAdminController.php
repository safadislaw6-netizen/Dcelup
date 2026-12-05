<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\VoucherSetting;
use App\Services\CustomerVoucherService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VoucherPromoAdminController extends Controller
{
    /**
     * Tampilkan halaman kelola voucher akun (tanpa kode) dan promo toko untuk Admin.
     */
    public function edit(CustomerVoucherService $voucherService): View
    {
        $vouchers = $voucherService->catalog();
        $purchasesPerCycle = $voucherService->purchasesPerCycle();
        $promotions = Promotion::query()
            ->orderByDesc('is_active')
            ->orderBy('end_at')
            ->get();

        return view('admin.vouchers.edit', compact(
            'vouchers',
            'purchasesPerCycle',
            'promotions'
        ));
    }

    /**
     * Perbarui pengaturan 2 voucher pelanggan (Gratis Ongkir & Potongan Makanan) dan siklus pembelian.
     */
    public function updateVouchers(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'voucher_purchases_per_cycle' => ['required', 'integer', 'min:1', 'max:100'],
            'vouchers' => ['required', 'array'],
            'vouchers.' . CustomerVoucherService::TYPE_SHIPPING . '.title' => ['required', 'string', 'max:150'],
            'vouchers.' . CustomerVoucherService::TYPE_SHIPPING . '.amount' => ['required', 'numeric', 'min:0', 'max:500000'],
            'vouchers.' . CustomerVoucherService::TYPE_SHIPPING . '.description' => ['nullable', 'string', 'max:1000'],
            'vouchers.' . CustomerVoucherService::TYPE_SHIPPING . '.is_active' => ['nullable', 'boolean'],
            'vouchers.' . CustomerVoucherService::TYPE_FOOD . '.title' => ['required', 'string', 'max:150'],
            'vouchers.' . CustomerVoucherService::TYPE_FOOD . '.amount' => ['required', 'numeric', 'min:0', 'max:500000'],
            'vouchers.' . CustomerVoucherService::TYPE_FOOD . '.description' => ['nullable', 'string', 'max:1000'],
            'vouchers.' . CustomerVoucherService::TYPE_FOOD . '.is_active' => ['nullable', 'boolean'],
        ]);

        $setting = StoreSetting::query()->first();
        if ($setting) {
            $setting->update([
                'voucher_purchases_per_cycle' => (int) $validated['voucher_purchases_per_cycle'],
            ]);
        } else {
            $defaults = StoreSetting::current()->toArray();
            $defaults['voucher_purchases_per_cycle'] = (int) $validated['voucher_purchases_per_cycle'];
            StoreSetting::create($defaults);
        }

        $categories = [
            CustomerVoucherService::TYPE_SHIPPING => 'Gratis Ongkir',
            CustomerVoucherService::TYPE_FOOD => 'Potongan Makanan',
        ];

        foreach ($categories as $type => $category) {
            $input = $validated['vouchers'][$type];

            VoucherSetting::updateOrCreate(
                ['type' => $type],
                [
                    'title' => trim($input['title']),
                    'category' => $category,
                    'amount' => (float) $input['amount'],
                    'description' => trim((string) ($input['description'] ?? '')),
                    'is_active' => $request->boolean("vouchers.{$type}.is_active"),
                ]
            );
        }

        return redirect()
            ->route('admin.vouchers.edit')
            ->with('success', 'Pengaturan voucher promo pelanggan berhasil diperbarui tanpa menampilkan kode voucher.');
    }

    /**
     * Tambahkan promo toko baru untuk ditampilkan di Portal dan Halaman Promo.
     */
    public function storePromotion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'minimum_purchase' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'maximum_discount' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'promo-toko';
        $slug = $baseSlug;
        $counter = 1;
        while (Promotion::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        Promotion::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => trim((string) ($validated['description'] ?? '')),
            'type' => $validated['type'],
            'value' => (float) $validated['value'],
            'minimum_purchase' => isset($validated['minimum_purchase']) && $validated['minimum_purchase'] !== '' ? (float) $validated['minimum_purchase'] : 0,
            'maximum_discount' => isset($validated['maximum_discount']) && $validated['maximum_discount'] !== '' ? (float) $validated['maximum_discount'] : null,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.vouchers.edit')
            ->with('success', 'Promo toko baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data promo toko.
     */
    public function updatePromotion(Request $request, Promotion $promotion): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'minimum_purchase' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'maximum_discount' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $promotion->update([
            'name' => trim($validated['name']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'type' => $validated['type'],
            'value' => (float) $validated['value'],
            'minimum_purchase' => isset($validated['minimum_purchase']) && $validated['minimum_purchase'] !== '' ? (float) $validated['minimum_purchase'] : 0,
            'maximum_discount' => isset($validated['maximum_discount']) && $validated['maximum_discount'] !== '' ? (float) $validated['maximum_discount'] : null,
            'start_at' => $validated['start_at'],
            'end_at' => $validated['end_at'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.vouchers.edit')
            ->with('success', "Promo \"{$promotion->name}\" berhasil diperbarui.");
    }

    /**
     * Hapus promo toko.
     */
    public function destroyPromotion(Promotion $promotion): RedirectResponse
    {
        $name = $promotion->name;
        $promotion->delete();

        return redirect()
            ->route('admin.vouchers.edit')
            ->with('success', "Promo \"{$name}\" berhasil dihapus.");
    }
}
