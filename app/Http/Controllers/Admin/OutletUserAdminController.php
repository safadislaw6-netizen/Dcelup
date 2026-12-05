<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class OutletUserAdminController extends Controller
{
    /**
     * Daftar akun pengelola outlet & administrator.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = $request->query('role');

        $query = User::query()
            ->whereIn('role', [User::ROLE_OUTLET_MANAGER, User::ROLE_ADMIN])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleFilter && in_array($roleFilter, [User::ROLE_OUTLET_MANAGER, User::ROLE_ADMIN], true)) {
            $query->where('role', $roleFilter);
        }

        $users = $query->paginate(12)->withQueryString();

        $stats = [
            'total_staff' => User::whereIn('role', [User::ROLE_OUTLET_MANAGER, User::ROLE_ADMIN])->count(),
            'outlet_managers' => User::where('role', User::ROLE_OUTLET_MANAGER)->count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'search', 'roleFilter'));
    }

    /**
     * Form tambah akun pengelola outlet baru.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Simpan akun pengelola outlet baru (otomatis terverifikasi agar langsung siap masuk).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in([User::ROLE_OUTLET_MANAGER, User::ROLE_ADMIN])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun {$user->roleLabel()} ({$user->name}) berhasil ditambahkan.");
    }

    /**
     * Form ubah akun pengelola outlet.
     */
    public function edit(User $user): View
    {
        abort_unless($user->isStaff(), 404);

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Perbarui data akun pengelola outlet.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isStaff(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in([User::ROLE_OUTLET_MANAGER, User::ROLE_ADMIN])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ((int) $user->id === (int) $request->user()->id && $validated['role'] !== User::ROLE_ADMIN) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun administrator Anda sendiri yang sedang login.']);
        }

        $data = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun pengelola outlet.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isStaff(), 404);

        if ((int) $user->id === (int) $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Akun pengelola \"{$name}\" berhasil dihapus.");
    }
}
