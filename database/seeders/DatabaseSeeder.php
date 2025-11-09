<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Course;
use App\Models\Writer;
use App\Models\Post;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat kategori
        Category::factory(4)->create();

        // Buat penulis
        Writer::factory(5)->create();

        // Buat course per kategori
        Course::factory(10)->create();

        // Buat post/artikel per course dan writer
        Post::factory(15)->create();
    }
}
