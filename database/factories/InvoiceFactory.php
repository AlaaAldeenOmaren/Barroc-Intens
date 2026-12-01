<?php

namespace Database\Factories;

use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'contract_id' => Contract::factory(),
            'amount' => fake()->randomFloat(2, 0, 99999999.99),
            'due_date' => fake()->date(),
            'paid' => fake()->boolean(),
        ];
    }
}
