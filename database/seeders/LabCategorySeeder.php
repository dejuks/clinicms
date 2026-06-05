<?php

namespace Database\Seeders;

use App\Models\LabCategory;
use Illuminate\Database\Seeder;

class LabCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            [
                'name' => 'Hematology',
                'icon' => '🩸',
                'description' => 'Blood related investigations',
                'sort_order' => 1,
            ],

            [
                'name' => 'Urine Analysis',
                'icon' => '🚰',
                'description' => 'Urinalysis investigations',
                'sort_order' => 2,
            ],

            [
                'name' => 'Parasitology / Bacteriology',
                'icon' => '🦠',
                'description' => 'Microbiology examinations',
                'sort_order' => 3,
            ],

            [
                'name' => 'Chemistry & Serology',
                'icon' => '🧪',
                'description' => 'Chemical and serology tests',
                'sort_order' => 4,
            ]

        ];

        foreach ($categories as $category) {

            LabCategory::updateOrCreate(

                [
                    'name' => $category['name']
                ],

                $category

            );
        }
    }
}
