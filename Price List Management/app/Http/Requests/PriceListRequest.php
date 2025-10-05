<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CheckOverlappingDates;
class PriceListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Modify this to apply authorization logic if needed
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id', // Validates that the product exists
            'country_code' => 'nullable|exists:countries,code|max:3', // Ensures country code exists in the countries table (optional)
            'currency_code' => 'nullable|exists:currencies,code|max:3', // Ensures currency code exists in the currencies table (optional)
            'price' => 'required|numeric|min:0', // Ensures price is a numeric value and greater than or equal to 0
            //'start_date' => 'nullable|date|before_or_equal:end_date|checkOverlappingDates', // Ensures start date is before or equal to the end date
            'start_date' => ['nullable', 'date', 'before_or_equal:end_date', new CheckOverlappingDates],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date', new CheckOverlappingDates],
            //'end_date' => 'nullable|date|after_or_equal:start_date', // Ensures end date is after or equal to the start date
            'priority' => 'nullable|integer|min:0', // Ensures priority is an integer and greater than or equal to 0
        ];
    }

    /**
     * Get custom attributes for validation errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'product_id' => 'Product',
            'country_code' => 'Country Code',
            'currency_code' => 'Currency Code',
            'price' => 'Price',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'priority' => 'Priority',
        ];
    }
}
