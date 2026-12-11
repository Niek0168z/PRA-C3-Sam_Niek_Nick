<?php

namespace Tests\Feature;

use App\Models\CompetitionSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_forbids_a_user_who_is_not_an_administrator(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.index'));

        $response->assertForbidden();
    }

    public function test_shows_thirty_fields_when_nothing_is_saved_yet(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertOk();
        $response->assertSee('name="fields_count" id="fields_count" min="1" max="1000" value="30"', false);
    }

    public function test_shows_the_saved_number_of_fields(): void
    {
        CompetitionSetting::factory()->create(['fields_count' => 12]);
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertOk();
        $response->assertSee('name="fields_count" id="fields_count" min="1" max="1000" value="12"', false);
    }
}
