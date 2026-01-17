# E-Commerce Application

## Installation

1. **Install dependencies**
```bash
composer install
npm install
```

2. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure database**

Edit `.env` file:
```
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. **Import database**
- Import the provided SQL file (e_commerce.sql) into MySQL

5. **Build assets and run**
```bash
npm run dev
```

In another terminal:
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Login Credentials

**Admin**
- Email: `admin@test.com`
- Password: `password`

**Test User**
- Email: `user@test.com`
- Password: `password`

## Features

- Product listing and details
- Shopping cart
- Checkout and order placement
- Order history
- Admin dashboard (view and manage orders)