# Auction House Platform

An auction house system with a **Laravel API** and a **Vue 3 + TypeScript** single-page front end. It covers the whole auction flow: consignors list lots, auctioneers run single-lot auctions, bidders place validated bids, and payments are settled with commission and buyer's premium.

Built by [Mohamed Ashaibi](https://ashaibi.com).

## Features

- **Role-based access** with Spatie Laravel Permission: admin, auctioneer, consignor and bidder, plus department-scoped permissions.
- **Auction lifecycle:** create, start, pause and complete auctions, each dedicated to one lot.
- **Lots:** activate, mark as sold or withdraw; nested categories with tree endpoints.
- **Bidding:** server-side bid validation, unique bidding numbers per buyer, and bid history per lot.
- **Payments:** commission and buyer's premium calculation.
- **Token auth** with Laravel Sanctum.

## Stack

| Part | Tech |
|---|---|
| `backend/` | PHP 8.1+, Laravel 10, Sanctum, Spatie Permission |
| `frontend/` | Vue 3, TypeScript, Vite, Pinia, Vue Router, Tailwind CSS, Headless UI, Vitest |

## Run it locally

```bash
# API
cd backend
composer install
cp env.example .env && php artisan key:generate
php artisan migrate --seed
php artisan serve

# Front end (in a second terminal)
cd frontend
npm install
npm run dev
```

More detail on each part: [backend/README.md](backend/README.md) · [frontend/README.md](frontend/README.md) · [CORS setup](backend/CORS_SETUP.md)
