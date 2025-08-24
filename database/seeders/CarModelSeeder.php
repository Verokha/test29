<?php

namespace Database\Seeders;

use App\Models\CarBrand;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class CarModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $models = [
            'Toyota' => ['Camry', 'Corolla', 'RAV4'],
            'Honda' => ['Civic', 'Accord', 'CR-V'],
            'Ford' => ['Focus', 'Mustang', 'Explorer'],
            'BMW' => ['X5', 'X3', 'M3'],
            'Mercedes' => ['C-Class', 'E-Class', 'GLE'],
        ];

        foreach ($models as $brandName => $carModels) {
            $brand = CarBrand::where('name', $brandName)->first();
            foreach ($carModels as $modelName) {
                CarModel::create([
                    'name' => $modelName,
                    'car_brand_id' => $brand->id,
                ]);
            }
        }
    }
}
