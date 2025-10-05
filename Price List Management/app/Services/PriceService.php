<?php

namespace App\Services;

use App\Models\PriceList;
use Carbon\Carbon;

class PriceService
{
    /**
     * Get the applicable price for a product based on rules.
     */
    public function getApplicablePrice($product, $countryCode = null, $currencyCode = null, $date = null)
{
    // If $date is null, don't filter by date
    if ($date === null) {
        $priceList = PriceList::where('product_id', $product->id)
            ->orderBy('priority', 'asc');
    } else {
        $priceList = PriceList::where('product_id', $product->id)
            ->where(function ($query) use ($date) {
                $query->whereNull('start_date') // Allow NULL start_date
                      ->orWhere('start_date', '<=', $date);
            })
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date') // Allow NULL end_date
                      ->orWhere('end_date', '>=', $date);
            })
            ->orderBy('priority', 'asc');
    }

    // 1️⃣ Exact match (country & currency)
    $exactMatch = (clone $priceList)
        ->where('country_code', $countryCode)
        ->where('currency_code', $currencyCode)
        ->first();
    if ($exactMatch) return $exactMatch->price;

    // 2️⃣ Fallback: Match currency, ignore country
    $noCountryMatch = (clone $priceList)
        ->whereNull('country_code')
        ->where('currency_code', $currencyCode)
        ->first();
    if ($noCountryMatch) return $noCountryMatch->price;

    // 3️⃣ Fallback: Match country, ignore currency
    $noCurrencyMatch = (clone $priceList)
        ->where('country_code', $countryCode)
        ->whereNull('currency_code')
        ->first();
    if ($noCurrencyMatch) return $noCurrencyMatch->price;

    // 4️⃣ Final fallback: No country & no currency (global price)
    $genericPrice = (clone $priceList)
        ->whereNull('country_code')
        ->whereNull('currency_code')
        ->first();
    if ($genericPrice) return $genericPrice->price;

    // 5️⃣ If no price list found, return base product price
    return $product->base_price;
}

}
