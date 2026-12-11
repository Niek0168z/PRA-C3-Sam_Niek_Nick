<?php

namespace Tests\Feature;

use App\Models\GameMatch;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StandingsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Maak een wedstrijd met uitslag aan.
     */
    private function playMatch(Team $teamA, ?int $goalsTeamA, Team $teamB, ?int $goalsTeamB): void
    {
        $match = GameMatch::create([
            'round_number' => 1,
            'scheduled_at' => now(),
            'field_number' => 1,
            'status' => 'gespeeld',
        ]);

        $match->matchTeams()->create(['team_id' => $teamA->id, 'goals' => $goalsTeamA]);
        $match->matchTeams()->create(['team_id' => $teamB->id, 'goals' => $goalsTeamB]);
    }

    public function test_home_shows_the_standings(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Competitiestand');
    }

    public function test_shows_teams_and_not_players(): void
    {
        $team = Team::factory()->create(['name' => 'FC Breda']);
        Player::factory()->for($team)->create(['name' => 'Piet Speler']);

        $response = $this->get('/');

        $response->assertSee('FC Breda');
        $response->assertDontSee('Piet Speler');
    }

    public function test_winner_is_on_top(): void
    {
        $breda = Team::factory()->create(['name' => 'FC Breda']);
        $tilburg = Team::factory()->create(['name' => 'FC Tilburg']);

        $this->playMatch($tilburg, 2, $breda, 0);

        $response = $this->get('/');

        $response->assertSeeInOrder(['FC Tilburg', 'FC Breda']);
    }

    public function test_unplayed_match_does_not_count(): void
    {
        $breda = Team::factory()->create(['name' => 'FC Breda']);
        $tilburg = Team::factory()->create(['name' => 'FC Tilburg']);

        $this->playMatch($tilburg, null, $breda, null);

        $response = $this->get('/');

        // Niets gespeeld, dus op naam.
        $response->assertSeeInOrder(['FC Breda', 'FC Tilburg']);
    }
}
