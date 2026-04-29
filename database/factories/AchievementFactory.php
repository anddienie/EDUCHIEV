<?php

namespace Database\Factories;

use App\Models\Achievement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Achievement>
 */
class AchievementFactory extends Factory
{
    protected $model = Achievement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['akademik', 'non_akademik'];
        $category = fake()->randomElement($categories);
        
        return [
            'user_id' => User::factory()->student(),
            'name' => fake()->sentence(3),
            'category' => $category,
            'description' => fake()->paragraph(),
            'achievement_date' => fake()->dateTimeBetween('-3 months'),
            'file_path' => null,
            'points' => fake()->numberBetween(50, 300),
            'status' => 'verified',
            'admin_notes' => fake()->sentence(),
            'verified_by' => User::factory()->admin(),
            'verified_at' => now(),
        ];
    }

    /**
     * Indicate the achievement is pending verification.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'admin_notes' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);
    }

    /**
     * Indicate the achievement is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'verified_by' => User::factory()->admin(),
            'verified_at' => now(),
        ]);
    }

    /**
     * Set achievement as akademik.
     */
    public function akademik(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'akademik',
        ]);
    }

    /**
     * Set achievement as non_akademik.
     */
    public function nonAkademik(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'non_akademik',
        ]);
    }
}
