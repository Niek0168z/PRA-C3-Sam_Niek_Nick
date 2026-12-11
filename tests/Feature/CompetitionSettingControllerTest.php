<?php

namespace Tests\Feature;

use App\Models\CompetitionSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CompetitionSettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->put(route('competition-settings.update'), ['fields_count' => 12]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseEmpty('competition_settings');
    }

    public function test_forbids_a_user_who_is_not_an_administrator(): void
    {
        $setting = CompetitionSetting::factory()->create(['fields_count' => 30]);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put(route('competition-settings.update'), ['fields_count' => 12]);

        $response->assertForbidden();
        $this->assertSame(30, $setting->fresh()->fields_count);
    }

    public function test_administrator_saves_the_number_of_fields_for_the_first_time(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('competition-settings.update'), ['fields_count' => 12]);

        $response->assertRedirect(route('admin.index'));
        $response->assertSessionHas('status', 'Het aantal velden is opgeslagen.');
        $this->assertDatabaseCount('competition_settings', 1);
        $this->assertDatabaseHas('competition_settings', ['fields_count' => 12]);
    }

    public function test_administrator_changes_the_existing_number_of_fields(): void
    {
        $setting = CompetitionSetting::factory()->create(['fields_count' => 30]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put(route('competition-settings.update'), ['fields_count' => 12]);

        $this->assertDatabaseCount('competition_settings', 1);
        $this->assertSame(12, $setting->fresh()->fields_count);
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function invalidFieldsCounts(): array
    {
        return [
            'empty' => ['', 'Vul het aantal velden in.'],
            'text' => ['abc', 'Het aantal velden moet een heel getal zijn.'],
            'decimal' => ['2.5', 'Het aantal velden moet een heel getal zijn.'],
            'zero' => [0, 'Er moet minimaal 1 veld zijn.'],
            'negative' => [-5, 'Er moet minimaal 1 veld zijn.'],
            'above 1000' => [1001, 'Er kunnen maximaal 1000 velden zijn.'],
        ];
    }

    #[DataProvider('invalidFieldsCounts')]
    public function test_rejects_an_invalid_number_of_fields(mixed $fieldsCount, string $message): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->put(route('competition-settings.update'), ['fields_count' => $fieldsCount]);

        $response->assertSessionHasErrors(['fields_count' => $message]);
        $this->assertDatabaseEmpty('competition_settings');
    }
}
