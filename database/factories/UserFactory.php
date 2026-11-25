<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Password yang digunakan oleh semua user palsu dalam ujian.
     */
    protected static ?string $password;

    /**
     * "Resepi" asas untuk satu staff palsu.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->lexify('staff_??????'),
            'staff_code' => fake()->unique()->numerify('BF-####'),
            'phone' => fake()->numerify('01#-### ####'),
            'position' => 'Kitchen Crew',
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'staff',
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * User ini ialah Owner.
     */
    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'owner',
            'staff_code' => null,
            'position' => 'Owner',
        ]);
    }

    /**
     * Akaun user ini tidak aktif.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}