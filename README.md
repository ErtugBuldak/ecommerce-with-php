# Ecommerce With PHP

A full-stack ecommerce project with a decoupled architecture:

- `ecommerce-project` is the React single-page application
- `ecommerce-backend-laravel-app` is the Laravel API backend
- MySQL stores products, carts, orders, and delivery options

The frontend and backend are intentionally separated so the Laravel app can act as a headless API while React handles the storefront UI.

## Tech Stack

### Frontend

- React 19 for the SPA UI
- Vite 6 for local development and builds
- React Router 7 for client-side routing
- Axios for API communication
- Day.js for date formatting
- Vitest and Testing Library for component tests
- ESLint for linting

### Backend

- PHP 8.3
- Laravel 13
- MySQL for persistent data storage
- Eloquent ORM for database access
- Laravel JSON Resources for API responses
- Laravel middleware for guest-cart resolution
- Seeders for catalog and delivery option data

### Project Architecture

- Headless backend with JSON API routes under `/api`
- React SPA consuming the API with `withCredentials: true`
- Persistent guest shopping cart using a `guest_token` cookie
- Product images served from Laravel `public/images`

## Main Features

- Browse and search products
- Add products to cart
- Choose delivery options
- View live payment summary
- Place orders
- View previous orders
- Track ordered products

## How It Works

1. The React app sends requests to the Laravel API.
2. Laravel identifies the visitor using a persistent `guest_token` cookie.
3. Cart items are stored in MySQL per guest.
4. Checkout converts the current cart into an order and clears the cart.
5. The frontend uses the same API contract as the original project, but now the data is persisted in MySQL.

## Local Development

### Requirements

- Node.js 18+
- PHP 8.3+
- Composer
- MySQL

### 1. Start the Laravel Backend

Open a terminal in `ecommerce-backend-laravel-app` and install dependencies:

```powershell
cd ecommerce-backend-laravel-app
composer install
```

Copy the environment file if needed:

```powershell
Copy-Item .env.example .env
```

Then update `.env` with values like these:

```env
APP_URL=http://localhost:8000
FRONTEND_URL=http://localhost:5173

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_laravel
DB_USERNAME=root
DB_PASSWORD=your_password

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Generate the app key, run migrations, and seed the database:

```powershell
php artisan key:generate
php artisan migrate --seed
```

Put the product images inside:

```text
ecommerce-backend-laravel-app/public/images
```

Start the backend:

```powershell
php artisan serve
```

The API will be available at:

```text
http://localhost:8000/api
```

### 2. Start the React Frontend

Open a second terminal in `ecommerce-project`:

```powershell
cd ecommerce-project
npm install
```

Create a frontend environment file if needed:

```powershell
Copy-Item .env.example .env.local
```

Use this value in `.env.local`:

```env
VITE_API_BASE_URL=http://localhost:8000
```

Then run the frontend:

```powershell
npm run dev
```

The storefront will be available at:

```text
http://localhost:5173
```

## API Overview

Main API groups:

- `GET /api/products`
- `GET /api/delivery-options`
- `GET /api/cart-items`
- `POST /api/cart-items`
- `PUT /api/cart-items/{productId}`
- `DELETE /api/cart-items/{productId}`
- `GET /api/payment-summary`
- `GET /api/orders`
- `POST /api/orders`
- `GET /api/orders/{orderId}`

## Testing

Frontend:

```powershell
cd ecommerce-project
npx vitest
```

Backend:

```powershell
WIP
```

## Future Improvements

- Add authentication for saved accounts across devices
- Add admin product management
- Add payment gateway integration
- Add deployment configuration for production hosting
- Add automated tests for the backend

## License

This project is for educational and portfolio use
