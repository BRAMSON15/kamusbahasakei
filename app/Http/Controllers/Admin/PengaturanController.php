<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        $settings = array_merge(Pengaturan::defaults(), Pengaturan::getAllKeyed());
        $admin = Auth::user();

        return view('admin.pengaturan.index', compact('settings', 'admin'));
    }

    /**
     * Update application settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:120',
            'site_tagline' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'contact_email' => 'nullable|email|max:255',
            'contact_address' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string|max:255',
            'items_per_page' => 'required|integer|min:6|max:60',
        ]);

        $generalKeys = [
            'site_name' => 'Nama Situs',
            'site_tagline' => 'Tagline / Semboyan',
            'site_description' => 'Deskripsi Situs',
            'contact_email' => 'Email Kontak',
            'contact_address' => 'Alamat',
            'footer_text' => 'Teks Footer',
        ];

        foreach ($generalKeys as $key => $label) {
            Pengaturan::setValue($key, $validated[$key] ?? '', 'general', $label);
        }

        Pengaturan::setValue('items_per_page', (string) $validated['items_per_page'], 'display', 'Jumlah Kata Per Halaman');

        $booleanSettings = [
            'enable_comments' => 'Aktifkan Komentar Publik',
            'auto_approve_comments' => 'Setujui Komentar Otomatis',
            'enable_registration' => 'Aktifkan Registrasi Pengguna',
            'maintenance_mode' => 'Mode Pemeliharaan',
        ];

        foreach ($booleanSettings as $key => $label) {
            Pengaturan::setValue($key, $request->boolean($key) ? '1' : '0', 'features', $label);
        }

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    /**
     * Update logged-in admin profile & password
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($validated['password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return back()->withInput()->withErrors([
                    'current_password' => 'Kata sandi saat ini tidak sesuai.',
                ]);
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Profil administrator berhasil diperbarui.');
    }
}
