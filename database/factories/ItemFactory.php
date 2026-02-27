<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'item_code' => strtoupper(
                $this->faker->bothify('??###')
            ),
            'item_name' => $this->faker->word,
            'minimum_price' => $this->faker->numberBetween(100, 1000),
            'maximum_price' => $this->faker->numberBetween(1001, 10000),
        ];
    }
}
