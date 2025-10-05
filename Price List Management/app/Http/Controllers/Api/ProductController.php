<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\PriceService;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends BaseController
{
    protected $priceService;

    public function __construct(PriceService $priceService)
    {
        $this->priceService = $priceService;
    }

     /**
     * List all products with their applicable price.
     *
     * @param  \App\Http\Requests\ProductRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(ProductRequest $request)
    {
        $order = $request->order;
        $countryCode = $request->country_code;
        $currencyCode = $request->currency_code;
        $date = $request->date ?? now()->toDateString();
        $perPage = $request->per_page ?? 10; // Default to 10 items per page

        // Fetch paginated products
        $productsQuery = Product::with('priceLists');

        // If soft-deleted records should be included
        // $productsQuery->withTrashed();

        $paginatedProducts = $productsQuery->paginate($perPage);

        // Attach applicable price to each product
        $paginatedProducts->getCollection()->transform(function ($product) use ($countryCode, $currencyCode, $date) {
            $product->applicable_price = $this->priceService->getApplicablePrice($product, $countryCode, $currencyCode, $date);
            return $product;
        });

        // Sorting after applying applicable price
        if ($order === 'lowest-to-highest') {
            $paginatedProducts = $paginatedProducts->setCollection($paginatedProducts->getCollection()->sortBy('applicable_price')->values());
        } elseif ($order === 'highest-to-lowest') {
            $paginatedProducts = $paginatedProducts->setCollection($paginatedProducts->getCollection()->sortByDesc('applicable_price')->values());
        }

        return $this->successResponse('Products retrieved successfully.', ProductResource::collection($paginatedProducts));
        }


     /**
     * Retrieve a single product with its applicable price.
     *
     * @param  \App\Http\Requests\ProductRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(ProductRequest $request, $id): JsonResponse
    {
        $product = Product::withTrashed()->find($id);

        if (!$product) {
            return $this->errorResponse('Product not found.', null, 404);
        }

        $applicablePrice = $this->priceService->getApplicablePrice(
            $product,
            $request->country_code,
            $request->currency_code,
            $request->date ?? now()->toDateString()
        );

        return $this->successResponse('Product retrieved successfully.', [
            'product' => new ProductResource($product),
            'price' => $applicablePrice
        ]);
    }

   /**
     * Soft delete a product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->errorResponse('Product not found.', null, 404);
        }

        $product->delete();

        return $this->successResponse('Product deleted successfully.');
    }

    /**
     * Restore a soft-deleted product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore($id): JsonResponse
    {
        $product = Product::onlyTrashed()->find($id);

        if (!$product) {
            return $this->errorResponse('Product not found in trash.', null, 404);
        }

        $product->restore();

        return $this->successResponse('Product restored successfully.');
    }

    /**
     * Store a newly created product in the database.
     *
     * @param  \App\Http\Requests\ProductRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ProductRequest $request): JsonResponse
    {
        // Validate incoming data through ProductRequest
        $validated = $request->validated();

        // Create a new product using validated data
        $product = Product::create([
            'name' => $validated['name'],
            'base_price' => $validated['base_price'],
            'description' => $validated['description'] ?? null,  // If description is null, it'll be stored as null
            'country_code' => $validated['country_code'] ?? null,  // Optional
            'currency_code' => $validated['currency_code'] ?? null,  // Optional
            'date' => $validated['date'] ?? null,  // Optional
            'order' => $validated['order'] ?? 'lowest-to-highest',  // Default sorting order
        ]);

        // Return the newly created product with status 201 (created)
      
        return $this->successResponse('Product created successfully.', new ProductResource($product), 201);
    }
}

