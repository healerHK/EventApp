<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;

class OrganiserActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_organiser_can_log_in_and_view_their_specific_dashboard()
    {
        $organiser = User::factory()->create([
            'email' => 'organiser@example.test',
            'password' => bcrypt('password'),
            'role' => 'organiser',
        ]);

        $this->post('/login', ['email' => $organiser->email, 'password' => 'password']);
        $this->assertAuthenticatedAs($organiser);

        $response = $this->actingAs($organiser)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSeeText('Organiser Dashboard'); // adjust to your dashboard wording
    }

    public function test_an_organiser_can_successfully_create_an_event_with_valid_data()
    {
        $organiser = User::factory()->create(['role' => 'organiser']);
        $this->seed(\Database\Seeders\CategorySeeder::class);
        $category = \App\Models\Category::first(); 
        $this->assertNotNull($category, 'No categories found — did you run CategorySeeder?');

        $payload = [
            'title' => 'New Event',
            'description' => 'Event description',
            'event_date' => now()->addDays(10)->toDateTimeString(),
            'capacity' => 50,
            'location' => '123 Event St, City',
            'categories' => [$category->id], // required
        ];

        $response = $this->actingAs($organiser)->post(route('events.store'), $payload);

        $response->assertRedirect(route('organiser.dashboard'));

        $this->assertDatabaseHas('events', [
            'title' => 'New Event',
            'description' => 'Event description',
            'location' => '123 Event St, City',
            'capacity' => 50,
            'organiser_id' => $organiser->id,
        ]);
    }

    public function test_an_organiser_receives_validation_errors_for_invalid_event_data()
    {
        $organiser = User::factory()->create(['role' => 'organiser']);

        // missing required fields
        $response = $this->actingAs($organiser)->post('/events', [
            'title' => '', // invalid
            'description' => '',
        ]);

        $response->assertSessionHasErrors();
    }

    public function test_an_organiser_can_successfully_update_an_event_they_own()
    {
        $organiser = User::factory()->create(['role' => 'organiser']);
        $event = Event::factory()->create([
            'organiser_id' => $organiser->id,
            'title' => 'Old Title',
            'location' => 'Old Location',
        ]);

        $response = $this->actingAs($organiser)->put("/events/{$event->id}", [
            'title' => 'Updated Title',
            'location' => 'Updated Location',
            'description' => $event->description,
            'event_date' => $event->event_date,
            'capacity' => $event->capacity,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Title',
            'location' => 'Updated Location',
        ]);
    }

    public function test_an_organiser_cannot_update_an_event_created_by_another_organiser()
    {
        $organiserA = User::factory()->create(['role' => 'organiser']);
        $organiserB = User::factory()->create(['role' => 'organiser']);

        $event = Event::factory()->create([
            'organiser_id' => $organiserA->id,
            'title' => 'A Event',
        ]);

        $response = $this->actingAs($organiserB)->put("/events/{$event->id}", [
            'title' => 'Malicious Update',
        ]);

        // Expect forbidden or redirect with error depending on policy
        $response->assertStatus(403) || $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'A Event',
        ]);
    }

    public function test_an_organiser_can_delete_an_event_they_own_that_has_no_bookings()
    {
        $organiser = User::factory()->create(['role' => 'organiser']);
        $event = Event::factory()->create([
            'organiser_id' => $organiser->id,
        ]);

        $response = $this->actingAs($organiser)->delete("/events/{$event->id}");
        $response->assertRedirect();

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }

    public function test_an_organiser_cannot_delete_an_event_that_has_active_bookings()
    {
        $organiser = User::factory()->create(['role' => 'organiser']);
        $attendee = User::factory()->create(['role' => 'attendee']);

        $event = Event::factory()->create([
            'organiser_id' => $organiser->id,
            'capacity' => 10,
        ]);

        // create an active booking
        Booking::factory()->create([
            'user_id' => $attendee->id,
            'event_id' => $event->id,
            'tickets' => 1,
        ]);

        $response = $this->actingAs($organiser)->delete("/events/{$event->id}");
        $response->assertRedirect(route('organiser.dashboard'));
        $response->assertSessionHas('error', 'Cannot delete an event that has bookings.');
        
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
        ]);
    }
}
