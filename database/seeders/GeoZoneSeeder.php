<?php

namespace Database\Seeders;

use App\Models\GeoZone;
use App\Models\Governorate;
use Illuminate\Database\Seeder;

class GeoZoneSeeder extends Seeder
{
    public function run(): void
    {
        $govMap = Governorate::pluck('id', 'code');

        $zones = [
            ['code' => 'NORTH', 'name_ar' => 'جباليا البلد', 'is_delivery_accessible' => true],
            ['code' => 'NORTH', 'name_ar' => 'بيت حانون', 'is_delivery_accessible' => false],
            ['code' => 'GAZA', 'name_ar' => 'الرمال', 'is_delivery_accessible' => true],
            ['code' => 'GAZA', 'name_ar' => 'النصر والشيخ رضوان', 'is_delivery_accessible' => true],
            ['code' => 'MIDDLE', 'name_ar' => 'النصيرات', 'is_delivery_accessible' => true],
            ['code' => 'MIDDLE', 'name_ar' => 'دير البلح', 'is_delivery_accessible' => true],
            ['code' => 'MIDDLE', 'name_ar' => 'الزوايدة', 'is_delivery_accessible' => true],
            ['code' => 'KHANYOUNIS', 'name_ar' => 'خانيونس البلد', 'is_delivery_accessible' => true],
            ['code' => 'KHANYOUNIS', 'name_ar' => 'القرارة', 'is_delivery_accessible' => true],
            ['code' => 'RAFAH', 'name_ar' => 'رفح البلد', 'is_delivery_accessible' => false],
        ];

        foreach ($zones as $zone) {
            $govId = $govMap[$zone['code']] ?? null;
            if (! $govId) {
                continue;
            }

            GeoZone::updateOrCreate(
                ['governorate_id' => $govId, 'name_ar' => $zone['name_ar']],
                ['is_delivery_accessible' => $zone['is_delivery_accessible']]
            );
        }
    }
}
