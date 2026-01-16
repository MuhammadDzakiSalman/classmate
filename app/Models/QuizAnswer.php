<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'answer_id',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * Percobaan kuis
     */
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class, 'attempt_id');
    }

    /**
     * Soal
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Jawaban yang dipilih
     */
    public function answer(): BelongsTo
    {
        return $this->belongsTo(Answer::class);
    }

    /**
     * Boot untuk auto-check jawaban
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($quizAnswer) {
            if ($quizAnswer->answer_id) {
                $answer = Answer::find($quizAnswer->answer_id);
                $quizAnswer->is_correct = $answer ? $answer->is_correct : false;
            }
        });
    }
}
