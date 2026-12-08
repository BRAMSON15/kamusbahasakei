<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kata;
use App\Models\Kategori;
use Illuminate\Support\Str;

class KataController extends Controller
{
    /**
     * Display a listing of words
     */
    public function index(Request $request)
    {
        $query = Kata::with('kategori');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->byKategori($request->kategori);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('is_active', false);
            }
        }

        // Sorting
        switch ($request->get('sort', 'terbaru')) {
            case 'abjad':
                $query->orderBy('kata', 'asc');
                break;
            case 'populer':
            case 'views':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $katas = $query->paginate(15)->withQueryString();
        $kategoris = Kategori::ordered()->get();

        return view('admin.kata.index', compact('katas', 'kategoris'));
    }

    /**
     * Show the form for creating a new word
     */
    public function create()
    {
        $kategoris = Kategori::active()->ordered()->get();
        return view('admin.kata.create', compact('kategoris'));
    }

    /**
     * Store a newly created word
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kata' => 'required|string|max:255|unique:katas,kata',
            'kategori_id' => 'required|exists:kategoris,id',
            'arti' => 'required|string|min:2',
            'pelafalan' => 'nullable|string|max:255',
            'contoh' => 'nullable|string',
            'sinonim' => 'nullable|string',
            'antonim' => 'nullable|string',
            'etimologi' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['kata']);
        $validated['is_active'] = $request->boolean('is_active');

        Kata::create($validated);

        if ($request->input('action') === 'save_and_new') {
            return redirect()->route('admin.kata.create')
                ->with('success', 'Kata berhasil ditambahkan. Silakan tambah kata berikutnya.');
        }

        return redirect()->route('admin.kata.index')
            ->with('success', 'Kata berhasil ditambahkan');
    }

    /**
     * Display the specified word
     */
    public function show(Kata $kata)
    {
        $kata->load('kategori')->loadCount('favorits');
        $relatedWords = $kata->getRelatedWords();

        return view('admin.kata.show', compact('kata', 'relatedWords'));
    }

    /**
     * Show the form for editing the specified word
     */
    public function edit(Kata $kata)
    {
        $kata->loadCount('favorits');
        $kategoris = Kategori::where(function ($query) use ($kata) {
            $query->where('is_active', true)
                  ->orWhere('id', $kata->kategori_id);
        })->ordered()->get();

        return view('admin.kata.edit', compact('kata', 'kategoris'));
    }

    /**
     * Update the specified word
     */
    public function update(Request $request, Kata $kata)
    {
        $validated = $request->validate([
            'kata' => 'required|string|max:255|unique:katas,kata,' . $kata->id,
            'kategori_id' => 'required|exists:kategoris,id',
            'arti' => 'required|string|min:2',
            'pelafalan' => 'nullable|string|max:255',
            'contoh' => 'nullable|string',
            'sinonim' => 'nullable|string',
            'antonim' => 'nullable|string',
            'etimologi' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        if ($kata->kata !== $validated['kata'] || empty($kata->slug)) {
            $validated['slug'] = $this->generateUniqueSlug($validated['kata'], $kata->id);
        }

        $validated['is_active'] = $request->boolean('is_active');

        $kata->update($validated);

        return redirect()->route('admin.kata.index')
            ->with('success', 'Kata berhasil diperbarui');
    }

    /**
     * Remove the specified word
     */
    public function destroy(Kata $kata)
    {
        $kata->delete();

        return redirect()->route('admin.kata.index')
            ->with('success', 'Kata berhasil dihapus');
    }

    /**
     * Toggle active status
     */
    public function toggleStatus(Kata $kata)
    {
        $kata->update(['is_active' => !$kata->is_active]);

        $status = $kata->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return response()->json([
            'success' => true,
            'message' => "Kata berhasil {$status}",
            'is_active' => $kata->is_active,
        ]);
    }

    /**
     * Duplicate an existing word
     */
    public function duplicate(Kata $kata)
    {
        $baseName = $kata->kata . ' (Salinan)';
        $newName = $baseName;
        $counter = 2;
        while (Kata::where('kata', $newName)->exists()) {
            $newName = $kata->kata . " (Salinan {$counter})";
            $counter++;
        }

        $copy = Kata::create([
            'kata' => $newName,
            'slug' => $this->generateUniqueSlug($newName),
            'pelafalan' => $kata->pelafalan,
            'arti' => $kata->arti,
            'contoh' => $kata->contoh,
            'sinonim' => $kata->sinonim,
            'antonim' => $kata->antonim,
            'etimologi' => $kata->etimologi,
            'kategori_id' => $kata->kategori_id,
            'is_active' => false,
            'views' => 0,
        ]);

        return redirect()->route('admin.kata.edit', $copy->id)
            ->with('success', 'Kata berhasil diduplikasi. Silakan sesuaikan data kata baru.');
    }

    /**
     * Generate a unique slug for a word
     */
    private function generateUniqueSlug(string $kata, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($kata) ?: 'kata';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Kata::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
