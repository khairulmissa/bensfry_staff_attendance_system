<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('=== Cipta Akaun Owner BEN\'S FRY ===');

        $name = $this->command->ask('Nama penuh Owner');
        $username = $this->command->ask('Username Owner');
        $password = $this->command->secret('Password Owner (minimum 8 aksara)');

        if (! $name || ! $username || strlen((string) $password) < 8) {
            $this->command->error('Semua maklumat wajib diisi, dan password mesti sekurang-kurangnya 8 aksara.');
            return;
        }

        if (User::where('username', $username)->exists()) {
            $this->command->error("Username '{$username}' sudah wujud.");
            return;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'password' => $password,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->command->info("Akaun Owner '{$username}' berjaya dicipta!");
    }
}