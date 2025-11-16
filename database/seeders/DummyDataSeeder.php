<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ReportCategory;
use App\Models\Sarpras;
use App\Models\User;
use App\Models\Report;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Seed Categories
        $categories = [
            ['name' => 'Kerusakan Listrik', 'description' => 'Laporan terkait kerusakan instalasi listrik'],
            ['name' => 'Kerusakan Air', 'description' => 'Laporan terkait kerusakan sistem air'],
            ['name' => 'Kerusakan Gedung', 'description' => 'Laporan terkait kerusakan struktur gedung'],
            ['name' => 'Kebersihan', 'description' => 'Laporan terkait masalah kebersihan'],
            ['name' => 'Keamanan', 'description' => 'Laporan terkait masalah keamanan'],
        ];

        foreach ($categories as $category) {
            ReportCategory::firstOrCreate(['name' => $category['name']], $category);
        }

        // Seed Sarpras
        $sarpras = [
            ['name' => 'Proyektor Ruang A101', 'description' => 'Proyektor untuk ruang kelas A101', 'location' => 'Gedung A Lantai 1', 'condition' => 'baik', 'purchase_date' => '2023-01-15', 'price' => 5000000],
            ['name' => 'AC Ruang B201', 'description' => 'Air Conditioner ruang B201', 'location' => 'Gedung B Lantai 2', 'condition' => 'perlu_perbaikan', 'purchase_date' => '2022-06-10', 'price' => 8000000],
            ['name' => 'Meja Guru Ruang C301', 'description' => 'Meja untuk guru di ruang C301', 'location' => 'Gedung C Lantai 3', 'condition' => 'baik', 'purchase_date' => '2023-03-20', 'price' => 1500000],
            ['name' => 'Kursi Siswa Set 1', 'description' => 'Set kursi untuk siswa kelas 1A', 'location' => 'Gedung A Lantai 1', 'condition' => 'rusak', 'purchase_date' => '2021-08-05', 'price' => 3000000],
            ['name' => 'Papan Tulis Digital', 'description' => 'Smart board untuk presentasi', 'location' => 'Ruang Meeting', 'condition' => 'baik', 'purchase_date' => '2023-09-12', 'price' => 12000000],
        ];

        foreach ($sarpras as $item) {
            Sarpras::firstOrCreate(['name' => $item['name']], $item);
        }

        // Seed sample reports with proper user relationships
        $users = User::all();
        if ($users->count() > 0) {
            $categories = ReportCategory::all();
            
            $sampleReports = [
                ['title' => 'Lampu Ruang Kelas Mati', 'description' => 'Lampu di ruang kelas A101 tidak menyala sejak kemarin', 'address' => 'Gedung A Lantai 1 Ruang 101', 'category' => 'Kerusakan Listrik', 'image' => 'https://picsum.photos/seed/lampuA101/800/600'],
                ['title' => 'Keran Air Bocor', 'description' => 'Keran air di toilet lantai 2 bocor dan tidak bisa ditutup rapat', 'address' => 'Gedung B Lantai 2 Toilet', 'category' => 'Kerusakan Air', 'image' => 'https://picsum.photos/seed/keranair/800/600'],
                ['title' => 'Jendela Kaca Pecah', 'description' => 'Kaca jendela di ruang C301 pecah karena terkena bola', 'address' => 'Gedung C Lantai 3 Ruang 301', 'category' => 'Kerusakan Gedung', 'image' => 'https://picsum.photos/seed/jendelaC301/800/600'],
            ];

            foreach ($sampleReports as $index => $reportData) {
                $user = $users->random();
                $category = $categories->where('name', $reportData['category'])->first();
                if (!$category) {
                    $category = $categories->first();
                }
                
                Report::updateOrCreate([
                    'title' => $reportData['title']
                ], [
                    'code' => 'RPT-' . strtoupper(\Illuminate\Support\Str::random(6)),
                    'resident_id' => $user->id,
                    'report_category_id' => $category->id,
                    'title' => $reportData['title'],
                    'description' => $reportData['description'],
                    'address' => $reportData['address'],
                    'image' => $reportData['image'],
                    'occurred_at' => now()->subDays(rand(1, 30)),
                    'is_anonymous' => false,
                ]);
            }
        }
    }
}
