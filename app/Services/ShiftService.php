<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\CarbonInterface;

class ShiftService
{
    public const DEFAULT_START = '14:00';
    public const DEFAULT_END = '23:00';
    public const DEFAULT_GRACE_MINUTES = 20;

    public function shiftStart(): string
    {
        return Setting::getValue('shift_start', self::DEFAULT_START);
    }

    public function shiftEnd(): string
    {
        return Setting::getValue('shift_end', self::DEFAULT_END);
    }

    public function graceMinutes(): int
    {
        return (int) Setting::getValue('late_grace_minutes', (string) self::DEFAULT_GRACE_MINUTES);
    }

    /**
     * Berapa minit selepas mula shift (0 kalau datang awal / tepat masa).
     */
    public function minutesAfterShiftStart(CarbonInterface $clockIn): int
    {
        $shiftStart = $clockIn->copy()->setTimeFromTimeString($this->shiftStart());

        if ($clockIn->lessThanOrEqualTo($shiftStart)) {
            return 0;
        }

        return (int) $shiftStart->diffInMinutes($clockIn);
    }

    /**
     * Lewat kalau minit selepas mula shift >= tempoh ihsan.
     */
    public function isLate(int $minutesAfterStart): bool
    {
        return $minutesAfterStart >= $this->graceMinutes();
    }

    /**
     * Teks shift untuk paparan, contohnya "2:00 PM – 11:00 PM".
     */
    public function shiftLabel(): string
    {
        return $this->formatTime($this->shiftStart()) . ' – ' . $this->formatTime($this->shiftEnd());
    }

    private function formatTime(string $time): string
    {
        return now()->setTimeFromTimeString($time)->format('g:i A');
    }
}