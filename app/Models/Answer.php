<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'answer_text',
        'answer_image',
        'is_correct',
        'order',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Soal induk
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * URL gambar jawaban
     */
    public function getAnswerImageUrlAttribute(): ?string
    {
        return $this->answer_image ? asset('storage/' . $this->answer_image) : null;
    }

    /**
     * Label jawaban (A, B, C, D, ...)
     */
    public function getLabelAttribute(): string
    {
        $labels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        return $labels[$this->order] ?? (string)($this->order + 1);
    }
}
