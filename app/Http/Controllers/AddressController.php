<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Halaman kelola & pilih alamat pelanggan dengan real-time Google Maps.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->isStaff()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Halaman alamat pengiriman hanya tersedia untuk role pelanggan.');
        }

        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_active')
            ->orderByDesc('last_used_at')
            ->latest('id')
            ->get();

        $activeAddress = $addresses->first();
        $gpsPreview = $request->session()->get('gps_preview');
        $redirectTo = $this->sanitizeRedirectUrl($request->query('redirect_to'));

        return view('addresses.index', compact(
            'addresses',
            'activeAddress',
            'gpsPreview',
            'redirectTo'
        ));
    }

    /**
     * Simpan alamat pengiriman baru milik pelanggan.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->user()->isStaff()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Role administrator tidak dapat menyimpan alamat pengiriman pelanggan.');
        }

        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'set_active' => ['nullable', 'boolean'],
            'redirect_to' => ['nullable', 'string', 'max:500'],
        ]);

        $setActive = $request->boolean('set_active', true);

        $address = DB::transaction(function () use ($request, $validated, $setActive) {
            if ($setActive) {
                $request->user()->addresses()->update(['is_active' => false]);
            }

            return $request->user()->addresses()->create([
                'label' => !empty(trim((string) ($validated['label'] ?? ''))) ? trim($validated['label']) : null,
                'recipient_name' => trim($validated['recipient_name']),
                'recipient_phone' => trim($validated['recipient_phone']),
                'address' => trim($validated['address']),
                'latitude' => (float) $validated['latitude'],
                'longitude' => (float) $validated['longitude'],
                'is_active' => $setActive,
                'last_used_at' => $setActive ? now() : null,
            ]);
        });

        if ($setActive) {
            $request->session()->forget('gps_preview');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat baru berhasil disimpan.',
                'address' => $address,
            ], 201);
        }

        $redirectTo = $this->sanitizeRedirectUrl($validated['redirect_to'] ?? null, route('addresses.index'));

        return redirect($redirectTo)
            ->with('success', 'Alamat pengiriman "' . $address->displayTitle() . '" berhasil disimpan.');
    }

    /**
     * Perbarui alamat pelanggan yang sudah ada.
     */
    public function update(Request $request, CustomerAddress $address): RedirectResponse|JsonResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:2000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'set_active' => ['nullable', 'boolean'],
        ]);

        $setActive = $request->boolean('set_active', $address->is_active);

        DB::transaction(function () use ($request, $address, $validated, $setActive) {
            if ($setActive) {
                $request->user()->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_active' => false]);
            }

            $address->update([
                'label' => !empty(trim((string) ($validated['label'] ?? ''))) ? trim($validated['label']) : null,
                'recipient_name' => trim($validated['recipient_name']),
                'recipient_phone' => trim($validated['recipient_phone']),
                'address' => trim($validated['address']),
                'latitude' => (float) $validated['latitude'],
                'longitude' => (float) $validated['longitude'],
                'is_active' => $setActive,
                'last_used_at' => $setActive ? now() : $address->last_used_at,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat berhasil diperbarui.',
                'address' => $address->fresh(),
            ]);
        }

        return redirect()
            ->route('addresses.index')
            ->with('success', 'Alamat "' . $address->displayTitle() . '" berhasil diperbarui.');
    }

    /**
     * Pilih alamat sebagai alamat pengiriman aktif (Terakhir Digunakan).
     */
    public function select(Request $request, CustomerAddress $address): RedirectResponse|JsonResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        DB::transaction(function () use ($request, $address) {
            $request->user()->addresses()
                ->where('id', '!=', $address->id)
                ->update(['is_active' => false]);

            $address->update([
                'is_active' => true,
                'last_used_at' => now(),
            ]);
        });

        $request->session()->forget('gps_preview');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat aktif dipilih.',
                'address' => $address->fresh(),
            ]);
        }

        $redirectTo = $this->sanitizeRedirectUrl($request->input('redirect_to'), route('products.index'));

        return redirect($redirectTo)
            ->with('success', 'Lokasi pengiriman diubah ke: ' . $address->displayTitle());
    }

    /**
     * Hapus alamat tersimpan milik pelanggan.
     */
    public function destroy(Request $request, CustomerAddress $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $wasActive = $address->is_active;
        $address->delete();

        if ($wasActive) {
            $fallback = $request->user()->addresses()->latest('id')->first();
            if ($fallback) {
                $fallback->update([
                    'is_active' => true,
                    'last_used_at' => $fallback->last_used_at ?? now(),
                ]);
            }
        }

        return redirect()
            ->route('addresses.index')
            ->with('success', 'Alamat berhasil dihapus.');
    }

    /**
     * Simpan pratinjau lokasi GPS real-time sementara di sesi pelanggan.
     */
    public function saveGpsPreview(Request $request): JsonResponse
    {
        if ($request->user()->isStaff()) {
            return response()->json(['success' => false], 403);
        }

        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:2000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $preview = [
            'label' => !empty(trim((string) ($validated['label'] ?? ''))) ? trim($validated['label']) : null,
            'address' => trim($validated['address']),
            'latitude' => (float) $validated['latitude'],
            'longitude' => (float) $validated['longitude'],
        ];

        $request->session()->put('gps_preview', $preview);

        return response()->json([
            'success' => true,
            'preview' => $preview,
        ]);
    }

    /**
     * Pastikan URL redirect berasal dari domain aplikasi yang sama.
     */
    private function sanitizeRedirectUrl(?string $url, ?string $default = null): string
    {
        $fallback = $default ?? route('products.index');

        if (empty($url)) {
            return $fallback;
        }

        if (str_starts_with($url, '/')) {
            return $url;
        }

        $appHost = parse_url(config('app.url'), PHP_URL_HOST);
        $targetHost = parse_url($url, PHP_URL_HOST);

        if ($targetHost && ($targetHost === $appHost || $targetHost === request()->getHost())) {
            return $url;
        }

        return $fallback;
    }
}
