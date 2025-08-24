<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarBrand;
use App\Models\CarModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CarTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected CarBrand $brand;

    protected CarModel $carModel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user, ['*']);

        $this->brand = CarBrand::factory()->create();
        $this->carModel = CarModel::factory()->create(['car_brand_id' => $this->brand->id]);
    }

    public function test_create_car_for_authenticated_user()
    {
        $response = $this->postJson('/api/cars', [
            'car_brand_id' => $this->brand->id,
            'car_model_id' => $this->carModel->id,
            'year' => 2020,
            'mileage' => 10000,
            'color' => '#FF0000',
        ]);

        $response
            ->assertStatus(201);
    }

    public function test_list_only_user_cars()
    {
        $otherUser = User::factory()->create();
        Car::factory()->for($otherUser)->create([
            'car_brand_id' => $this->brand->id,
            'car_model_id' => $this->carModel->id,
        ]);

        Car::factory()->for($this->user)->create([
            'car_brand_id' => $this->brand->id,
            'car_model_id' => $this->carModel->id,
        ]);

        $response = $this->getJson('/api/cars');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.brand.id', $this->brand->id);
    }

    public function test_forbids_updating_another_user_car()
    {
        $otherUser = User::factory()->create();
        $car = Car::factory()->for($otherUser)->create([
            'car_brand_id' => $this->brand->id,
            'car_model_id' => $this->carModel->id,
        ]);

        $response = $this->patchJson("/api/cars/{$car->id}", [
            'color' => '#FF0000',
        ]);

        $response->assertStatus(403);
    }

    public function test_updating_another_user_car()
    {
        $color = '#FF0000';
        $car = Car::factory()->for($this->user)->create([
            'car_brand_id' => $this->brand->id,
            'car_model_id' => $this->carModel->id,
        ]);

        $response = $this->patchJson("/api/cars/{$car->id}", [
            'color' => $color,
        ]);

        $response->assertStatus(200);
        $this->assertEquals($color, $response->json()['color']);
    }
}
