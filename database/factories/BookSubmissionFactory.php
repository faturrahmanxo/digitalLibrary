<?php

namespace Database\Factories;

use App\Models\BookSubmission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookSubmissionFactory extends Factory
{
    protected $model = BookSubmission::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => BookSubmission::TYPE_REQUEST,
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'category' => fake()->word(),
            'isbn' => fake()->isbn13(),
            'notes' => fake()->paragraph(),
            'status' => BookSubmission::STATUS_PENDING,
        ];
    }
}
