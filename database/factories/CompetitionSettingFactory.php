<?php

namespace Database\Factories;

use App\Models\CompetitionSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompetitionSetting>
 */
class CompetitionSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'fields_count' => CompetitionSetting::DEFAULT_FIELDS_COUNT,
        ];
    }
}
