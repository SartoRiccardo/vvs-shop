<?php

namespace Webkul\Poll\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Webkul\Poll\Models\PollOption;

class PollOptionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = PollOption::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'label' => $this->faker->unique()->word,
            'sort_order' => 0,
        ];
    }
}
