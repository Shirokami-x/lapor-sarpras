<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\Resident;
use App\Models\ReportCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'address' => $this->faker->address(),
            'resident_id' => Resident::factory(),
            'report_category_id' => ReportCategory::factory(),
            'is_anonymous' => $this->faker->boolean(20), // 20% chance of being anonymous
        ];
    }
}
