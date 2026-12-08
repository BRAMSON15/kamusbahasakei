<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kata;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    /**
     * Display a listing of comments
     */
    public function index(Request $request)
    {
        $query = Komentar::with(['kata', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('isi', 'LIKE', "%{$search}%")
                  ->orWhereHas('kata', fn ($kq) => $kq->where('kata', 'LIKE', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kata_id')) {
            $query->where('kata_id', $request->kata_id);
        }

        $komentars = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $stats = [
            'total' => Komentar::count(),
            'pending' => Komentar::where('status', 'pending')->count(),
            'approved' => Komentar::where('status', 'approved')->count(),
            'rejected' => Komentar::where('status', 'rejected')->count(),
        ];

        $katas = Kata::orderBy('kata', 'asc')->get(['id', 'kata']);

        return view('admin.komentar.index', compact('komentars', 'stats', 'katas'));
    }

    /**
     * Show the form for creating a new comment
     */
    public function create()
    {
        $katas = Kata::orderBy('kata', 'asc')->get(['id', 'kata']);
        return view('admin.komentar.create', compact('katas'));
    }

    /**
     * Store a newly created comment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kata_id' => 'nullable|exists:katas,id',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'isi' => 'required|string|min:3',
            'status' => 'required|in:pending,approved,rejected',
            'balasan_admin' => 'nullable|string',
        ]);

        Komentar::create($validated);

        return redirect()->route('admin.komentar.index')
            ->with('success', 'Komentar berhasil ditambahkan.');
    }

    /**
     * Show the form for editing / moderating a comment
     */
    public function edit(Komentar $komentar)
    {
        $komentar->load(['kata', 'user']);
        $katas = Kata::orderBy('kata', 'asc')->get(['id', 'kata']);

        return view('admin.komentar.edit', compact('komentar', 'katas'));
    }

    /**
     * Update / moderate the specified comment
     */
    public function update(Request $request, Komentar $komentar)
    {
        $validated = $request->validate([
            'kata_id' => 'nullable|exists:katas,id',
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'isi' => 'required|string|min:3',
            'status' => 'required|in:pending,approved,rejected',
            'balasan_admin' => 'nullable|string',
        ]);

        $komentar->update($validated);

        return redirect()->route('admin.komentar.index')
            ->with('success', 'Komentar berhasil diperbarui.');
    }

    /**
     * Approve a comment quickly
     */
    public function approve(Komentar $komentar)
    {
        $komentar->update(['status' => 'approved']);

        return back()->with('success', 'Komentar berhasil disetujui.');
    }

    /**
     * Reject a comment quickly
     */
    public function reject(Komentar $komentar)
    {
        $komentar->update(['status' => 'rejected']);

        return back()->with('success', 'Komentar berhasil ditolak.');
    }

    /**
     * Remove the specified comment
     */
    public function destroy(Komentar $komentar)
    {
        $komentar->delete();

        return redirect()->route('admin.komentar.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}
