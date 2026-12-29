<?php

namespace Database\Seeders;

use App\Enums\CurrencyCode;
use App\Models\GeoZone;
use App\Models\InventoryBatch;
use App\Models\MasterDrug;
use App\Models\Pharmacy;
use App\Models\PharmacyCreditLimit;
use App\Models\SalesRep;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseInventory;
use Illuminate\Database\Seeder;

class DemoOperationsSeeder extends Seeder
{
    public function run(): void
    {
        $warehouseAdmin = User::where('phone_number', '+970590000002')->first();
        $pharmacyUser = User::where('phone_number', '+970590000003')->first();
        $repUser = User::where('phone_number', '+970590000004')->first();

        $gazaZone = GeoZone::where('name_ar', 'الرمال')->first();
        $khanyounisZone = GeoZone::where('name_ar', 'القرارة')->first();
        $drug = MasterDrug::where('barcode', '6291100000011')->first();

        if (! $warehouseAdmin || ! $pharmacyUser || ! $repUser || ! $gazaZone || ! $drug) {
            return;
        }

        $warehouse = Warehouse::updateOrCreate(
            ['moh_license_no' => 'MOH-GZA-2026-001'],
            [
                'owner_user_id' => $warehouseAdmin->id,
                'governorate_id' => $gazaZone->governorate_id,
                'name' => 'مستودع الأمل الدوائي المركزي',
                'tax_reg_no' => 'TAX-998877',
                'min_order_amount' => 500.00,
                'default_currency' => CurrencyCode::ILS,
            ]
        );

        $pharmacy = Pharmacy::updateOrCreate(
            ['syndicate_license_no' => 'SYN-PH-2026-101'],
            [
                'owner_user_id' => $pharmacyUser->id,
                'geo_zone_id' => $khanyounisZone?->id ?? $gazaZone->id,
                'pharmacy_name' => 'صيدلية الشفاء التخصصية',
                'pharmacist_name' => 'د. أحمد محمود',
                'gps_lat' => 31.3462000,
                'gps_lng' => 34.3529000,
                'address_details' => 'القرارة - الشارع الرئيسي',
            ]
        );

        $rep = SalesRep::updateOrCreate(
            ['user_id' => $repUser->id],
            [
                'warehouse_id' => $warehouse->id,
                'national_id' => '901234567',
                'vehicle_type' => 'Van',
                'is_available' => true,
                'current_cash_custody' => 0.00,
            ]
        );

        $zoneIds = array_values(array_filter([$gazaZone->id, $khanyounisZone?->id]));
        $rep->geoZones()->syncWithoutDetaching($zoneIds);

        PharmacyCreditLimit::updateOrCreate(
            ['warehouse_id' => $warehouse->id, 'pharmacy_id' => $pharmacy->id],
            [
                'credit_limit' => 15000.00,
                'current_debt' => 0.00,
                'currency' => CurrencyCode::ILS,
                'is_credit_active' => true,
            ]
        );

        $inventory = WarehouseInventory::updateOrCreate(
            ['warehouse_id' => $warehouse->id, 'master_drug_id' => $drug->id],
            [
                'unit_price' => 12.50,
                'currency' => CurrencyCode::ILS,
                'bonus_buy_qty' => 10,
                'bonus_free_qty' => 1,
                'is_active' => true,
            ]
        );

        InventoryBatch::updateOrCreate(
            ['inventory_id' => $inventory->id, 'batch_number' => 'BATCH-FEFO-01'],
            [
                'expiry_date' => now()->addDays(75)->toDateString(),
                'available_qty' => 120,
                'reserved_qty' => 0,
                'near_expiry_alert_sent' => false,
            ]
        );

        InventoryBatch::updateOrCreate(
            ['inventory_id' => $inventory->id, 'batch_number' => 'BATCH-FEFO-02'],
            [
                'expiry_date' => now()->addMonths(14)->toDateString(),
                'available_qty' => 300,
                'reserved_qty' => 0,
                'near_expiry_alert_sent' => false,
            ]
        );
    }
}