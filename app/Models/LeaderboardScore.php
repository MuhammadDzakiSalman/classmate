<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaderboardScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'user_id',
        'total_points',
    ];

    protected $casts = [
        'total_points' => 'integer',
    ];

    /**
     * Kelas
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * User/siswa
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk leaderboard dengan ranking
     */
    public function scopeRanked($query)
    {
        return $query->orderByDesc('total_points');
    }

    /**
     * Dapatkan leaderboard untuk kelas tertentu
     */
    public static function getLeaderboard($classroomId, $limit = 10)
    {
        return self::where('classroom_id', $classroomId)
            ->with('user:id,name,avatar')
            ->ranked()
            ->limit($limit)
            ->get()
            ->map(function ($score, $index) {
                $score->rank = $index + 1;
                return $score;
            });
    }

    /**
     * Dapatkan ranking user di kelas
     */
    public static function getUserRank($classroomId, $userId): ?int
    {
        $userScore = self::where('classroom_id', $classroomId)
            ->where('user_id', $userId)
            ->first();

        if (!$userScore) {
            return null;
        }

        return self::where('classroom_id', $classroomId)
            ->where('total_points', '>', $userScore->total_points)
            ->count() + 1;
    }
}
