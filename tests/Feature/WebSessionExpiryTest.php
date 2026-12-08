<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class WebSessionExpiryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Run the web CSRF middleware as it runs in a browser session.
        $this->app->instance('env', 'local');
    }

    public function test_stale_logout_form_returns_signed_in_user_to_a_fresh_dashboard(): void
    {
        $user = new User();
        $this->actingAs($user)
            ->withSession(['_token' => str_repeat('a', 40)])
            ->post(route('logout'), ['_token' => str_repeat('b', 40)])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('logout');

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'), ['_token' => str_repeat('a', 40)])
            ->assertRedirect(route('tracking.home'));

        $this->assertGuest();
    }

    public function test_logout_after_session_ends_returns_to_login(): void
    {
        $this->post(route('logout'), ['_token' => str_repeat('b', 40)])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('logout');

        $this->assertGuest();
    }

    public function test_another_form_with_an_invalid_token_still_returns_419(): void
    {
        $this->post(route('login.post'), ['_token' => str_repeat('b', 40)])
            ->assertStatus(419);
    }

    /**
     * @dataProvider demoForms
     */
    public function test_stale_demo_form_redirects_to_a_fresh_form(string $submitRoute, string $formRoute, array $parameters = []): void
    {
        $this->actingAs(new User())
            ->post(route($submitRoute, $parameters), ['_token' => str_repeat('b', 40), 'name' => 'Draft carrier'])
            ->assertRedirect(route($formRoute))
            ->assertSessionHasErrors('expired_form')
            ->assertSessionMissing('_old_input');
    }

    public function test_demo_form_submission_after_session_ends_returns_to_login(): void
    {
        $this->post(route('dashboard.carriers.store'), ['_token' => str_repeat('b', 40)])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('expired_form');
    }

    public function demoForms(): array
    {
        return [
            'carrier' => ['dashboard.carriers.store', 'dashboard.carriers'],
            'location' => ['dashboard.locations.store', 'dashboard.locations'],
            'booking' => ['dashboard.shipments.store', 'dashboard.shipments.create'],
            'tracking' => ['dashboard.shipments.tracking', 'dashboard.shipments', ['id' => 1]],
            'report exception' => ['dashboard.shipments.exceptions', 'dashboard.shipments', ['id' => 1]],
            'resolve exception' => ['dashboard.exceptions.resolve', 'dashboard.shipments', ['id' => 1]],
            'notification' => ['dashboard.notifications.read', 'dashboard.notifications', ['id' => 1]],
        ];
    }
}
