<?php

namespace Database\Seeders;

use App\Models\MasterDrug;
use Illuminate\Database\Seeder;

class MasterDrugSeeder extends Seeder
{
    public function run(): void
    {
        $drugs = [
            [
                'barcode' => '6291100000011',
                'scientific_name' => 'Paracetamol',
                'trade_name' => 'Acamol 500mg',
                'dosage_form' => 'Tablets',
                'strength' => '500mg',
                'manufacturer' => 'Teva',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000028',
                'scientific_name' => 'Amoxicillin + Clavulanic Acid',
                'trade_name' => 'Augmentin 1g',
                'dosage_form' => 'Tablets',
                'strength' => '1000mg',
                'manufacturer' => 'GSK',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000035',
                'scientific_name' => 'Ibuprofen',
                'trade_name' => 'Advil 400mg',
                'dosage_form' => 'Capsules',
                'strength' => '400mg',
                'manufacturer' => 'Haleon',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000042',
                'scientific_name' => 'Azithromycin',
                'trade_name' => 'Zithromax 500mg',
                'dosage_form' => 'Tablets',
                'strength' => '500mg',
                'manufacturer' => 'Pfizer',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000059',
                'scientific_name' => 'Omeprazole',
                'trade_name' => 'Losec 20mg',
                'dosage_form' => 'Capsules',
                'strength' => '20mg',
                'manufacturer' => 'AstraZeneca',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000066',
                'scientific_name' => 'Metformin Hydrochloride',
                'trade_name' => 'Glucophage 850mg',
                'dosage_form' => 'Tablets',
                'strength' => '850mg',
                'manufacturer' => 'Merck',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000073',
                'scientific_name' => 'Salbutamol',
                'trade_name' => 'Ventolin Inhaler',
                'dosage_form' => 'Inhaler',
                'strength' => '100mcg',
                'manufacturer' => 'GSK',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000080',
                'scientific_name' => 'Ciprofloxacin',
                'trade_name' => 'Ciproxin 500mg',
                'dosage_form' => 'Tablets',
                'strength' => '500mg',
                'manufacturer' => 'Bayer',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000097',
                'scientific_name' => 'Loratadine',
                'trade_name' => 'Clarityne 10mg',
                'dosage_form' => 'Tablets',
                'strength' => '10mg',
                'manufacturer' => 'Bayer',
                'is_controlled_substance' => false,
            ],
            [
                'barcode' => '6291100000103',
                'scientific_name' => 'Morphine Sulfate',
                'trade_name' => 'MST Continus 30mg',
                'dosage_form' => 'Controlled Tablets',
                'strength' => '30mg',
                'manufacturer' => 'Mundipharma',
                'is_controlled_substance' => true,
            ],
        ];

        foreach ($drugs as $drug) {
            MasterDrug::updateOrCreate(
                ['barcode' => $drug['barcode']],
                $drug
            );
        }
    }
}
