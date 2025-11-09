<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'title' => $this->faker->sentence(5),
            'content' => $this->faker->paragraphs(5, true),
            'thumbnail' => 'https://source.unsplash.com/random/800x400?education',
            'course_id' => $this->faker->numberBetween(1, 10),
            'writer_id' => $this->faker->numberBetween(1, 5),
        ];
    }
}
