<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'staff_code',
        'phone',
        'position',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));

        return collect($words)
            ->filter(fn ($word) => preg_match('/^\p{L}/u', $word))
            ->take(2)
            ->map(fn ($word) => mb_substr($word, 0, 1))
            ->implode('');
    }

    /**
     * Log keluar user ini dari SEMUA peranti, kecuali session $exceptSessionId (kalau diberi).
     * Juga batalkan semua cookie "Ingat saya".
     */
    public function logoutFromAllDevices(?string $exceptSessionId = null): void
    {
        $this->forceFill(['remember_token' => Str::random(60)])->save();

        DB::table('sessions')
            ->where('user_id', $this->id)
            ->when($exceptSessionId, fn ($query, $sessionId) => $query->where('id', '!=', $sessionId))
            ->delete();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function dayOffs(): HasMany
    {
        return $this->hasMany(DayOff::class);
    }

    public function todayAttendances(): HasMany
    {
        return $this->attendances()->whereDate('work_date', today());
    }

    public function openAttendanceToday(): ?Attendance
    {
        return $this->todayAttendances()->whereNull('clock_out_at')->first();
    }

    public function canClockIn(): bool
    {
        return $this->openAttendanceToday() === null
            && $this->todayAttendances()->count() < Attendance::MAX_SESSIONS_PER_DAY;
    }
}