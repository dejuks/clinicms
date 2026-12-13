<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * "Quick / counter services" - things cashier/reception sell directly
 * at the counter with no patient card and no doctor visit, per the
 * price list from Dr. Mohaba Ibrahim (BP check, wound care, Implanon /
 * Jadelle removal, etc.).
 *
 * Safe to re-run: uses updateOrCreate by name, same as ServiceSeeder.
 * Run on its own with:
 *   php artisan db:seed --class=QuickServiceSeeder
 */
class QuickServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['BP Check', 10],
            ['HCG Test (Counter)', 100],
            ['Obstetric Ultrasound', 500],
            ['Duty Ultrasound', 1000],
            ['Wound Care (Half)', 200],
            ['Wound Care (Full)', 300],
            ['RBS (Outpatient)', 100],
            ['Implanon Removal', 600],
            ['Jadelle Removal', 1200],
            ['Stool Test (Outpatient)', 100],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                [
                    'name' => $service[0],
                ],
                [
                    'category' => 'quick_service',
                    'price' => $service[1],
                    'is_active' => true,
                    'description' => $service[0] . ' - counter service, no registration required',
                ]
            );
        }
    }
}
