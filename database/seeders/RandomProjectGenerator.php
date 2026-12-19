<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RandomProjectGenerator extends Seeder
{
    public function run(): void
    {
        $categoryIds   = Category::pluck('id');
        $technologyIds = Technology::pluck('id');

        for ($i = 1; $i <= 25; $i++) {
            $title = fake()->unique()->sentence(3);
            $isFeatured = $i <= 6;

            $project = Project::create([
                'title'             => $title,
                'slug'              => Str::slug($title),
                'short_description' => fake()->sentence(8),
                'description'       => fake()->paragraph(2),
                'category_id'       => $categoryIds->isNotEmpty() ? $categoryIds->random() : null,
                'status'            => $isFeatured ? 'published' : fake()->randomElement(['published', 'draft']),
                'is_featured'       => $isFeatured,
                'project_date'      => fake()->date(),
            ]);

            if ($technologyIds->isNotEmpty()) {
                $project->technologies()->sync(
                    $technologyIds->random(rand(1, min(3, $technologyIds->count())))->all()
                );
            }
        }
    }
}
