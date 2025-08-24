<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarStoreRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'car_brand_id' => ['required', 'exists:car_brands,id'],
            'car_model_id' => ['required', 'exists:car_models,id'],
            'year' => ['nullable', 'integer'],
            'mileage' => ['nullable', 'integer'],
            'color' => ['nullable', 'string'],
        ];
    }
}
