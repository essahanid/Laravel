<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\PriceList;
use App\Models\Country;
use App\Models\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Services\PriceService;
class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \DB::statement('PRAGMA foreign_keys = OFF;'); // Disable foreign key enforcement in SQLite
    }

     // Test for Invalid Date Format
     public function test_invalid_date_format()
     {
         $product = Product::factory()->create(['base_price' => 100]);
 
         $priceService = new PriceService();
         $response = $priceService->getApplicablePrice($product, 'US', 'USD', 'invalid-date');
         
         // Assuming fallback to base price if date is invalid
         $this->assertEquals(100, $response);
     }
 
     // Test for NULL start_date or end_date in PriceList
     public function test_price_list_with_null_start_or_end_date()
     {
         $product = Product::factory()->create(['base_price' => 100]);
        
        // Create necessary foreign key references
        
         Country::firstOrCreate(['code' => 'US'], ['name' => 'United States']);
        Currency::firstOrCreate(['code' => 'USD'], ['name' => 'US Dollar', 'symbol' => '$']);

         // PriceList with NULL start_date
         PriceList::factory()->create([
             'product_id' => $product->id,
             'country_code' => 'US',
             'currency_code' => 'USD',
             'price' => 90,
             'start_date' => null,
             'end_date' => '2024-12-31',
            'priority' => 1
        ]);
    
        $priceService = new PriceService();
        $price = $priceService->getApplicablePrice($product, 'US', 'USD', '2024-11-01'); 
      
         $this->assertEquals(90, $price);  // Should return this price
 
         // PriceList with NULL end_date
         PriceList::factory()->create([
             'product_id' => $product->id,
             'country_code' => 'US',
             'currency_code' => 'USD',
             'price' => 85,
             'start_date' => '2025-01-01',
             'end_date' => null,
             'priority' => 1
         ]);
         $price = $priceService->getApplicablePrice($product, 'US', 'USD', '2025-06-01');
         $this->assertEquals(85, $price);  // Should return this price
     }
 
     // Test for Missing Base Price in Product
     public function test_missing_base_price_in_product()
     {
         $product = Product::factory()->create(['base_price' => null]);  // No base price
 
         PriceList::factory()->create([
             'product_id' => $product->id,
             'country_code' => 'US',
             'currency_code' => 'USD',
             'price' => 80,
             'start_date' => '2024-01-01',
             'end_date' => '2024-12-31',
             'priority' => 1
         ]);
 
         $priceService = new PriceService();
         $price = $priceService->getApplicablePrice($product, 'US', 'USD', '2024-06-01');
         $this->assertEquals(80, $price);  // Should fall back to price from PriceList
     }
 
     // Test for PriceList entries with priority = NULL
     public function test_price_list_with_null_priority()
     {
         $product = Product::factory()->create(['base_price' => 100]);
 
         // Price with NULL priority should be treated as low priority (fallback to another one)
         PriceList::factory()->create([
             'product_id' => $product->id,
             'country_code' => 'US',
             'currency_code' => 'USD',
             'price' => 80,
             'start_date' => '2024-01-01',
             'end_date' => '2024-12-31',
             'priority' => null
         ]);
         PriceList::factory()->create([
             'product_id' => $product->id,
             'country_code' => 'US',
             'currency_code' => 'USD',
             'price' => 85,
             'start_date' => '2024-01-01',
             'end_date' => '2024-12-31',
             'priority' => 1
         ]);
 
         $priceService = new PriceService();
         $price = $priceService->getApplicablePrice($product, 'US', 'USD', '2024-06-01');
         $this->assertEquals(85, $price);  // Should return price with priority 1
     }
 
     // Test for Invalid Product or Country IDs in API Requests (404)
     public function test_invalid_product_id()
     {
         $response = $this->getJson('/api/products/9999');
         $response->assertStatus(404);  // Invalid product ID should return 404
     }

    // Test for product creation and price assignment
    public function test_create_product_with_price()
    {
        $product = Product::factory()->create(['base_price' => 100]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'base_price' => 100
        ]);
    }

    // Test for Soft Deletion (Ensuring Soft Deleted Items Don’t Appear)
    public function test_soft_delete_product()
    {
        $product = Product::factory()->create(['base_price' => 100]);

        $product->delete();  // Soft delete

        // Ensure product doesn't appear in normal queries
        $this->assertNull(Product::find($product->id));

        // Ensure product is in trashed query
        $this->assertNotNull(Product::withTrashed()->find($product->id));
    }

    // Test API Validation Failures
    public function test_missing_required_fields_in_product_creation()
    {
        $response = $this->postJson(route('products.store'), []);  // Missing fields
        $response->assertStatus(422);  // Validation failure, should return 422 Unprocessable Entity
    }

    public function test_invalid_payload_in_product_creation()
    {
        $response = $this->postJson(route('products.store'), [
            'name' => 'Test Product',
            'base_price' => 'invalid_price',  // Invalid base price type
        ]);
        $response->assertStatus(422);  // Validation failure for invalid price
    }

 

    // Test behavior with invalid currency
    public function test_invalid_currency()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        
        PriceList::factory()->create([
            'product_id' => $product->id,
            'country_code' => 'US',
            'currency_code' => 'USD',
            'price' => 80,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'priority' => 1
        ]);

        $priceService = new PriceService();
        $price = $priceService->getApplicablePrice($product, 'US', 'XYZ', '2024-06-01');  // Invalid currency code
        $this->assertEquals(100, $price);  // Fallback to base price if currency is invalid
    }

    // Test database normalization and relationships
    public function test_product_has_many_price_lists()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        
        $priceList1 = PriceList::factory()->create(['product_id' => $product->id, 'price' => 80]);
        $priceList2 = PriceList::factory()->create(['product_id' => $product->id, 'price' => 90]);

        $this->assertCount(2, $product->priceLists);  // Ensure relationships are loaded correctly
    }

    

    // Unit test for individual function in PriceService
    public function test_get_applicable_price_function()
    {
        $product = Product::factory()->create(['base_price' => 100]);
        $priceService = new PriceService();
        
        // Directly testing the function
        $price = $priceService->getApplicablePrice($product, 'US', 'USD', '2024-06-01');
        $this->assertIsNumeric($price);  // Assert that price returned is numeric
    }

    // Test performance with a large number of PriceLists
    public function test_performance_with_large_number_of_price_lists()
    {
        $product = Product::factory()->create(['base_price' => 100]);

        // Create 1000 PriceLists for the same product
        for ($i = 0; $i < 1000; $i++) {
            PriceList::factory()->create([
                'product_id' => $product->id,
                'country_code' => 'US',
                'currency_code' => 'USD',
                'price' => rand(50, 150),
                'start_date' => '2024-01-01',
                'end_date' => '2024-12-31',
                'priority' => rand(1, 10)
            ]);
        }

        $priceService = new PriceService();
        $startTime = microtime(true);

        $priceService->getApplicablePrice($product, 'US', 'USD', '2024-06-01');
        
        $endTime = microtime(true);
        $this->assertLessThan(1, $endTime - $startTime);  // Test should complete in under 1 second
    }
}
