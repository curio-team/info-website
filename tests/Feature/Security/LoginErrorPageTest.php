<?php

namespace Tests\Feature\Security;

use Curio\SdClient\SdClientController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The OAuth callback forwards the `error` and `error_description` query parameters to the error page.
 * Anyone can craft such a link, so these values must be escaped.
 */
class LoginErrorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_oauth_error_parameters_are_escaped(): void
    {
        $payload = '<script>alert(document.cookie)</script>';
        $state = 'test-state';

        // The callback only forwards the error parameters for a known state, so register one as pending
        $response = $this->withSession([
            SdClientController::PENDING_SESSION_KEY => [$state => 'test-code-verifier'],
        ])->followingRedirects()->get('/sdclient/callback?'.http_build_query([
            'state' => $state,
            'error' => $payload,
            'error_description' => $payload,
        ]));

        $response->assertOk();
        $response->assertDontSee($payload, false);
        $response->assertSee(e($payload), false);
    }
}
