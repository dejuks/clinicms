<?php

namespace Database\Seeders;

use App\Models\LabCategory;
use App\Models\LabTest;
use App\Models\Service;
use Illuminate\Database\Seeder;

class LabTestSeeder extends Seeder
{
    public function run(): void
    {
        $this->insertTests(
            'Hematology',
            [
                'CBC',
                'WBC / Differential',
                'ESR',
                'Blood Group',
                'Hemoglobin',
                'Platelet Count'
            ]
        );

        $this->insertTests(
            'Urine Analysis',
            [
                'Chemical',
                'Microscopy',
                'HCG',
                'Protein',
                'Glucose'
            ]
        );

        $this->insertTests(
            'Parasitology / Bacteriology',
            [
                'BF',
                'Stool Exam',
                'AFB',
                'Gram Stain',
                'KOH'
            ]
        );

        $this->insertTests(
            'Chemistry & Serology',
            [
                'RBS / FBS',
                'Creatinine',
                'Uric Acid',
                'HIV',
                'HBSAG',
                'H Pylori',
                'Lipid Profile',
                'Liver Function Test'
            ]
        );
    }

    private function insertTests(
        string $categoryName,
        array $tests
    )
    {
        $category = LabCategory::where(
            'name',
            $categoryName
        )->firstOrFail();

        foreach ($tests as $index => $testName) {

            $service = Service::where(
                'name',
                $testName
            )->firstOrFail();

            LabTest::updateOrCreate(

                [
                    'name' => $testName
                ],

                [

                    'lab_category_id' => $category->id,

                    'service_id' => $service->id,

                    'description' =>
                        $testName.' laboratory examination',

                    'active' => true,

                    'sort_order' => $index + 1
                ]
            );
        }
    }
}
