<?php

namespace Tests\Feature;

use App\Actions\GenerateCompetitionSchedule;
use App\Models\Team;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MatchControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_schedule_per_round_with_the_team_that_has_a_bye(): void
    {
        Team::factory()->create(['name' => 'FC Alfa']);
        Team::factory()->create(['name' => 'FC Beta']);
        Team::factory()->create(['name' => 'FC Gamma']);
        (new GenerateCompetitionSchedule)->handle(CarbonImmutable::parse('2026-12-14 19:00'));

        $response = $this->get(route('matches.index'));

        $response->assertOk();
        $response->assertSeeInOrder([
            'Ronde 1', '14-12-2026 19:00', 'FC Beta - FC Gamma', 'Vrij: FC Alfa',
            'Ronde 2', '21-12-2026 19:00', 'FC Alfa - FC Gamma', 'Vrij: FC Beta',
            'Ronde 3', '28-12-2026 19:00', 'FC Alfa - FC Beta', 'Vrij: FC Gamma',
        ]);
    }

    public function test_shows_a_message_when_there_is_no_schedule(): void
    {
        $response = $this->get(route('matches.index'));

        $response->assertOk();
        $response->assertSee('Er is nog geen wedstrijdschema.');
    }

    public function test_escapes_html_in_a_team_name(): void
    {
        Team::factory()->create(['name' => '<script>alert(1)</script>']);
        Team::factory()->create(['name' => 'FC Beta']);
        (new GenerateCompetitionSchedule)->handle(CarbonImmutable::parse('2026-12-14 19:00'));

        $response = $this->get(route('matches.index'));

        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
