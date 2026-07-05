<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;

class AttendeeActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_successfully_register_as_an_attendee()
    {
        $payload = [
            'name' => 'Attendee One',
            'username' => 'attendeeone',
            'email' => 'attendee@example.test',
            'password' => 'password',
            'password_confirmation' => 'password',
            'agree_policy' => 'on',
        ];

        $response = $this->post('/register', $payload);
        $response->assertRedirect('/');
        $this->assertDatabaseHas('users', [
            'email' => 'attendee@example.test',
            'role' => 'attendee',
        ]);
    }

    public function test_a_registered_attendee_can_log_in_and_log_out()
    {
        $user = User::factory()->create([
            'email' => 'attendee2@example.test',
            'password' => bcrypt('password'),
            'role' => 'attendee',
        ]);

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect('/'); 
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_a_logged_in_attendee_can_book_an_available_upcoming_event()
    {
        $user = User::factory()->create(['role' => 'attendee']);
        $event = Event::factory()->create([
            'event_date' => now()->addDays(4),
            'capacity' => 10,
        ]);

        $this->actingAs($user)
            ->post("/events/{$event->id}/book", [
                'tickets' => 1,
            ])
            ->assertRedirect('/my-bookings'); 

        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);
    }

    public function test_after_booking_an_attendee_can_see_the_event_on_their_bookings_page()
    {
        $user = User::factory()->create(['role' => 'attendee']);
        $event = Event::factory()->create([
            'event_date' => now()->addDays(7),
        ]);

        Booking::factory()->create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'tickets' => 1,
        ]);

        $response = $this->actingAs($user)->get('/my-bookings');
        $response->assertStatus(200);
        $response->assertSeeText($event->title);
    }

    public function test_an_attendee_cannot_book_the_same_event_more_than_once()
    {
        $user = User::factory()->create(['role' => 'attendee']);
        $event = Event::factory()->create([
            'event_date' => now()->addDays(6),
            'capacity' => 5,
        ]);

        // Existing booking
        Booking::factory()->create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'tickets' => 1,
        ]);

        // Attempt second booking
        $response = $this->actingAs($user)->post("/events/{$event->id}/book", [
            'tickets' => 1,
        ]);

        $response->assertSessionHas('error', 'You have already booked this event.');
        $this->assertEquals(1, Booking::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->count());

    }

    public function test_an_attendee_cannot_book_a_full_event()
    {
        $user = User::factory()->create(['role' => 'attendee']);
        $otherUser = User::factory()->create(['role' => 'attendee']);

        $event = Event::factory()->create([
            'event_date' => now()->addDays(2),
            'capacity' => 1,
        ]);

        // Fill event
        Booking::factory()->create([
            'user_id' => $otherUser->id,
            'event_id' => $event->id,
            'tickets' => 1,
        ]);

        $response = $this->actingAs($user)->post("/events/{$event->id}/book", [
            'tickets' => 1,
        ]);

        $response->assertSessionHas('error', 'Event is fully booked.');
        $this->assertDatabaseMissing('bookings', [
            'user_id' => $user->id,
            'event_id' => $event->id,
        ]);
    }

    public function test_an_attendee_cannot_see_edit_or_delete_buttons_on_any_event_page()
    {
        $user = User::factory()->create(['role' => 'attendee']);
        $event = Event::factory()->create();

        $response = $this->actingAs($user)->get("/events/{$event->id}");
        $response->assertStatus(200);
        $response->assertDontSee('Edit');
        $response->assertDontSee('Delete');
    }
}
