<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'type' => 'student',
            'nisn' => fake()->unique()->numerify('##########'),
            'class' => fake()->randomElement(['10 IPA 1', '10 IPA 2', '11 IPA 1', '11 IPA 2', '12 IPA 1', '12 IPA 2', '10 IPS 1', '11 IPS 1', '12 IPS 1']),
            'avatar' => 'https://via.placeholder.com/150?text=' . urlencode(fake()->firstName()),
            'phone' => fake()->phoneNumber(),
            'bio' => fake()->sentence(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate the user is an admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'admin',
            'nisn' => null,
            'class' => null,
        ]);
    }

    /**
     * Indicate the user is a student.
     */
    public function student(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'student',
        ]);
    }
}
