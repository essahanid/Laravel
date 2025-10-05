<?php

namespace Tests\Feature;

use App\Models\PriceList;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PriceListTest extends TestCase
{
    use RefreshDatabase;

    // Test database constraint violations (foreign key constraints)
    public function test_foreign_key_violation()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);
        $this->expectExceptionMessage("FOREIGN KEY constraint failed");

        // Try to insert PriceList with a non-existent product_id
        PriceList::factory()->create([
            'product_id' => 9999,  // Non-existent product
            'country_code' => 'US',
            'currency_code' => 'USD',
            'price' => 80,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'priority' => 1
        ]);
    }

    // Test PriceList database relations
    public function test_price_list_belongs_to_product()
    {
        $product = Product::factory()->create();
        $priceList = PriceList::factory()->create(['product_id' => $product->id]);

        $this->assertEquals($product->id, $priceList->product->id);
        $this->assertInstanceOf(Product::class, $priceList->product);  // Ensure the relationship is an instance of Product
    }

    // Test PriceList creation and relationship with product
    public function test_create_price_list_with_product()
    {
        $product = Product::factory()->create(['base_price' => 100]);

        $priceList = PriceList::factory()->create(['product_id' => $product->id, 'price' => 80]);

        // Assert that the PriceList is saved in the database
        $this->assertDatabaseHas('price_lists', [
            'product_id' => $product->id,
            'price' => $priceList->price,
            'start_date' => $priceList->start_date,
            'end_date' => $priceList->end_date,
        ]);
    }

    // Edge Case: Test for missing price list (PriceList does not exist for a given product)
    public function test_missing_price_list()
    {
        $product = Product::factory()->create();

        // Assert that no price list exists for the newly created product
        $this->assertDatabaseMissing('price_lists', [
            'product_id' => $product->id,
        ]);
    }

    // Edge Case: Test overlapping date ranges for PriceList
    public function test_overlapping_date_ranges()
    {

        $product = Product::factory()->create();

        // Create the first price list with a date range
        PriceList::factory()->create([
            'product_id' => $product->id,
            'price' => 100,
            'start_date' => '2024-01-01',
            'end_date' => '2024-06-30',
        ]);

        // Try creating an overlapping price list (same product, overlapping date range)
        $response = $this->postJson(route("price-lists.store"), [
            'product_id' => $product->id,
            'price' => 110,
            'start_date' => '2024-05-01',  // Overlapping start date
            'end_date' => '2024-12-31',    // Overlapping end date
        ]);

        // Assert that the response contains the custom error message
        $response->assertStatus(422);  // Unprocessable Entity (validation error)

        // Check for specific validation errors for each field
        $response->assertJsonValidationErrors('start_date'); // Assert 'start_date' has a validation error
        $response->assertJsonValidationErrors('end_date');   // Assert 'end_date' has a validation error

        // Optionally, you can assert that the message returned is correct for each field
        $response->assertJsonFragment([
            'start_date' => ['The date range overlaps with an existing price list for this product.'],
        ]);

        $response->assertJsonFragment([
            'end_date' => ['The date range overlaps with an existing price list for this product.'],
        ]);
    }

    // Edge Case: Test price list with invalid date range (end date before start date)
    public function test_invalid_date_range()
    {
        $product = Product::factory()->create();

        // Send POST request with invalid date range
        $response = $this->postJson(route('price-lists.store'), [
            'product_id' => $product->id,
            'price' => 80,
            'start_date' => '2024-12-01',
            'end_date' => '2024-01-01',  // Invalid date range (end date is before start date)
        ]);

        // Assert that the session contains validation errors for both 'start_date' and 'end_date'
        $response->assertJsonValidationErrors(['start_date', 'end_date']);

    }

}
