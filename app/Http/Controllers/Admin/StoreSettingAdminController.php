<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreSettingAdminController extends Controller
{
    /**
     * Tampilkan halaman pengaturan alamat outlet toko untuk Admin.
     */
    public function edit(): View
    {
        $storeSetting = StoreSetting::current();

        return view('admin.store.edit', compact('storeSetting'));
    }

    /**
     * Perbarui alamat outlet toko sehingga langsung tampil di portal & checkout.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'outlet_name' => ['required', 'string', 'max:255'],
            'outlet_address' => ['required', 'string', 'max:2000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'maps_url' => ['nullable', 'url', 'max:1000'],
            'free_shipping_radius_km' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'extra_shipping_fee_per_km' => ['nullable', 'numeric', 'min:0', 'max:500000'],
        ]);

        $outletName = trim($validated['outlet_name']);
        $outletAddress = trim($validated['outlet_address']);
        $latitude = isset($validated['latitude']) && $validated['latitude'] !== '' ? (float) $validated['latitude'] : null;
        $longitude = isset($validated['longitude']) && $validated['longitude'] !== '' ? (float) $validated['longitude'] : null;
        $mapsUrl = trim((string) ($validated['maps_url'] ?? ''));
        $freeRadiusKm = isset($validated['free_shipping_radius_km']) && $validated['free_shipping_radius_km'] !== ''
            ? (float) $validated['free_shipping_radius_km']
            : (float) config('store.free_shipping_radius_km', 2.0);
        $extraFeePerKm = isset($validated['extra_shipping_fee_per_km']) && $validated['extra_shipping_fee_per_km'] !== ''
            ? (float) $validated['extra_shipping_fee_per_km']
            : (float) config('store.extra_shipping_fee_per_km', 3000);

        if ($mapsUrl === '') {
            if ($latitude !== null && $longitude !== null) {
                $mapsUrl = "https://www.google.com/maps?q={$latitude},{$longitude}";
            } else {
                $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($outletAddress);
            }
        }

        $setting = StoreSetting::query()->first();

        $payload = [
            'outlet_name' => $outletName,
            'outlet_address' => $outletAddress,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'maps_url' => $mapsUrl,
            'free_shipping_radius_km' => $freeRadiusKm,
            'extra_shipping_fee_per_km' => $extraFeePerKm,
        ];

        if ($setting) {
            $setting->update($payload);
        } else {
            StoreSetting::create($payload);
        }

        return redirect()
            ->route('admin.store.edit')
            ->with('success', 'Alamat outlet toko berhasil diperbarui dan otomatis diterapkan di halaman portal.');
    }
}
