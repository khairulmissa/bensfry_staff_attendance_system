<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const MAX_SESSIONS_PER_DAY = 2;

        protected $fillable = [
        'work_date',
        'clock_in_at',
        'is_late',
        'late_minutes',
        'clock_out_at',
        'clock_in_latitude',
        'clock_in_longitude',
        'clock_out_latitude',
        'clock_out_longitude',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'clock_in_at' => 'datetime',
            'clock_out_at' => 'datetime',
            'is_late' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function durationInMinutes(): ?int
    {
        if (! $this->clock_out_at) {
            return null;
        }

        return (int) $this->clock_in_at->diffInMinutes($this->clock_out_at);
    }

    public function durationLabel(): string
    {
        $minutes = $this->durationInMinutes();

        return $minutes === null ? '-' : self::formatMinutes($minutes);
    }

    public static function formatMinutes(int $minutes): string
    {
        return intdiv($minutes, 60) . ' jam ' . ($minutes % 60) . ' minit';
    }
}