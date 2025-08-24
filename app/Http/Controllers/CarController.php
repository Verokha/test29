<?php

namespace App\Http\Controllers;

use App\Http\Requests\CarStoreRequest;
use App\Http\Requests\CarUpdateRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CarController
{
    public function index(Request $request)
    {
        $cars = $request
            ->user()
            ->cars()
            ->with(['brand', 'model'])
            ->get();

        return response()->json(CarResource::collection($cars));
    }

    public function store(CarStoreRequest $request)
    {

        $request->user()->cars()->create($request->toArray());

        return response()->json([
            'success' => true,
        ], 201);
    }

    public function show(Request $request, Car $car)
    {
        $this->authorize($request, $car, 'view');

        return response()->json(new CarResource($car->load(['brand', 'model'])));
    }

    public function update(CarUpdateRequest $request, Car $car)
    {
        $this->authorize($request, $car, 'update');
        $car->update($request->toArray());

        return response()->json(new CarResource($car));
    }

    public function destroy(Request $request, Car $car)
    {
        $this->authorize($request, $car, 'delete');
        $car->delete();

        return response()->json([
            'success' => true,
        ], 200);
    }

    private function authorize(Request $request, Car $car, string $action): void
    {
        if ($request->user()->cannot($action, $car)) {
            throw new HttpException(403, 'Доступ запрещен');
        }
    }
}
