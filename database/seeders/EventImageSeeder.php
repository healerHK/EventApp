<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventImageSeeder extends Seeder
{
    public function run(): void
    {
        // Define 15 image file paths
        
        $imageFiles = [
            'events/event1.jpg',
            'events/event2.jpg',
            'events/event3.jpg',
            'events/event4.jpg',
            'events/event5.jpg',
            'events/event6.jpg',
            'events/event7.jpg',
            'events/event8.jpg',
            'events/event9.jpg',
            'events/event10.jpg',
            'events/event11.jpg',
            'events/event12.jpg',
            'events/event13.jpg',
            'events/event14.jpg',
            'events/event15.jpg',
        ];

        // Get first 15 events only

        $events = Event::take(count($imageFiles))->get();

        foreach ($events as $i => $event) {
            $event->update([
                'image' => $imageFiles[$i]  
            ]);
        }
    }
}
