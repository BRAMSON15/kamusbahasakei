<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kata_id'
    ];

    protected $casts = [
        'user_id' => 'integer',
        'kata_id' => 'integer'
    ];

    /**
     * Relationship with User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with Kata
     */
    public function kata()
    {
        return $this->belongsTo(Kata::class);
    }

    /**
     * Toggle favorite for user and kata
     */
    public static function toggle($userId, $kataId)
    {
        $favorit = static::where('user_id', $userId)
                         ->where('kata_id', $kataId)
                         ->first();

        if ($favorit) {
            $favorit->delete();
            return false; // Removed from favorites
        } else {
            static::create([
                'user_id' => $userId,
                'kata_id' => $kataId
            ]);
            return true; // Added to favorites
        }
    }
}