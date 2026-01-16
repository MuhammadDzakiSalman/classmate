<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'name',
        'code',
        'slug',
        'description',
        'cover_image',
        'is_archived',
    ];

    protected $casts = [
        'is_archived' => 'boolean',
    ];

    /**
     * Get route key name for model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Boot method untuk generate kode kelas
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($classroom) {
            if (empty($classroom->code)) {
                $classroom->code = self::generateUniqueCode();
            }
            if (empty($classroom->slug)) {
                $classroom->slug = self::generateUniqueSlug($classroom->name);
            }
        });
    }

    /**
     * Generate kode unik untuk kelas
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Generate slug unik untuk kelas
     */
    public static function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name) . '-' . strtolower(Str::random(8));
        
        while (self::where('slug', $slug)->exists()) {
            $slug = Str::slug($name) . '-' . strtolower(Str::random(8));
        }

        return $slug;
    }

    /**
     * Guru pembuat kelas
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Anggota kelas
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'classroom_members')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    /**
     * Siswa dalam kelas
     */
    public function students(): BelongsToMany
    {
        return $this->members()->wherePivot('role', 'student');
    }

    /**
     * Postingan dalam kelas
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Skor leaderboard di kelas
     */
    public function leaderboardScores(): HasMany
    {
        return $this->hasMany(LeaderboardScore::class);
    }

    /**
     * Hitung jumlah anggota
     */
    public function getMembersCountAttribute(): int
    {
        return $this->members()->count();
    }

    /**
     * Hitung jumlah kuis
     */
    public function getQuizzesCountAttribute(): int
    {
        return $this->posts()->where('type', 'quiz')->count();
    }

    /**
     * Hitung jumlah materi
     */
    public function getMaterialsCountAttribute(): int
    {
        return $this->posts()->where('type', 'material')->count();
    }
}
