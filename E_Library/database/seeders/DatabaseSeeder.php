<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Regular User
        \App\Models\User::create([
            'name' => 'John Doe',
            'email' => 'user@user.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Categories
        $categories = ['Fiction', 'Science', 'Technology', 'History'];
        foreach ($categories as $cat) {
            \App\Models\Category::create([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat),
                'description' => "Books about $cat",
            ]);
        }

        // Books
        \App\Models\Book::create([
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'category_id' => 3,
            'description' => 'A Handbook of Agile Software Craftsmanship.',
            'pages' => 464,
            'total_copies' => 5,
            'available_copies' => 5,
        ]);
        \App\Models\Book::create([
            'title' => 'The Martian',
            'author' => 'Andy Weir',
            'category_id' => 1,
            'description' => 'A novel about an astronaut stranded on Mars.',
            'pages' => 369,
            'total_copies' => 3,
            'available_copies' => 3,
        ]);
        \App\Models\Book::create([
            'title' => 'A Brief History of Time',
            'author' => 'Stephen Hawking',
            'category_id' => 2,
            'description' => 'A classic book on cosmology.',
            'pages' => 256,
            'total_copies' => 2,
            'available_copies' => 2,
        ]);
    }
}
