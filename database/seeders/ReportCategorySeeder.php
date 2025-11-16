<?php

namespace Database\Seeders;

use App\Models\ReportCategory;
use Illuminate\Database\Seeder;

class ReportCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bencana Alam',
                'description' => 'Laporan terkait bencana alam seperti banjir, tanah longsor, gempa bumi, kebakaran hutan, dll.',
                'image' => null,
            ],
            [
                'name' => 'Lubang di Jalan',
                'description' => 'Laporan terkait kerusakan jalan seperti lubang, retak, atau kondisi jalan yang berbahaya.',
                'image' => null,
            ],
            [
                'name' => 'Kerusakan Fasilitas',
                'description' => 'Laporan terkait kerusakan fasilitas umum seperti lampu jalan, trotoar, taman, dll.',
                'image' => null,
            ],
            [
                'name' => 'Kebersihan Lingkungan',
                'description' => 'Laporan terkait masalah kebersihan seperti sampah menumpuk, saluran air tersumbat, dll.',
                'image' => null,
            ],
            [
                'name' => 'Infrastruktur',
                'description' => 'Laporan terkait masalah infrastruktur seperti jembatan rusak, saluran drainase, dll.',
                'image' => null,
            ],
            [
                'name' => 'Kesehatan dan Keselamatan',
                'description' => 'Laporan terkait masalah kesehatan dan keselamatan seperti pencemaran, bahaya kesehatan, dll.',
                'image' => null,
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Kategori laporan lainnya yang tidak termasuk dalam kategori di atas.',
                'image' => null,
            ],
        ];

        foreach ($categories as $category) {
            ReportCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}