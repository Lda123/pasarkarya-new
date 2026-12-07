<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_flash_notification_is_rendered_once_by_the_shared_layout(): void
    {
        $message = 'Notification test message';

        $response = $this->withSession(['success' => $message])->get('/');

        $response->assertOk()->assertSeeText($message);
        $this->assertSame(1, substr_count($response->getContent(), $message));
    }
}
