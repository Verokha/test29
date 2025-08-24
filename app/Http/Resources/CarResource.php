<?php

namespace App\Http\Resources;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /**
         * @var Car $car
         */
        $car = $this->resource;

        return [
            'id' => $car->id,
            'brand' => [
                'id' => $car->brand->id,
                'value' => $car->brand->name,
            ],
            'model' => [
                'id' => $car->model->id,
                'value' => $car->model->name,
            ],
            'year' => $car->year,
            'mileage' => $car->mileage,
            'color' => $car->color,
        ];
    }
}
