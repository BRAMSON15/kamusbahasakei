<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index(Request $request)
    {
        $query = Kategori::withCount('katas');

        // Search
        if ($request->filled('search')) {
            $query->where('nama', 'LIKE', "%{$request->search}%");
        }

        // Sorting
        switch ($request->get('sort', 'terbaru')) {
            case 'abjad':
                $query->orderBy('nama', 'asc');
                break;
            case 'jumlah_kata':
                $query->orderBy('katas_count', 'desc');
                break;
            case 'urutan':
                $query->orderBy('urutan', 'asc')->orderBy('nama', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $kategoris = $query->paginate(15)->withQueryString();

        return view('admin.kategori.index', compact('kategoris'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama',
            'slug' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'warna' => 'nullable|string|max:20',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $slugSource = $request->filled('slug') ? $request->slug : $validated['nama'];
        $validated['slug'] = $this->generateUniqueSlug($slugSource);
        $validated['warna'] = $request->filled('warna') ? $request->warna : '#0284c7';
        $validated['icon'] = $request->filled('icon') ? $request->icon : 'fas fa-folder';
        $validated['urutan'] = $validated['urutan'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('kategoris', 'public');
        }

        Kategori::create($validated);

        if ($request->input('action') === 'save_and_new') {
            return redirect()->route('admin.kategori.create')
                ->with('success', 'Kategori berhasil ditambahkan. Silakan tambah kategori berikutnya.');
        }

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified category and its words
     */
    public function show(Kategori $kategori)
    {
        $kategori->loadCount('katas');
        $katas = $kategori->katas()->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.kategori.show', compact('kategori', 'katas'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit(Kategori $kategori)
    {
        $kategori->loadCount('katas');
        return view('admin.kategori.edit', compact('kategori'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategoris,nama,' . $kategori->id,
            'slug' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'warna' => 'nullable|string|max:20',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->filled('slug') && $request->slug !== $kategori->slug) {
            $validated['slug'] = $this->generateUniqueSlug($request->slug, $kategori->id);
        } elseif ($kategori->nama !== $validated['nama'] || empty($kategori->slug)) {
            $validated['slug'] = $this->generateUniqueSlug($validated['nama'], $kategori->id);
        } else {
            unset($validated['slug']);
        }

        $validated['warna'] = $request->filled('warna') ? $request->warna : '#0284c7';
        $validated['icon'] = $request->filled('icon') ? $request->icon : 'fas fa-folder';
        $validated['urutan'] = $validated['urutan'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->boolean('hapus_gambar') && $kategori->gambar) {
            Storage::disk('public')->delete($kategori->gambar);
            $validated['gambar'] = null;
        }

        if ($request->hasFile('gambar')) {
            if ($kategori->gambar) {
                Storage::disk('public')->delete($kategori->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('kategoris', 'public');
        }

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Remove the specified category
     */
    public function destroy(Kategori $kategori)
    {
        if ($kategori->katas()->count() > 0) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki ' . $kategori->katas()->count() . ' kata.');
        }

        if ($kategori->gambar) {
            Storage::disk('public')->delete($kategori->gambar);
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }

    /**
     * Generate a unique slug for a category
     */
    private function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source) ?: 'kategori';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Kategori::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
