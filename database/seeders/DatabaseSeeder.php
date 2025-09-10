<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Create regular user
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create categories
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Posts about technology and programming',
            ],
            [
                'name' => 'Lifestyle',
                'slug' => 'lifestyle',
                'description' => 'Posts about lifestyle and daily life',
            ],
            [
                'name' => 'Travel',
                'slug' => 'travel',
                'description' => 'Posts about travel experiences',
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create($categoryData);
            
            // Create sample posts for each category
            for ($i = 1; $i <= 3; $i++) {
                Post::create([
                    'title' => "Sample Post {$i} in {$category->name}",
                    'slug' => Str::slug("Sample Post {$i} in {$category->name}"),
                    'body' => "This is a sample post content for category {$category->name}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.",
                    'published_at' => now(),
                    'user_id' => $admin->id,
                    'category_id' => $category->id,
                ]);
            }
        }
    }
}
