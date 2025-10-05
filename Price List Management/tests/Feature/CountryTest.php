<?php

namespace Tests\Feature;

use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountryTest extends TestCase
{
    use RefreshDatabase;

    // Test for creating a country
    public function test_create_country()
    {
        $country = Country::factory()->create(['code' => 'US', 'name' => 'United States']);

        $this->assertDatabaseHas('countries', [
            'code' => 'US',
            'name' => 'United States'
        ]);
    }

    // Test for retrieving country by code
    public function test_get_country_by_code()
    {
        $country = Country::factory()->create(['code' => 'US', 'name' => 'United States']);

        $retrievedCountry = Country::findByCode('US');
        $this->assertEquals($country->id, $retrievedCountry->id);
    }

    public function test_invalid_country_id()
    {
        $response = $this->getJson('/api/v1/countries/9999');
        $response->assertStatus(404);  // Invalid country ID should return 404
    }
    //Test for Validation (e.g., Required Fields, Invalid Data)
    public function test_invalid_country_creation()
    {
        $response = $this->postJson('/api/v1/countries', [
            'code' => '',  // Missing code
            'name' => 'Invalid Country'
        ]);
        $response->assertStatus(422);  // Expect validation error
    }
    // Soft delete
    public function test_soft_delete_country()
    {
        $country = Country::factory()->create();
        
        $country->delete();  // Soft delete

        // Ensure country is not in normal queries
        $this->assertNull(Country::find($country->id));

        // Ensure country is in trashed queries
        $this->assertNotNull(Country::withTrashed()->find($country->id));
    }

    // Performance test for large data
    public function test_performance_with_large_number_of_countries()
    {
        // Create 1000 countries
        for ($i = 0; $i < 1000; $i++) {
            Country::factory()->create(['code' => 'US' . $i, 'name' => 'Country ' . $i]);
        }

        $startTime = microtime(true);

        // Retrieve countries
        $countries = Country::all();

        $endTime = microtime(true);
        $this->assertLessThan(1, $endTime - $startTime);  // Test should complete in under 1 second
    }

}
