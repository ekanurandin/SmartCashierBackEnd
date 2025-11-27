# Smart Cashier API

Laravel API for Smart Cashier application.

## Installation

1. Install PHP 8.1+ and Composer
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Run `php artisan key:generate`
5. Create database and run migrations: `php artisan migrate`
6. Run the server: `php artisan serve`

## API Endpoints

### Products
- GET /api/products - List all products
- POST /api/products - Create product
- GET /api/products/{id} - Get product
- PUT /api/products/{id} - Update product
- DELETE /api/products/{id} - Delete product

### Customers
- GET /api/customers - List all customers
- POST /api/customers - Create customer
- GET /api/customers/{id} - Get customer
- PUT /api/customers/{id} - Update customer
- DELETE /api/customers/{id} - Delete customer

### Transactions
- GET /api/transactions - List all transactions
- POST /api/transactions - Create transaction
- GET /api/transactions/{id} - Get transaction

### Inventory
- GET /api/inventory - Get inventory status
- PUT /api/inventory/{id} - Update stock

### Reports
- GET /api/reports/sales - Sales report
- GET /api/reports/inventory - Inventory report
- GET /api/reports/customers - Customer report
- GET /api/reports/financial - Financial report

### AI Recommendations
- GET /api/recommendations - Get recommendations
- POST /api/recommendations/refresh - Refresh recommendations

### Users
- GET /api/users - List users
- POST /api/users - Create user
- GET /api/users/{id} - Get user
- PUT /api/users/{id} - Update user
- DELETE /api/users/{id} - Delete user