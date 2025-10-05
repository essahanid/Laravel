<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PriceListRequest;
use App\Http\Resources\PriceListResource;
use App\Models\PriceList;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
class PriceListController extends BaseController
{

    /**
     * List all price lists with pagination.
     *
     * @param  \App\Http\Requests\ProductRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request):JsonResponse
    {
        $perPage = $request->per_page ?? 10; // Default to 10 items per page
        $priceLists = PriceList::paginate($perPage);

        return $this->successResponse(
            'Price lists retrieved successfully.',
            PriceListResource::collection($priceLists)->response()->getData(true)
        );
    }


     /**
     * Store a new price list entry.
     *
     * @param  \App\Http\Requests\PriceListRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(PriceListRequest $request):JsonResponse
    {
        $priceList = PriceList::create($request->validated());
        return $this->successResponse('Price list created successfully.', new PriceListResource($priceList), 201);
    }

    /**
     * Show a single price list entry.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id):JsonResponse
    {
        $priceList = PriceList::withTrashed()->find($id);

        if (!$priceList) {
            return $this->errorResponse('Price list not found.', null, 404);
        }

        return $this->successResponse('Price list retrieved successfully.', new PriceListResource($priceList));
    }


     /**
     * Update a price list entry.
     *
     * @param  \App\Http\Requests\CountryRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(PriceListRequest $request, $id):JsonResponse
    {
        $priceList = PriceList::find($id);

        if (!$priceList) {
            return $this->errorResponse('Price list not found.', null, 404);
        }

        $priceList->update($request->validated());

        return $this->successResponse('Price list updated successfully.', new PriceListResource($priceList));
    }


     /**
     * Soft delete a price list.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id):JsonResponse
    {
        $priceList = PriceList::find($id);

        if (!$priceList) {
            return $this->errorResponse('Price list not found.', null, 404);
        }

        $priceList->delete();

        return $this->successResponse('Price list deleted successfully.');
    }


     /**
     * Restore a soft-deleted price list.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore($id):JsonResponse
    {
        $priceList = PriceList::onlyTrashed()->find($id);

        if (!$priceList) {
            return $this->errorResponse('Price list not found in trash.', null, 404);
        }

        $priceList->restore();

        return $this->successResponse('Price list restored successfully.', new PriceListResource($priceList));
    }
}
