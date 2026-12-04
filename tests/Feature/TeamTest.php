<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_rejects_a_second_team_for_the_same_coach(): void
    {
        $coach = User::factory()->has(Team::factory())->create();

        $this->expectException(UniqueConstraintViolationException::class);

        Team::factory()->for($coach, 'coach')->create();
    }
}
