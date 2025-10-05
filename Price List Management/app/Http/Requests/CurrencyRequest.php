<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CurrencyRequest extends FormRequest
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
        /*return [
            'code' => 'required|string|max:3|unique:currencies,code',
            'name' => 'required|string',
            'symbol' => 'required|alpha|max:5'
        ];*/

         $rules = [
            'name' => 'required|string',
            'symbol' => 'required|alpha|max:5',
        ];

        // Check if it's a create request or update request based on the method
        if ($this->isMethod('post')) {
            $rules['code'] = 'required|string|max:3|unique:currencies,code';
        } elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['code'] = 'required|string|max:3'; // Can add more update-specific validation if needed
        }

        return $rules;
    }
}
