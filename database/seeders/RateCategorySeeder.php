<?php

namespace Database\Seeders;

use App\Models\RateCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RateCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RateCategory::firstOrCreate(
            ['name' => 'Residencial Básico'],
            [
                'fixed_amount' => 20000.00,
                'meter_rate' => 1000.00,
                'is_fixed_only' => true,
                'is_active' => true,
            ]
        );

        RateCategory::firstOrCreate(
            ['name' => 'Comercial Básica'],
            [
                'fixed_amount' => 50000.00,
                'meter_rate' => 3000.00,
                'is_fixed_only' => true,
                'is_active' => true,
            ]
        );

        RateCategory::firstOrCreate(
            ['name' => 'Comercial Estandar'],
            [
                'fixed_amount' => 100000.00,
                'meter_rate' => 5000.00,
                'is_fixed_only' => true,
                'is_active' => true,
            ]
        );

        RateCategory::firstOrCreate(
            ['name' => 'Comercial Premium'],
            [
                'fixed_amount' => 200000.00,
                'meter_rate' => 10000.00,
                'is_fixed_only' => true,
                'is_active' => true,
            ]
        );
    }
}
