<?php

namespace Tests\Feature;

use App\Models\CompetitionSetting;
use App\Models\GameMatch;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ScheduleControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        Team::factory(4)->create();

        $response = $this->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseEmpty('matches');
    }

    public function test_forbids_a_user_who_is_not_an_administrator(): void
    {
        Team::factory(4)->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertForbidden();
        $this->assertDatabaseEmpty('matches');
    }

    public function test_administrator_creates_a_schedule_with_one_round_per_week(): void
    {
        Team::factory(4)->create();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertRedirect(route('matches.index'));
        $response->assertSessionHas('status', 'Het wedstrijdschema is gemaakt.');
        $this->assertDatabaseCount('matches', 6);
        $this->assertDatabaseCount('match_teams', 12);
        $this->assertDatabaseHas('matches', ['round_number' => 1, 'field_number' => 1, 'scheduled_at' => '2026-12-14 19:00:00', 'status' => 'scheduled']);
        $this->assertDatabaseHas('matches', ['round_number' => 1, 'field_number' => 2, 'scheduled_at' => '2026-12-14 19:00:00']);
        $this->assertDatabaseHas('matches', ['round_number' => 3, 'field_number' => 1, 'scheduled_at' => '2026-12-28 19:00:00']);
    }

    public function test_plays_remaining_matches_one_hour_later_when_there_are_too_few_fields(): void
    {
        CompetitionSetting::factory()->create(['fields_count' => 1]);
        Team::factory(4)->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $this->assertDatabaseMissing('matches', ['field_number' => 2]);
        $this->assertDatabaseHas('matches', ['round_number' => 1, 'field_number' => 1, 'scheduled_at' => '2026-12-14 19:00:00']);
        $this->assertDatabaseHas('matches', ['round_number' => 1, 'field_number' => 1, 'scheduled_at' => '2026-12-14 20:00:00']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidStartDates(): array
    {
        return [
            'empty' => ['', 'Vul de startdatum in.'],
            'not a date' => ['abc', 'De startdatum is geen geldige datum.'],
        ];
    }

    #[DataProvider('invalidStartDates')]
    public function test_rejects_an_invalid_start_date(string $startsAt, string $message): void
    {
        Team::factory(4)->create();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => $startsAt]);

        $response->assertSessionHasErrors(['starts_at' => $message]);
        $this->assertDatabaseEmpty('matches');
    }

    public function test_rejects_a_schedule_with_fewer_than_two_teams(): void
    {
        Team::factory()->create();
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertSessionHasErrors(['schedule' => 'Er zijn minimaal 2 teams nodig.']);
        $this->assertDatabaseEmpty('matches');
    }

    public function test_replaces_the_schedule_when_there_are_no_results_or_bets(): void
    {
        Team::factory(4)->create();
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);
        Team::factory()->create();

        $response = $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseCount('matches', 10);
        $this->assertDatabaseCount('match_teams', 20);
    }

    public function test_refuses_to_replace_the_schedule_when_a_result_exists(): void
    {
        $teams = Team::factory(2)->create();
        $match = GameMatch::factory()->create();
        $match->matchTeams()->create(['team_id' => $teams[0]->id, 'goals' => 2]);
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertSessionHasErrors(['schedule' => 'Er zijn al uitslagen of gokken, het schema kan niet opnieuw worden gemaakt.']);
        $this->assertModelExists($match);
        $this->assertDatabaseCount('matches', 1);
    }

    public function test_refuses_to_replace_the_schedule_when_a_bet_exists(): void
    {
        $teams = Team::factory(2)->create();
        $match = GameMatch::factory()->create();
        $admin = User::factory()->admin()->create();
        DB::table('bets')->insert([
            'user_id' => $admin->id,
            'match_id' => $match->id,
            'team_id' => $teams[0]->id,
            'stake' => 10,
            'status' => 'open',
        ]);

        $response = $this->actingAs($admin)->post(route('schedule.store'), ['starts_at' => '2026-12-14T19:00']);

        $response->assertSessionHasErrors(['schedule' => 'Er zijn al uitslagen of gokken, het schema kan niet opnieuw worden gemaakt.']);
        $this->assertModelExists($match);
        $this->assertDatabaseCount('matches', 1);
    }
}
