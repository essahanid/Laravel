<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\PriceList;

class CheckOverlappingDates implements Rule
{
    public $message;

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $productId = request()->input('product_id'); // Get the product_id from the request
        $startDate = request()->input('start_date');
        $endDate = request()->input('end_date');
    
        // Check if there is an existing PriceList with overlapping dates for the same product
        $overlap = PriceList::where('product_id', $productId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->exists();
    
        // If there is an overlap, set a custom error message and return false for both fields
        if ($overlap) {
            $this->message = 'The date range overlaps with an existing price list for this product.';
            return false;
        }
    
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->message;
    }
}
