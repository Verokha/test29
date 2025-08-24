<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use Illuminate\Database\Seeder;

class CarBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = ['Toyota', 'Honda', 'Ford', 'BMW', 'Mercedes'];

        foreach ($brands as $name) {
            CarBrand::create(['name' => $name]);
        }
    }
}
