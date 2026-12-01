<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Quote;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'quote_id' => Quote::factory(),
            'start_date' => fake()->date(),
            'end_date' => fake()->date(),
        ];
    }
}
