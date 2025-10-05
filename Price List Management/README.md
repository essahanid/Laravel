# Price List Management System

## Description
The Price List Management System is an API-based application built with Laravel. It allows you to manage products and their associated prices. The system retrieves product prices based on the country, currency, and applicable date, ensuring that users get accurate and relevant pricing information. 

Key features:
- Retrieve products and prices filtered by country, currency, and date.
- Handle multiple price lists with priority and validity dates.
- Optimized for performance with database indexing and eager loading.

## Installation

### Step 1: Clone the Repository
Clone the project repository from GitHub.

```bash
git clone https://gitlab.com/essa.anid/ososs-laravel-developer-technical-test
cd ososs-laravel-developer-technical-test
```

### Step 2: Install Dependencies
Install the required dependencies for the backend (PHP) and frontend (JavaScript).

```bash
composer install    # Install PHP dependencies
npm install         # Install JavaScript dependencies
```

### Step 3: Set Up Environment File
Copy the example environment file and configure your database credentials and other necessary configurations.

```bash
cp .env.example .env
php artisan key:generate  # Generate an application key
```

Edit the `.env` file to configure the database and other environment-specific variables.

### Step 4: Run Migrations and Seeders
Set up the database schema and populate initial data using Laravel's migration and seeder functionality.

```bash
php artisan migrate --seed  # Run migrations and seed initial data
```

### Step 5: Start the Server
Run the Laravel development server.

```bash
php artisan serve  # Start the application
```

The application will be accessible at `http://localhost:8000`.

## API Documentation

The API documentation can be found in the project at:
```
docs/api-documentation.md
```

### 1. Get Products

#### Endpoint:
```http
GET /api/products
```

#### Query Parameters:
- `order` (optional): Sorting order. Can be either `lowest-to-highest` or `highest-to-lowest`.
- `country_code`: (Required) The country code (e.g., `US` for United States).
- `currency_code`: (Required) The currency code (e.g., `USD` for US Dollar).
- `date`: (optional) The date in `YYYY-MM-DD` format to fetch applicable price. Defaults to the current date if not provided.

#### Response Example:
```json
{
  "data": [
    {
      "id": 1,
      "name": "Product A",
      "applicable_price": 100
    },
    {
      "id": 2,
      "name": "Product B",
      "applicable_price": 80
    }
  ]
}
```

### 2. Get Single Product

#### Endpoint:
```http
GET /api/products/{id}
```

#### Route Parameters:
- `id`: The ID of the product.

#### Query Parameters:
- `country_code`: (Required) The country code (e.g., `US`).
- `currency_code`: (Required) The currency code (e.g., `USD`).
- `date`: (optional) The date in `YYYY-MM-DD` format.

#### Response Example:
```json
{
  "product": {
    "id": 1,
    "name": "Product A",
    "description": "Detailed description of Product A."
  },
  "price": 100
}
```

## Running Tests

### Running All Tests
You can run the tests using the following Artisan command:

```bash
php artisan test
```

Alternatively, to run tests with PHPUnit:

```bash
vendor/bin/phpunit
```

### Running Specific Tests
To run a specific test case, use:

```bash
php artisan test --filter=YourTestMethodName
```

### Database Testing
The tests are configured to use an **SQLite in-memory database**, ensuring a clean database state for each test run.
Make sure your `.env.testing` file is configured properly with:

```ini
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

To refresh and seed the database before running tests:

```bash
php artisan migrate:fresh --seed --env=testing
```

### Test Case Documentation
Detailed test cases are documented in the `docs` folder:
```
docs/Test_Cases_Documentation.docx
```

## Assumptions and Decisions Made

### Assumptions:
1. **Country and Currency Codes**: The `country_code` and `currency_code` will always be provided in the request. If either is missing, the system will return an error or no data.
2. **Date Handling**: Dates in the API are expected to be in the `YYYY-MM-DD` format. If no date is provided, the current date is used.
3. **Price Fallback**: If no price is found for the product based on the country, currency, or date, the product’s **base price** will be used.

### Design Decisions:
1. **Eloquent ORM**: The application uses **Eloquent ORM** to manage product and price list data. Eloquent allows for a clean and expressive way of querying and working with the database.
2. **Service Class for Price Calculation**: Price calculation logic is moved to the `PriceService` class. This ensures separation of concerns and makes the code more testable and maintainable.
3. **Custom Exceptions**: A custom exception (`PriceNotFoundException`) is thrown when no applicable price is found. This improves error handling and provides clear error messages.
4. **Request Validation**: **Form Requests** (`ProductRequest`) are used for input validation. This ensures that only valid data is passed to the controller.

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
