<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kata;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\Pengaturan;

class KataController extends Controller
{
    /**
     * Display a listing of words
     */
    public function index(Request $request)
    {
        $query = Kata::active()->with('kategori');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        // Sorting
        switch ($request->get('sort', 'terbaru')) {
            case 'abjad':
                $query->orderBy('kata', 'asc');
                break;
            case 'populer':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $katas = $query->paginate(12)->withQueryString();
        $kategoris = Kategori::active()->ordered()->get();

        return view('kamus.index', compact('katas', 'kategoris'));
    }

    /**
     * Display the specified word
     */
    public function show(Kata $kata)
    {
        if (!$kata->is_active) {
            abort(404);
        }

        // Increment views
        $kata->incrementViews();

        // Get related words
        $relatedWords = $kata->getRelatedWords();
        $kataTerkait = $relatedWords;
        $isFavorite = Auth::check() ? $kata->isFavoritedBy(Auth::id()) : false;
        $komentars = $kata->komentars()->approved()->latest()->get();
        $enableComments = Pengaturan::getValue('enable_comments', '1') === '1';

        return view('kamus.show', compact('kata', 'relatedWords', 'kataTerkait', 'isFavorite', 'komentars', 'enableComments'));
    }

    /**
     * Store a public comment on a word
     */
    public function storeKomentar(Request $request, Kata $kata)
    {
        if (Pengaturan::getValue('enable_comments', '1') !== '1') {
            return back()->with('error', 'Fitur komentar sedang dinonaktifkan.');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'email' => 'nullable|email|max:255',
            'isi' => 'required|string|min:3|max:1000',
        ]);

        $autoApprove = Pengaturan::getValue('auto_approve_comments', '0') === '1';

        Komentar::create([
            'kata_id' => $kata->id,
            'user_id' => Auth::id(),
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? (Auth::user()?->email),
            'isi' => $validated['isi'],
            'status' => $autoApprove ? 'approved' : 'pending',
        ]);

        $msg = $autoApprove
            ? 'Komentar Anda berhasil dipublikasikan.'
            : 'Terima kasih! Komentar Anda telah dikirim dan menunggu moderasi admin.';

        return back()->with('success', $msg);
    }

    /**
     * Search words
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return redirect()->route('kamus.index');
        }

        $katas = Kata::active()
            ->with('kategori')
            ->search($query)
            ->orderBy('views', 'desc')
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::active()->ordered()->get();

        return view('kamus.search', compact('katas', 'kategoris', 'query'));
    }
}