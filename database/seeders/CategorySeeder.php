<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    // Seed the categories table with predefined categories
    
    public function run(): void
    {
        $categories = [
            'Music',
            'Sports',
            'Technology',
            'Education',
            'Health & Wellness',
            'Business & Networking',
            'Art & Culture',
            'Travel & Adventure',
            'Food & Drink',
            'Film & Media',
            'Fashion & Beauty',
            'Charity & Causes',
            'Science',
            'Theatre & Performance',
            'Gaming & Esports',
            'Environment & Nature',
            'Workshops & Training',
            'Startup & Entrepreneurship',
        ];


        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}