<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',  // Name is required, max length of 255 characters
            'base_price' => 'required|numeric|min:0',  // Base price must be a positive number
            'description' => 'nullable|string',  // Description is optional, but if provided, it must be a string
            'country_code' => 'nullable|string|size:2',  // Country code is optional, but if provided, it must be 2 characters
            'currency_code' => 'nullable|string|size:3',  // Currency code is optional, but if provided, it must be 3 characters
            'date' => 'nullable|date',  // Date is optional, but if provided, it must be a valid date
            'order' => 'nullable|in:lowest-to-highest,highest-to-lowest',  // Order is optional, but if provided, it must be one of these two values
        ];
    }
}
