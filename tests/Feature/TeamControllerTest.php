<?php

namespace Tests\Feature;

use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TeamControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_opening_the_form(): void
    {
        $response = $this->get(route('teams.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_create_a_team(): void
    {
        $response = $this->post(route('teams.store'), ['name' => 'FC Breda']);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseEmpty('teams');
    }

    public function test_logged_in_user_sees_the_form(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('teams.create'));

        $response->assertOk();
        $response->assertSee('Teamnaam');
    }

    public function test_logged_in_user_creates_a_team_and_becomes_its_coach(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('teams.store'), ['name' => 'FC Breda']);

        $response->assertRedirect(route('teams.index'));
        $response->assertSessionHas('status', 'Je team is aangemaakt.');
        $this->assertDatabaseCount('teams', 1);
        $this->assertDatabaseHas('teams', ['name' => 'FC Breda', 'coach_user_id' => $user->id]);
    }

    public function test_ignores_a_coach_sent_with_the_form(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)->post(route('teams.store'), [
            'name' => 'FC Breda',
            'coach_user_id' => $otherUser->id,
        ]);

        $this->assertDatabaseHas('teams', ['name' => 'FC Breda', 'coach_user_id' => $user->id]);
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function invalidNames(): array
    {
        return [
            'empty' => ['', 'Vul een teamnaam in.'],
            'not text' => [['FC Breda'], 'De teamnaam moet tekst zijn.'],
            'longer than 255 characters' => [str_repeat('a', 256), 'De teamnaam mag maximaal 255 tekens zijn.'],
        ];
    }

    #[DataProvider('invalidNames')]
    public function test_rejects_an_invalid_team_name(mixed $name, string $message): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('teams.store'), ['name' => $name]);

        $response->assertSessionHasErrors(['name' => $message]);
        $this->assertDatabaseEmpty('teams');
    }

    public function test_rejects_a_team_name_that_is_already_in_use(): void
    {
        $user = User::factory()->create();
        Team::factory()->create(['name' => 'FC Breda']);

        $response = $this->actingAs($user)->post(route('teams.store'), ['name' => 'FC Breda']);

        $response->assertSessionHasErrors(['name' => 'Deze teamnaam is al in gebruik.']);
        $this->assertDatabaseCount('teams', 1);
    }

    public function test_rejects_a_second_team_for_the_same_user(): void
    {
        $user = User::factory()->has(Team::factory())->create();

        $response = $this->actingAs($user)->post(route('teams.store'), ['name' => 'FC Nieuw']);

        $response->assertSessionHasErrors(['team' => 'Je hebt al een team.']);
        $this->assertDatabaseCount('teams', 1);
    }

    public function test_user_with_a_team_is_redirected_from_the_form(): void
    {
        $user = User::factory()->has(Team::factory())->create();

        $response = $this->actingAs($user)->get(route('teams.create'));

        $response->assertRedirect(route('teams.index'));
        $response->assertSessionHas('status', 'Je hebt al een team.');
    }

    public function test_guest_sees_teams_with_their_coach(): void
    {
        Team::factory()
            ->for(User::factory()->state(['name' => 'Coach Jansen']), 'coach')
            ->create(['name' => 'FC Breda']);

        $response = $this->get(route('teams.index'));

        $response->assertOk();
        $response->assertSee('FC Breda');
        $response->assertSee('Coach Jansen');
    }

    public function test_shows_the_add_players_link_only_to_the_coach(): void
    {
        $team = Team::factory()->create();
        $otherUser = User::factory()->create();

        $coachResponse = $this->actingAs($team->coach)->get(route('teams.index'));
        $otherResponse = $this->actingAs($otherUser)->get(route('teams.index'));

        $coachResponse->assertSee(route('teams.players.create', $team));
        $otherResponse->assertDontSee(route('teams.players.create', $team));
    }

    public function test_escapes_html_in_a_team_name(): void
    {
        Team::factory()->create(['name' => '<script>alert(1)</script>']);

        $response = $this->get(route('teams.index'));

        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
