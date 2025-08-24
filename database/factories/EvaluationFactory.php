<?php

namespace Database\Factories;

use App\Models\Evaluation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Evaluation>
 */
class EvaluationFactory extends Factory
{

    protected $model = Evaluation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 'company' => $this->faker->unique()->company(),
            'company' => (string) Str::uuid(),
            'comment' => $this->faker->sentence(20),
            'stars' => $this->faker->numberBetween(1, 5),
        ];
    }
}
