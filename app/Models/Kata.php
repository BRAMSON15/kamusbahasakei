<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kata extends Model
{
    use HasFactory;

    protected $fillable = [
        'kata',
        'slug',
        'pelafalan',
        'arti',
        'contoh',
        'sinonim',
        'antonim',
        'etimologi',
        'kategori_id',
        'is_active',
        'views'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'views' => 'integer',
        'kategori_id' => 'integer'
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($kata) {
            if (empty($kata->slug)) {
                $kata->slug = Str::slug($kata->kata);
            }
            if (is_null($kata->views)) {
                $kata->views = 0;
            }
        });

        static::updating(function ($kata) {
            if ($kata->isDirty('kata') && empty($kata->slug)) {
                $kata->slug = Str::slug($kata->kata);
            }
        });
    }

    /**
     * Get the route key for the model
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Relationship with Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /**
     * Relationship with Favorit
     */
    public function favorits()
    {
        return $this->hasMany(Favorit::class);
    }

    /**
     * Relationship with Komentar
     */
    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    /**
     * Check if kata is favorited by user
     */
    public function isFavoritedBy($userId)
    {
        if (!$userId) return false;
        return $this->favorits()->where('user_id', $userId)->exists();
    }

    /**
     * Increment views count
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get related words (same category)
     */
    public function getRelatedWords($limit = 5)
    {
        return static::where('kategori_id', $this->kategori_id)
            ->where('id', '!=', $this->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    /**
     * Scope for active words
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for search
     */
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('kata', 'LIKE', "%{$search}%")
                  ->orWhere('arti', 'LIKE', "%{$search}%")
                  ->orWhere('sinonim', 'LIKE', "%{$search}%");
            });
        }
        return $query;
    }

    /**
     * Scope for category filter
     */
    public function scopeByKategori($query, $kategoriId)
    {
        if ($kategoriId) {
            return $query->where('kategori_id', $kategoriId);
        }
        return $query;
    }

    /**
     * Scope for popular words
     */
    public function scopePopular($query, $limit = 10)
    {
        return $query->orderBy('views', 'desc')->limit($limit);
    }
}