<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_switch_to_indonesian_locale()
    {
        $response = $this->get(route('lang.switch', 'id'));

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'id');
    }

    public function test_can_switch_to_english_locale()
    {
        $response = $this->get(route('lang.switch', 'en'));

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
    }

    public function test_invalid_locale_is_ignored()
    {
        $response = $this->withSession(['locale' => 'en'])->get(route('lang.switch', 'fr'));

        $response->assertRedirect();
        $this->assertEquals('en', session('locale'));
    }

    public function test_dashboard_renders_with_indonesian_translations()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'id'])
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dasbor Pantauan Operasional');
        $response->assertSee('Pengiriman Baru');
        $response->assertSee('Dalam Perjalanan');
    }

    public function test_dashboard_renders_with_english_translations()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Operational Visibility Dashboard');
        $response->assertSee('New Shipment');
        $response->assertSee('In Transit');
    }
}
