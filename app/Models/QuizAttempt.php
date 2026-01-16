<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'user_id',
        'score',
        'total_points',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    /**
     * Kuis yang dikerjakan
     */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Siswa yang mengerjakan
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Jawaban siswa
     */
    public function answers(): HasMany
    {
        return $this->hasMany(QuizAnswer::class, 'attempt_id');
    }

    /**
     * Cek apakah sudah selesai
     */
    public function isFinished(): bool
    {
        return $this->finished_at !== null;
    }

    /**
     * Persentase skor
     */
    public function getScorePercentageAttribute(): float
    {
        if ($this->total_points === 0) {
            return 0;
        }
        return round(($this->score / $this->total_points) * 100, 2);
    }

    /**
     * Hitung dan simpan skor
     */
    public function calculateScore(): void
    {
        $correctAnswers = $this->answers()->where('is_correct', true)->get();
        $score = 0;

        foreach ($correctAnswers as $answer) {
            $score += $answer->question->points ?? 0;
        }

        $this->score = $score;
        $this->total_points = $this->quiz->total_points;
        $this->save();
    }

    /**
     * Selesaikan kuis
     */
    public function finish(): void
    {
        $this->calculateScore();
        $this->finished_at = now();
        $this->save();

        // Update leaderboard
        $this->updateLeaderboard();
    }

    /**
     * Update skor leaderboard
     */
    protected function updateLeaderboard(): void
    {
        $classroom = $this->quiz->post->classroom;
        
        LeaderboardScore::updateOrCreate(
            [
                'classroom_id' => $classroom->id,
                'user_id' => $this->user_id,
            ],
            []
        )->increment('total_points', $this->score);
    }
}
