<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'brand_id' => ['sometimes', 'exists:car_brands,id'],
            'car_model_id' => ['sometimes', 'exists:car_models,id'],
            'year' => ['nullable', 'integer'],
            'mileage' => ['nullable', 'integer'],
            'color' => ['nullable', 'string'],
        ];
    }
}
