<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            if ($user->isAdmin()) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            } else {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Anda tidak memiliki akses admin.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $totalKata = \App\Models\Kata::count();
        $kataAktif = \App\Models\Kata::active()->count();
        $totalKategori = \App\Models\Kategori::count();
        $totalPengguna = User::count();
        $totalKomentar = \App\Models\Komentar::count();
        $komentarPending = \App\Models\Komentar::pending()->count();

        $kategoriStats = \App\Models\Kategori::withCount('katas')
            ->orderBy('katas_count', 'desc')
            ->get();

        // Build real recent activities from latest records
        $activities = collect();

        foreach (\App\Models\Kata::with('kategori')->latest()->take(3)->get() as $kata) {
            $activities->push([
                'icon' => 'fa-plus',
                'color' => '#10b981',
                'title' => 'Kata baru ditambahkan',
                'detail' => "\"{$kata->kata}\" - " . ($kata->kategori->nama ?? 'Umum'),
                'time' => $kata->created_at,
                'url' => route('admin.kata.edit', $kata->id),
            ]);
        }

        foreach (\App\Models\Komentar::with('kata')->latest()->take(2)->get() as $komentar) {
            $activities->push([
                'icon' => 'fa-comment-dots',
                'color' => '#f59e0b',
                'title' => 'Komentar baru dari ' . $komentar->nama,
                'detail' => \Illuminate\Support\Str::limit($komentar->isi, 45),
                'time' => $komentar->created_at,
                'url' => route('admin.komentar.edit', $komentar->id),
            ]);
        }

        foreach (User::latest()->take(2)->get() as $user) {
            $activities->push([
                'icon' => 'fa-user-plus',
                'color' => '#8b5cf6',
                'title' => 'Pengguna terdaftar',
                'detail' => "\"{$user->name}\"",
                'time' => $user->created_at,
                'url' => route('admin.pengguna.edit', $user->id),
            ]);
        }

        $aktivitasTerbaru = $activities
            ->filter(fn ($a) => $a['time'] !== null)
            ->sortByDesc('time')
            ->take(4)
            ->values();

        $data = [
            'totalKata' => $totalKata,
            'kataAktif' => $kataAktif,
            'totalKategori' => $totalKategori,
            'totalPengguna' => $totalPengguna,
            'totalKomentar' => $totalKomentar,
            'komentarPending' => $komentarPending,
            'kategoriStats' => $kategoriStats,
            'kataPopuler' => \App\Models\Kata::active()->popular(5)->with('kategori')->get(),
            'kataTerbaru' => \App\Models\Kata::with('kategori')->latest()->take(5)->get(),
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'siteTagline' => \App\Models\Pengaturan::getValue('site_tagline', 'Bahasa Kei Warisan Budaya Kita'),
        ];

        return view('admin.dashboard', $data);
    }

    /**
     * Show admin statistics
     */
    public function statistik()
    {
        $data = [
            'totalKata' => \App\Models\Kata::count(),
            'totalKategori' => \App\Models\Kategori::count(),
            'totalPengguna' => User::count(),
            'kataAktif' => \App\Models\Kata::active()->count(),
            'kataTidakAktif' => \App\Models\Kata::where('is_active', false)->count(),
            'kataPopuler' => \App\Models\Kata::active()->popular(10)->with('kategori')->get(),
            'kategoriStats' => \App\Models\Kategori::withCount('katas')->get(),
            'monthlyStats' => $this->getMonthlyStats(),
            'dailyViews' => $this->getDailyViews(),
        ];

        return view('admin.statistik.index', $data);
    }

    /**
     * Get monthly statistics
     */
    private function getMonthlyStats()
    {
        // This would typically query actual data
        // For now, returning sample data
        return collect([
            ['month' => 'Jan', 'kata' => 45, 'views' => 1200],
            ['month' => 'Feb', 'kata' => 52, 'views' => 1450],
            ['month' => 'Mar', 'kata' => 38, 'views' => 1100],
            ['month' => 'Apr', 'kata' => 61, 'views' => 1680],
            ['month' => 'May', 'kata' => 49, 'views' => 1320],
            ['month' => 'Jun', 'kata' => 55, 'views' => 1520],
        ]);
    }

    /**
     * Get daily views for the last 7 days
     */
    private function getDailyViews()
    {
        // This would typically query actual data
        // For now, returning sample data
        return collect([
            ['date' => now()->subDays(6)->format('M d'), 'views' => 180],
            ['date' => now()->subDays(5)->format('M d'), 'views' => 220],
            ['date' => now()->subDays(4)->format('M d'), 'views' => 195],
            ['date' => now()->subDays(3)->format('M d'), 'views' => 240],
            ['date' => now()->subDays(2)->format('M d'), 'views' => 210],
            ['date' => now()->subDays(1)->format('M d'), 'views' => 260],
            ['date' => now()->format('M d'), 'views' => 185],
        ]);
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}