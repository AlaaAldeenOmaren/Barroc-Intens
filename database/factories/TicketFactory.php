<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'description' => fake()->text(),
            'type' => fake()->randomElement(["breakdown","periodic_maintenance"]),
            'priority' => fake()->randomElement(["low","normal","high"]),
            'scheduled_at' => fake()->dateTime(),
            'status' => fake()->randomElement(["new","scheduled","completed"]),
        ];
    }
}
