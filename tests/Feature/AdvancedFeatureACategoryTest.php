<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdvancedFeatureACategoryTest extends TestCase
{
    use RefreshDatabase;

    protected $organiser;
    protected $publicUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed categories
        $this->seed(\Database\Seeders\CategorySeeder::class);

        // Assert categories exist
        $category = Category::first(); 
        $this->assertNotNull($category, 'No categories found — did you run CategorySeeder?');

        // Create organiser and public user
        $this->organiser = User::factory()->create(['role' => 'organiser']);
        $this->publicUser = User::factory()->create(['role' => 'attendee']);
    }

    /** @test */
    public function organiser_can_add_edit_update_categories_to_event()
    {
        $event = Event::factory()->create(['organiser_id' => $this->organiser->id]);

        $categories = Category::pluck('id')->toArray();

        $payload = [
            'title' => 'Updated Event',
            'description' => 'Updated description',
            'location' => 'Online',
            'event_date' => now()->addDays(10),
            'capacity' => 100,
            'categories' => $categories,
        ];

        $response = $this->actingAs($this->organiser)
                         ->put(route('events.update', $event->id), $payload);

         $response->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Updated Event']);
        foreach ($categories as $categoryId) {
            $this->assertDatabaseHas('category_event', [
                'event_id' => $event->id,
                'category_id' => $categoryId,
            ]);
        }
    }

    /** @test */
    public function categories_are_visible_on_event_details_page()
    {
        $category = Category::first();
        $event = Event::factory()->create(['organiser_id' => $this->organiser->id]);
        $event->categories()->attach($category->id);

        $response = $this->get(route('events.show', $event->id));

        $response->assertStatus(200);
        $response->assertSee($category->name);
    }

    /** @test */
    public function public_can_filter_events_by_category()
    {
        $category = Category::first();

        $event = Event::factory()->create();
        $event->categories()->attach($category->id);

        $response = $this->get('/?category='.$category->id);
        $response->assertStatus(200);
        $response->assertSee($event->title);
    }

    /** @test */
    public function homepage_ajax_category_filtering_works_without_reload()
    {
        $category = Category::first();
        $event = Event::factory()->create();
        $event->categories()->attach($category->id);

        $response = $this->get(route('events.filter', ['category' => $category->id]));
        $response->assertStatus(200);
        $response->assertSee($event->title);

    }
}
