<?php

namespace App\Exceptions;

use Exception;

class PriceNotFoundException extends Exception
{
    public function render($request)
    {
        return response()->json([
            'error' => 'No applicable price found for the given country, currency, or date.'
        ], 404);
    }
}
