<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Hidupkan aplikasi Laravel untuk ujian, KEMUDIAN semak database.
     * Halang ujian daripada berjalan pada database yang bukan database ujian.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $config = $app['config'];
        $database = (string) $config->get('database.connections.' . $config->get('database.default') . '.database');

        if (! str_ends_with($database, '_test')) {
            throw new RuntimeException(
                "BAHAYA: Ujian cuba guna database '{$database}'. "
                . "Ujian hanya dibenarkan pada database yang berakhir dengan '_test'. "
                . 'Semak tetapan DB_DATABASE dalam phpunit.xml.'
            );
        }

        return $app;
    }
}