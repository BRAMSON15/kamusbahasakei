<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorit;
use App\Models\Kata;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    /**
     * Create a new controller instance
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's favorite words
     */
    public function index(Request $request)
    {
        $query = Favorit::where('user_id', Auth::id())
            ->with(['kata' => function ($q) {
                $q->with('kategori');
            }]);

        // Search in favorites
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kata', function ($q) use ($search) {
                $q->search($search);
            });
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->whereHas('kata', function ($q) use ($request) {
                $q->where('kategori_id', $request->kategori);
            });
        }

        $favorits = $query->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('favorit.index', compact('favorits'));
    }

    /**
     * Toggle favorite status (AJAX)
     */
    public function toggle(Request $request, $kataId)
    {
        $kata = Kata::findOrFail($kataId);
        
        if (!$kata->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Kata tidak tersedia'
            ], 404);
        }

        $isFavorited = Favorit::toggle(Auth::id(), $kataId);

        return response()->json([
            'success' => true,
            'is_favorited' => $isFavorited,
            'message' => $isFavorited ? 'Ditambahkan ke favorit' : 'Dihapus dari favorit'
        ]);
    }
}