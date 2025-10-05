<?php

// app/Providers/ValidationServiceProvider.php

namespace App\Providers;

use App\Models\PriceList;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class ValidationServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Validator::extend('checkOverlappingDates', function ($attribute, $value, $parameters, $validator) {
            $productId = request()->input('product_id'); // Get the product_id from the request
            $startDate = request()->input('start_date');
            $endDate = request()->input('end_date');

            // Check if there is an existing PriceList with overlapping dates for the same product
            $overlap = PriceList::where('product_id', $productId)
                ->where(function ($query) use ($startDate, $endDate) {
                    // Check if the start date or end date is overlapping
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($query) use ($startDate, $endDate) {
                        $query->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
                })
                ->exists();

            // Return false if there is an overlap, meaning the validation fails
            return !$overlap;
        });
    }
}

