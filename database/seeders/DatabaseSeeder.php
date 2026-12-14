<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Organizer',
            'email' => 'admin@eventhub.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'student@eventhub.test',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        $categories = [
            ['name' => 'Tech & Coding', 'slug' => 'tech-coding'],
            ['name' => 'Sports & Athletics', 'slug' => 'sports-athletics'],
            ['name' => 'Arts & Culture', 'slug' => 'arts-culture'],
            ['name' => 'Academic Seminar', 'slug' => 'academic-seminar'],
        ];
        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $tagIds = collect(['Free Snacks', 'Certificate', 'Outdoor', 'Workshop', 'Open to All'])
            ->map(fn ($name) => Tag::create(['name' => $name])->id);

        Event::factory(12)->create([
            'user_id' => $admin->id,
        ])->each(function ($event) use ($tagIds) {
            $event->tags()->attach($tagIds->random(2));
        });
    }
}