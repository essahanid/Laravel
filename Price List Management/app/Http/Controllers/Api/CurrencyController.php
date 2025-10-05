<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CurrencyResource;
use App\Models\Currency;
use App\Http\Requests\CurrencyRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class CurrencyController extends BaseController
{
   
      /**
     * List all currencies with pagination.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request):JsonResponse
    {
        $perPage = $request->per_page ?? 10; // Default to 10 items per page
        $currencies = Currency::paginate($perPage);

        return $this->successResponse('Currencies retrieved successfully.', CurrencyResource::collection($currencies)->response()->getData(true));
    }


  
     /**
     * Retrieve a single currency by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id):JsonResponse
    {
        $currency = Currency::withTrashed()->find($id);

        if (!$currency) {
            return $this->errorResponse('Currency not found.', null, 404);
        }

        return $this->successResponse('Currency retrieved successfully.', new CurrencyResource($currency));
    }

 
      /**
     * Soft delete a currency.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id):JsonResponse
    {
        $currency = Currency::find($id);

        if (!$currency) {
            return $this->errorResponse('Currency not found.', null, 404);
        }

        $currency->delete();

        return $this->successResponse('Currency deleted successfully.');
    }


      /**
     * Restore a soft-deleted currency.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore($id):JsonResponse
    {
        $currency = Currency::onlyTrashed()->find($id);

        if (!$currency) {
            return $this->errorResponse('Currency not found in trash.', null, 404);
        }

        $currency->restore();

        return $this->successResponse('Currency restored successfully.', new CurrencyResource($currency));
    }

  
    /**
     * Store a new currency.
     *
     * @param  \App\Http\Requests\CurrencyRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CurrencyRequest $request):JsonResponse  
    {
        // The request is automatically validated by CurrencyRequest
        $validated = $request->validated();  // Get the validated data

        // Create the new currency
        $currency = Currency::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'symbol' => $validated['symbol'],
        ]);

        // Return the response with the newly created currency
        return $this->successResponse('Currency created successfully.', new CurrencyResource($currency), 201);
    }


     /**
     * Update an existing currency.
     *
     * @param  \App\Http\Requests\CountryRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(CurrencyRequest $request, $id):JsonResponse
    {
        $currency = Currency::findOrFail($id);

        // The request is validated, so you can safely update the currency
        $currency->update($request->validated());

        return $this->successResponse('Currency updated successfully.', new CurrencyResource($currency), 200);
    }
}
