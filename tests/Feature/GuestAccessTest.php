<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Event;
use App\Models\User;

class GuestAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_view_the_paginated_list_of_upcoming_events()
    {
        // Create more events than a single page to exercise pagination
        Event::factory()->count(25)->create([
            'event_date' => now()->addDays(5), // upcoming
        ]);

        $response = $this->get('/events'); // adjust if your route differs
        $response->assertStatus(200);
        // Expect at least one event title to appear in the HTML
        $firstEvent = Event::first();
        $response->assertSeeText($firstEvent->title);
        // If your index uses pagination links:
        $response->assertSee('pagination', false); // non-strict: looks for string 'pagination'
    }

    public function test_a_guest_can_view_a_specific_event_details_page()
    {
        $event = Event::factory()->create([
            'event_date' => now()->addDays(3),
            'capacity' => 50,
        ]);

        $response = $this->get("/events/{$event->id}");
        $response->assertStatus(200);
        $response->assertSeeText($event->title);
        $response->assertSeeText($event->description);
    }

    public function test_a_guest_is_redirected_when_accessing_protected_routes()
    {
        
        $protectedUrls = [
            '/my-bookings',           
            '/events/create',       
            '/dashboard'
        ];

        foreach ($protectedUrls as $url) {
            $response = $this->get($url);
            $response->assertRedirect('/login'); // default Laravel login path
        }
    }

    public function test_a_guest_cannot_see_action_buttons_on_event_details_page()
    {
        $event = Event::factory()->create([
            'event_date' => now()->addDays(5),
        ]);

        $response = $this->get("/events/{$event->id}");
        $response->assertStatus(200);
        $response->assertDontSee('Edit');   // Edit button
        $response->assertDontSee('Delete'); // Delete button
    }
}
