<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Kiraan gaji ikut jam kerja.
 *
 * Gaji dikira ikut minit sebenar (pro-rata):
 *   gaji = (minit kerja / 60) x kadar sejam
 * Contoh: 533 minit x RM9 sejam = RM79.95
 */
class PayService
{
    public const DEFAULT_HOURLY_RATE = 9.00;

    // Simpan kadar selepas baca sekali, supaya tak query database setiap baris
    private ?float $rate = null;

    public function hourlyRate(): float
    {
        return $this->rate ??= (float) Setting::getValue('hourly_rate', (string) self::DEFAULT_HOURLY_RATE);
    }

    public function payForMinutes(?int $minutes): ?float
    {
        if ($minutes === null) {
            return null;
        }

        return round($minutes / 60 * $this->hourlyRate(), 2);
    }

    /**
     * Format untuk paparan, contohnya "RM79.95".
     */
    public static function formatRm(?float $amount): string
    {
        return $amount === null ? '-' : 'RM' . number_format($amount, 2);
    }
}
