<?php

namespace Database\Factories;

use App\Models\ReportCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportCategoryFactory extends Factory
{
    protected $model = ReportCategory::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Jalan Rusak',
                'Lampu Jalan Mati',
                'Sampah Menumpuk',
                'Drainase Tersumbat',
                'Taman Tidak Terawat',
                'Fasilitas Rusak'
            ]),
        ];
    }
}
