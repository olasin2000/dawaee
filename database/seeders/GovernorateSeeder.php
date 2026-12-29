<?php

namespace Database\Seeders;

use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GovernorateSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            ['id' => 1, 'code' => 'NORTH', 'name_ar' => 'شمال غزة', 'name_en' => 'North Gaza'],
            ['id' => 2, 'code' => 'GAZA', 'name_ar' => 'غزة', 'name_en' => 'Gaza'],
            ['id' => 3, 'code' => 'MIDDLE', 'name_ar' => 'الوسطى', 'name_en' => 'Middle Area'],
            ['id' => 4, 'code' => 'KHANYOUNIS', 'name_ar' => 'خانيونس', 'name_en' => 'Khan Younis'],
            ['id' => 5, 'code' => 'RAFAH', 'name_ar' => 'رفح', 'name_en' => 'Rafah'],
        ];

        foreach ($governorates as $gov) {
            Governorate::updateOrCreate(
                ['code' => $gov['code']],
                $gov
            );
        }
    }
}