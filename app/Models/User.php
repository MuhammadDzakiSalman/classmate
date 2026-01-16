<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'role',
        'google_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Kelas yang dibuat oleh user (sebagai guru)
     */
    public function createdClassrooms(): HasMany
    {
        return $this->hasMany(Classroom::class, 'teacher_id');
    }

    /**
     * Kelas yang diikuti user
     */
    public function classrooms(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class, 'classroom_members')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    /**
     * Postingan yang dibuat user
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Percobaan kuis oleh user
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Skor leaderboard user
     */
    public function leaderboardScores(): HasMany
    {
        return $this->hasMany(LeaderboardScore::class);
    }

    /**
     * Cek apakah user adalah guru
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Cek apakah user adalah siswa
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Token verifikasi email
     */
    public function verificationToken(): HasOne
    {
        return $this->hasOne(EmailVerificationToken::class);
    }

    /**
     * Cek apakah email sudah diverifikasi
     */
    public function isVerified(): bool
    {
        return $this->email_verified_at !== null;
    }

    /**
     * Cek apakah login via Google
     */
    public function isGoogleUser(): bool
    {
        return $this->google_id !== null;
    }
}
