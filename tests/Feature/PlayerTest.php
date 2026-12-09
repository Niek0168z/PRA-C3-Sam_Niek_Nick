<?php

namespace Tests\Feature;

use App\Models\Player;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlayerTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_rejects_the_same_player_name_in_a_second_team(): void
    {
        Player::factory()->create(['name' => 'Jan de Vries']);

        $this->expectException(UniqueConstraintViolationException::class);

        Player::factory()->create(['name' => 'Jan de Vries']);
    }
}
