<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password = null;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'nama' => fake()->name(),
            'password' => static::$password ??= 'password',
            'role' => fake()->randomElement([
                'admin',
                'kasir',
                'owner',
            ]),
            'status' => 'aktif',
            'remember_token' => Str::random(10),
        ];
    }
}
