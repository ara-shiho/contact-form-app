<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'last_name' => fake()->lastName(),
            'first_name' => fake()->firstName(),
            'gender' => fake()->numberBetween(1, 3),
            'email' => fake()->unique()->email(),
            'tel' => fake()->numerify('0##########'),
            'address' => fake()->address(255),
            'building' => fake()->boolean(60),
            'detail' => fake()->realText(120),
            'category_id' => Category::factory(),
        ];
    }
}
