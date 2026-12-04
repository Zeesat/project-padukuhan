<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\CitizenReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CitizenReport>
 */
class CitizenReportFactory extends Factory
{
    protected $model = CitizenReport::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category' => 'Infrastruktur & Jalan',
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'location' => 'RT 02 / RW 01 Padukuhan Mancokuto',
            'status' => ReportStatus::Diterima,
            'priority' => ReportPriority::Sedang,
            'assigned_to' => null,
            'rejection_reason' => null,
        ];
    }
}
