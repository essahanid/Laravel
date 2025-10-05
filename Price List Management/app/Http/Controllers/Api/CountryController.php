<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\CountryResource;
use App\Models\Country;
use App\Http\Requests\CountryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CountryController extends BaseController
{
 
    /**
     * List all countries with pagination.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request):JsonResponse
    {
        $perPage = $request->per_page ?? 10; // Default 10 items per page
        $countries = Country::paginate($perPage);

        return $this->successResponse('Countries retrieved successfully.', CountryResource::collection($countries)->response()->getData(true));
    }


    /**
     * Retrieve a single country by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id):JsonResponse
    {
        $country = Country::withTrashed()->find($id);

        if (!$country) {
            return $this->errorResponse('Country not found.', null, 404);
        }

        return $this->successResponse('Country retrieved successfully.', new CountryResource($country));
    }

    /**
     * Soft delete a country.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id):JsonResponse
    {
        $country = Country::find($id);

        if (!$country) {
            return $this->errorResponse('Country not found.', null, 404);
        }

        $country->delete();

        return $this->successResponse('Country deleted successfully.');
    }


  
     /**
     * Restore a soft-deleted country.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore($id):JsonResponse
    {
        $country = Country::onlyTrashed()->find($id);

        if (!$country) {
            return $this->errorResponse('Country not found in trash.', null, 404);
        }

        $country->restore();

        return $this->successResponse('Country restored successfully.', new CountryResource($country));
    }


     /**
     * Store a new Country.
     *
     * @param  \App\Http\Requests\CountryRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CountryRequest $request):JsonResponse
    {
        // The request is automatically validated by CountryRequest
        $validated = $request->validated();  // Get the validated data

        // Create the new Country
        $country = Country::create([
            'code' => $validated['code'],
            'name' => $validated['name']
        ]);

        // Return the response with the newly created Country
        return $this->successResponse('Country created successfully.', new CountryResource($country), 201);
    }


     /**
     * Update an existing Country.
     *
     * @param  \App\Http\Requests\CountryRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(CountryRequest $request, $id):JsonResponse
    {
        $country = Country::find($id);

        if (!$country) {
            return $this->errorResponse('Country not found.', null, 404);
        }

        // The request is automatically validated by CountryRequest
        $validated = $request->validated();

        // Update the Country
        $country->update([
            'code' => $validated['code'],
            'name' => $validated['name']
        ]);

        return $this->successResponse('Country updated successfully.', new CountryResource($country));
    }
}
