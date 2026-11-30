<?php

namespace Webkul\Poll\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Webkul\Poll\Models\Poll;

class PollFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Poll::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'question' => $this->faker->sentence.'?',
            'slug' => Str::slug($this->faker->unique()->words(3, true)),
            'status' => 1,
        ];
    }
}
