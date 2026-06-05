<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            /*
            |--------------------------------------------------------------------------
            | LABORATORY SERVICES
            |--------------------------------------------------------------------------
            */

            ['CBC','laboratory',250],
            ['WBC / Differential','laboratory',180],
            ['ESR','laboratory',120],
            ['Blood Group','laboratory',150],
            ['Hemoglobin','laboratory',100],
            ['Platelet Count','laboratory',180],

            ['Chemical','laboratory',150],
            ['Microscopy','laboratory',180],
            ['HCG','laboratory',200],
            ['Protein','laboratory',100],
            ['Glucose','laboratory',120],

            ['BF','laboratory',250],
            ['Stool Exam','laboratory',200],
            ['AFB','laboratory',350],
            ['Gram Stain','laboratory',180],
            ['KOH','laboratory',220],

            ['RBS / FBS','laboratory',200],
            ['Creatinine','laboratory',250],
            ['Uric Acid','laboratory',220],
            ['HIV','laboratory',300],
            ['HBSAG','laboratory',350],
            ['H Pylori','laboratory',400],
            ['Lipid Profile','laboratory',500],
            ['Liver Function Test','laboratory',650],

            /*
            |--------------------------------------------------------------------------
            | OPTIONAL OTHER HMS SERVICES
            |--------------------------------------------------------------------------
            */

            ['General Consultation','consultation',300],
            ['Registration Fee','registration',50],
            ['X-Ray','radiology',500]

        ];

        foreach ($services as $service) {

            Service::updateOrCreate(

                [
                    'name' => $service[0]
                ],

                [

                    'category' => $service[1],

                    'price' => $service[2],

                    'is_active' => true,

                    'description' =>
                        $service[0].' service'

                ]
            );
        }
    }
}
