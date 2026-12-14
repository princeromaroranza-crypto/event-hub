<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $cities = ['Biñan,PH', 'Santa Rosa,PH', 'Calamba,PH', 'Manila,PH', 'Makati,PH'];

        return [
            'user_id' => 1,
            'category_id' => fake()->numberBetween(1, 4),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(3),
            'location' => fake()->randomElement($cities),
            'event_date' => fake()->dateTimeBetween('+2 days', '+2 months'),
            'capacity' => fake()->numberBetween(30, 150),
        ];
    }
}