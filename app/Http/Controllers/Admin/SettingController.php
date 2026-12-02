<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function storeSettings(): Response
    {
        return Inertia::render('Admin/SettingsStore', [
            'settings' => StoreSetting::getAllMap(),
        ]);
    }

    public function updateStoreSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'open_hours' => ['nullable', 'string', 'max:120'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
        ]);

        foreach (['store_name', 'tagline', 'address', 'whatsapp', 'open_hours'] as $key) {
            StoreSetting::updateOrCreate(['key' => $key], ['value' => $validated[$key] ?? '']);
        }

        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = 'logo-toko-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            StoreSetting::updateOrCreate(['key' => 'store_logo'], ['value' => '/images/' . $filename]);
        }

        return back()->with('success', 'Profil toko berhasil diperbarui.');
    }

    public function appearance(): Response
    {
        return Inertia::render('Admin/SettingsAppearance');
    }

    public function users(): Response
    {
        return Inertia::render('Admin/Users', [
            'users' => User::orderBy('id')->get(['id', 'name', 'email', 'role', 'is_active', 'created_at']),
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:admin,kasir'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'in:admin,kasir'],
            'is_active' => ['boolean'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'name' => $validated['name'],
            'role' => $validated['role'],
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }
}
