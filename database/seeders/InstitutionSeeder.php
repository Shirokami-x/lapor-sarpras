<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Institution;

class InstitutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $institutions = [
            [
                'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Pekerjaan Umum',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Taman Jati No. 1, Gunung Sahari Selatan, Jakarta Pusat',
                'phone' => '021-4204714',
                'email' => 'dpu@jakarta.go.id',
                'website' => 'https://dputr.jakarta.go.id',
                'description' => 'Bertanggung jawab atas infrastruktur jalan, jembatan, drainase, dan penataan ruang di DKI Jakarta',
                'is_active' => true,
            ],
            [
                'name' => 'Dinas Lingkungan Hidup DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Lingkungan Hidup',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Casablanca Kav. 1, Menteng Dalam, Tebet, Jakarta Selatan',
                'phone' => '021-83701455',
                'email' => 'dlh@jakarta.go.id',
                'website' => 'https://dlh.jakarta.go.id',
                'description' => 'Menangani masalah kebersihan, persampahan, pencemaran lingkungan, dan ruang terbuka hijau',
                'is_active' => true,
            ],
            [
                'name' => 'Dinas Kesehatan DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Kesehatan',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Kesehatan No. 10, Petojo Selatan, Gambir, Jakarta Pusat',
                'phone' => '021-3841308',
                'email' => 'dinkes@jakarta.go.id',
                'website' => 'https://dinkes.jakarta.go.id',
                'description' => 'Bertanggung jawab atas pelayanan kesehatan masyarakat, puskesmas, dan rumah sakit daerah',
                'is_active' => true,
            ],
            [
                'name' => 'Dinas Perhubungan DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Perhubungan',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Taman Jati No. 5, Jakarta Pusat',
                'phone' => '021-3504555',
                'email' => 'dishub@jakarta.go.id',
                'website' => 'https://dishub.jakarta.go.id',
                'description' => 'Menangani lalu lintas, transportasi umum, parkir, dan marka jalan',
                'is_active' => true,
            ],
            [
                'name' => 'Satpol PP DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Ketertiban',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Abdul Muis No. 66, Petojo Selatan, Gambir, Jakarta Pusat',
                'phone' => '021-3811026',
                'email' => 'satpolpp@jakarta.go.id',
                'website' => 'https://satpolpp.jakarta.go.id',
                'description' => 'Penegakan peraturan daerah dan ketertiban umum',
                'is_active' => true,
            ],
            [
                'name' => 'Dinas Pendidikan DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Pendidikan',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Gatot Subroto Kav. 40-41, Kuningan Barat, Jakarta Selatan',
                'phone' => '021-5274714',
                'email' => 'disdik@jakarta.go.id',
                'website' => 'https://disdik.jakarta.go.id',
                'description' => 'Bertanggung jawab atas pendidikan dasar, menengah, dan sarana prasarana sekolah',
                'is_active' => true,
            ],
            [
                'name' => 'Dinas Sosial DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Sosial',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Rawa Belong III No. 11, Palmerah, Jakarta Barat',
                'phone' => '021-5483232',
                'email' => 'dinsos@jakarta.go.id',
                'website' => 'https://dinsos.jakarta.go.id',
                'description' => 'Menangani masalah sosial, penanganan gepeng, dan bantuan sosial',
                'is_active' => true,
            ],
            [
                'name' => 'Dinas Perumahan Rakyat dan Kawasan Permukiman DKI Jakarta',
                'type' => 'provinsi',
                'category' => 'Perumahan',
                'province' => 'DKI Jakarta',
                'city' => null,
                'district' => null,
                'address' => 'Jl. Cikini Raya No. 80, Menteng, Jakarta Pusat',
                'phone' => '021-3909876',
                'email' => 'dprkp@jakarta.go.id',
                'website' => 'https://dprkp.jakarta.go.id',
                'description' => 'Menangani perumahan rakyat, rusunawa, dan kawasan permukiman kumuh',
                'is_active' => true,
            ],
            [
                'name' => 'Sudin PU Jakarta Pusat',
                'type' => 'kota',
                'category' => 'Pekerjaan Umum',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'district' => null,
                'address' => 'Jl. Tanah Abang I No. 6, Jakarta Pusat',
                'phone' => '021-3855722',
                'email' => 'sudinpu.jakpus@jakarta.go.id',
                'website' => null,
                'description' => 'Suku Dinas Pekerjaan Umum tingkat kota Jakarta Pusat',
                'is_active' => true,
            ],
            [
                'name' => 'Kelurahan Menteng',
                'type' => 'kecamatan',
                'category' => 'Pemerintahan',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'district' => 'Menteng',
                'address' => 'Jl. HOS Cokroaminoto No. 3, Menteng',
                'phone' => '021-3193888',
                'email' => 'kelurahan.menteng@jakarta.go.id',
                'website' => null,
                'description' => 'Kantor kelurahan untuk wilayah Menteng',
                'is_active' => true,
            ],
        ];

        foreach ($institutions as $institution) {
            Institution::create($institution);
        }
    }
}
