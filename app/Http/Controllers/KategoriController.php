<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Display a listing of categories
     */
    public function index()
    {
        $kategoris = Kategori::active()
            ->ordered()
            ->withCount(['katas' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get();

        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Display the specified category
     */
    public function show(Request $request, Kategori $kategori)
    {
        if (!$kategori->is_active) {
            abort(404);
        }

        $query = $kategori->katas()->active()->with('kategori');

        // Search within category
        if ($request->filled('search')) {
            $query->search($request->search);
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

        return view('kategori.show', compact('kategori', 'katas'));
    }
}