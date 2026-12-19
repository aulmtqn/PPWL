<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin & User
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => Hash::make('12345'),
                'role' => 'user',
            ]
        );

        // 2. Buat Data Dummy Skills & Technologies (Supaya Dashboard tidak 0)
        $skills = [
            ['name' => 'Web Development', 'level' => 'Intermediate', 'percentage' => 80],
            ['name' => '3D Modeling', 'level' => 'Beginner', 'percentage' => 60],
            ['name' => 'UI/UX Design', 'level' => 'Intermediate', 'percentage' => 70],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        foreach (['Laravel', 'Tailwind CSS', 'Blender'] as $techName) {
            Technology::updateOrCreate(
                ['name' => $techName],
                ['slug' => Str::slug($techName)]
            );
        }

        Experience::updateOrCreate(
            ['title' => 'Pengembang Web Portofolio Praktikum', 'organization' => 'Universitas Gadjah Mada'],
            [
                'period'      => '2025 - Sekarang',
                'description' => 'Membangun aplikasi portofolio Laravel dengan CRUD admin, REST API, rate limiting, caching, dan queue.',
                'sort_order'  => 1,
            ]
        );

        Education::updateOrCreate(
            ['institution' => 'Universitas Gadjah Mada', 'degree' => 'Program Studi Teknologi Rekayasa Perangkat Lunak'],
            [
                'period'      => '2025 - Sekarang',
                'description' => 'Fokus pada pengembangan perangkat lunak, basis data, dan pemrograman web lanjut.',
                'sort_order'  => 1,
            ]
        );

        Education::updateOrCreate(
            ['institution' => 'SMA Negeri 1 Medan', 'degree' => 'Jurusan IPA'],
            [
                'period'      => '2022 - 2025',
                'description' => 'Pendidikan menengah atas jurusan Ilmu Pengetahuan Alam.',
                'sort_order'  => 2,
            ]
        );

        // 3. Panggil Seeder Category dan Project
        $this->call([
            CategorySeeder::class,
            RandomProjectGenerator::class,
        ]);
    }
}