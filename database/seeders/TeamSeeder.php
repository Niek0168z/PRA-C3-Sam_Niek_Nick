<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed four teams, each with its own coach and six players.
     */
    public function run(): void
    {
        Team::factory(10)->has(Player::factory(10))->create();
    }
}
