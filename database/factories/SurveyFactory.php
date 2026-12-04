<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\SurveyResultVisibility;
use App\Enums\SurveyStatus;
use App\Models\Survey;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Survey>
 */
class SurveyFactory extends Factory
{
    protected $model = Survey::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'purpose' => 'Menghimpun masukan warga Padukuhan Mancokuto secara partisipatif.',
            'organizer' => 'Pengurus Padukuhan Mancokuto',
            'status' => SurveyStatus::Active,
            'eligibility_rule' => 'verified_resident',
            'allow_multiple_responses' => false,
            'result_visibility' => SurveyResultVisibility::AggregatePublic,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(14),
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'status' => SurveyStatus::Draft,
            'published_at' => null,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (): array => [
            'status' => SurveyStatus::Scheduled,
            'starts_at' => now()->addDays(3),
            'ends_at' => now()->addDays(15),
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (): array => [
            'status' => SurveyStatus::Closed,
            'starts_at' => now()->subDays(15),
            'ends_at' => now()->subDay(),
        ]);
    }
}
