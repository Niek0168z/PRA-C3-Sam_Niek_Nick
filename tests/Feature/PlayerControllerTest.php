<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PlayerControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_opening_the_page(): void
    {
        $team = Team::factory()->create();

        $response = $this->get(route('teams.players.create', $team));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_add_a_player(): void
    {
        $team = Team::factory()->create();

        $response = $this->post(route('teams.players.store', $team), ['name' => 'Jan de Vries']);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseEmpty('players');
    }

    public function test_forbids_another_user_to_open_the_page(): void
    {
        $team = Team::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->get(route('teams.players.create', $team));

        $response->assertForbidden();
    }

    public function test_forbids_another_user_to_add_a_player(): void
    {
        $team = Team::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->post(route('teams.players.store', $team), ['name' => 'Jan de Vries']);

        $response->assertForbidden();
        $this->assertDatabaseEmpty('players');
    }

    public function test_coach_sees_the_players_of_the_team(): void
    {
        $team = Team::factory()->create();
        Player::factory()->for($team)->create(['name' => 'Jan de Vries']);

        $response = $this->actingAs($team->coach)->get(route('teams.players.create', $team));

        $response->assertOk();
        $response->assertSee('Jan de Vries');
        $response->assertSee('Naam speler');
    }

    public function test_coach_adds_a_player_to_the_team(): void
    {
        $team = Team::factory()->create();

        $response = $this->actingAs($team->coach)->post(route('teams.players.store', $team), ['name' => 'Jan de Vries']);

        $response->assertRedirect(route('teams.players.create', $team));
        $response->assertSessionHas('status', 'De speler is toegevoegd.');
        $this->assertDatabaseCount('players', 1);
        $this->assertDatabaseHas('players', ['name' => 'Jan de Vries', 'team_id' => $team->id]);
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function invalidNames(): array
    {
        return [
            'empty' => ['', 'Vul de naam van de speler in.'],
            'not text' => [['Jan de Vries'], 'De naam van de speler moet tekst zijn.'],
            'longer than 255 characters' => [str_repeat('a', 256), 'De naam van de speler mag maximaal 255 tekens zijn.'],
        ];
    }

    #[DataProvider('invalidNames')]
    public function test_rejects_an_invalid_player_name(mixed $name, string $message): void
    {
        $team = Team::factory()->create();

        $response = $this->actingAs($team->coach)->post(route('teams.players.store', $team), ['name' => $name]);

        $response->assertSessionHasErrors(['name' => $message]);
        $this->assertDatabaseEmpty('players');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function namesOfExistingPlayer(): array
    {
        return [
            'same spelling' => ['Jan de Vries'],
            'different case' => ['JAN DE VRIES'],
        ];
    }

    #[DataProvider('namesOfExistingPlayer')]
    public function test_rejects_a_player_who_already_plays_in_another_team(string $name): void
    {
        Player::factory()->create(['name' => 'Jan de Vries']);
        $team = Team::factory()->create();

        $response = $this->actingAs($team->coach)->post(route('teams.players.store', $team), ['name' => $name]);

        $response->assertSessionHasErrors(['name' => 'Deze speler zit al in een team.']);
        $this->assertDatabaseCount('players', 1);
    }

    public function test_escapes_html_in_a_player_name(): void
    {
        $team = Team::factory()->create();
        Player::factory()->for($team)->create(['name' => '<script>alert(1)</script>']);

        $response = $this->actingAs($team->coach)->get(route('teams.players.create', $team));

        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
