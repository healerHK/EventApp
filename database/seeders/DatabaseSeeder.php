<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategorySeeder::class); 

        // Create 2 fixed organisers
        $organiser1 = User::create([
            'name' => 'Stark Organiser',
            'username' => 'StarkIronman',
            'email' => 'Stack@eventapp.com',
            'password' => bcrypt('123456789'), 
            'role' => 'organiser',
        ]);

        $organiser2 = User::create([
            'name' => 'Healer Organiser',
            'username' => 'HealerHK',
            'email' => 'Healer@eventapp.com',
            'password' => bcrypt('987654321'), 
            'role' => 'organiser',
        ]);

        //Create 10 random attendees 
        $attendees = User::factory(10)->create([
            'role' => 'attendee',
        ]);

        //Create 15 events
        $eventsForOrganiser1 = Event::factory(7)->create([
            'organiser_id' => $organiser1->id,
        ]);

        $eventsForOrganiser2 = Event::factory(8)->create([
            'organiser_id' => $organiser2->id,
        ]);

        $allEvents = $eventsForOrganiser1->merge($eventsForOrganiser2);

        //Assign random categories to each event 
        $categoryIds = Category::pluck('id')->toArray();
        foreach ($allEvents as $event) {
            // Assign 1-3 random categories to each event
            $randomCategoryIds = collect($categoryIds)->random(rand(1, 3))->toArray();
            $event->categories()->sync($randomCategoryIds);
        }

        //Create bookings for events
        $allEvents->each(function ($event) use ($attendees) {
            $randomAttendees = $attendees->random(rand(1, 4));

            foreach ($randomAttendees as $attendee) {
                Booking::factory()->create([
                    'event_id' => $event->id,
                    'user_id'  => $attendee->id,
                ]);
            }
        });
    }
}
