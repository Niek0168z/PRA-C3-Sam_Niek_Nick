<?php

namespace Database\Factories;

use App\Models\GameMatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameMatch>
 */
class GameMatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'round_number' => 1,
            'scheduled_at' => now()->addWeek(),
            'field_number' => 1,
            'status' => GameMatch::STATUS_SCHEDULED,
        ];
    }
}
