<?php

namespace Tests\Feature;

use App\Models\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrencyTest extends TestCase
{
    use RefreshDatabase;

    // Test for creating a currency with symbol
    public function test_create_currency_with_symbol()
    {
        $currency = Currency::factory()->create([
            'code' => 'USD', 
            'name' => 'US Dollar',
            'symbol' => '$'
        ]);

        $this->assertDatabaseHas('currencies', [
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$'
        ]);
    }

    // Test for retrieving currency by code and including symbol
    public function test_get_currency_by_code_with_symbol()
    {
        $currency = Currency::factory()->create([
            'code' => 'USD', 
            'name' => 'US Dollar',
            'symbol' => '$'
        ]);

        $retrievedCurrency = Currency::where('code','USD')->first();
        $this->assertEquals($currency->id, $retrievedCurrency->id);
        $this->assertEquals('$', $retrievedCurrency->symbol);  // Ensure the symbol is correctly retrieved
    }

    // Test for creating currency with invalid data (missing code)
    public function test_invalid_currency_creation_missing_code()
    {
        $response = $this->postJson('/api/v1/currencies', [
            'name' => 'Euro',
            'symbol' => '€'
        ]);

        $response->assertStatus(422);  // Validation error
        $response->assertJsonValidationErrors(['code']);  // Ensure code is required
    }

    // Test for creating currency with invalid data (missing name)
    public function test_invalid_currency_creation_missing_name()
    {
        $response = $this->postJson(route('currencies.store'), [
            'code' => 'EUR',
            'symbol' => '€'
        ]);

        $response->assertStatus(422);  // Validation error
        $response->assertJsonValidationErrors(['name']);  // Ensure name is required
    }

    // Test for retrieving currency by invalid code (non-existent)
    public function test_get_currency_by_invalid_code()
    {
        $response = $this->getJson('/api/v1/currencies/9999');
        $response->assertStatus(404);  // Currency should not exist
    }

    // Test for soft deleting a currency
    public function test_soft_delete_currency()
    {
        $currency = Currency::factory()->create([
            'code' => 'USD', 
            'name' => 'US Dollar',
            'symbol' => '$'
        ]);

        $currency->delete();  // Soft delete

        // Ensure currency is not in normal queries
        $this->assertNull(Currency::find($currency->id));

        // Ensure currency is in trashed queries
        $this->assertNotNull(Currency::withTrashed()->find($currency->id));
    }

    // Test for updating a currency symbol
    public function test_update_currency_symbol()
    {
        $currency = Currency::factory()->create([
            'code' => 'USF', 
            'name' => 'USF Dollar',
            'symbol' => 'UfG'
        ]);

        $response = $this->patchJson(route('currencies.update', ['id' => $currency->id]), [
            'code' => 'USF',
            'name' => 'Updated USF Dollar',
            'symbol' => 'UFF'
        ]);

        $response->assertStatus(200);  // Successfully updated
        $this->assertDatabaseHas('currencies', [
            'code' => 'USF',
            'name' => 'Updated USF Dollar',
            'symbol' => 'UFF'
        ]);
    }

    // Test for listing all currencies with symbols
    public function test_list_currencies_with_symbols()
    {
        Currency::factory()->create([
            'code' => 'USD', 
            'name' => 'US Dollar',
            'symbol' => '$'
        ]);
        Currency::factory()->create([
            'code' => 'EUR', 
            'name' => 'Euro',
            'symbol' => '€'
        ]);

        $response = $this->getJson(route('currencies.index'));

        $response->assertStatus(200);
        $response->assertJsonFragment(['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$']);
        $response->assertJsonFragment(['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€']);
    }

    // Test for creating currency with invalid symbol
    public function test_invalid_currency_creation_invalid_symbol()
    {
        $response = $this->postJson(route('currencies.store'), [
            'code' => 'GBP',
            'name' => 'British Pound',
            'symbol' => 'GBP$'  // Invalid symbol format, assuming GBP$ is not a valid symbol
        ]);

        $response->assertStatus(422);  // Validation error for invalid symbol
        $response->assertJsonValidationErrors(['symbol']);  // Ensure symbol is valid
    }
}
