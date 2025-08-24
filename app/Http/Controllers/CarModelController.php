<?php

namespace App\Http\Controllers;

use App\Http\Resources\CarModelResource;
use App\Models\CarBrand;

class CarModelController
{
    public function index(CarBrand $brand)
    {
        return response()->json(CarModelResource::collection($brand->models));
    }
}
