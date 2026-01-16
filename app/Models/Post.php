<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'user_id',
        'type',
        'title',
        'description',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Kelas tempat postingan
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Pembuat postingan
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Detail materi (jika type = material)
     */
    public function material(): HasOne
    {
        return $this->hasOne(Material::class);
    }

    /**
     * Detail kuis (jika type = quiz)
     */
    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    /**
     * Cek apakah postingan adalah materi
     */
    public function isMaterial(): bool
    {
        return $this->type === 'material';
    }

    /**
     * Cek apakah postingan adalah kuis
     */
    public function isQuiz(): bool
    {
        return $this->type === 'quiz';
    }

    /**
     * Scope untuk materi
     */
    public function scopeMaterials($query)
    {
        return $query->where('type', 'material');
    }

    /**
     * Scope untuk kuis
     */
    public function scopeQuizzes($query)
    {
        return $query->where('type', 'quiz');
    }

    /**
     * Scope untuk postingan yang sudah dipublish
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }
}
