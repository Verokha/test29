<?php

namespace App\Http\Controllers;

use App\Http\Resources\CarBrandResource;
use App\Models\CarBrand;

class CarBrandController
{
    public function index()
    {
        return response()->json(CarBrandResource::collection(CarBrand::all()));
    }
}
