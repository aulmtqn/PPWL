<?php

namespace Database\Seeders;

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

        // 3. Panggil Seeder Category dan Project
        $this->call([
            CategorySeeder::class,
            RandomProjectGenerator::class,
        ]);
    }
}