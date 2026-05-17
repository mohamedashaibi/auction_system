# Auction House API

A comprehensive Laravel API application for managing auction house operations with role-based access control using Spatie Laravel Permission.

## Features

- **User Management**: Registration, authentication, and role-based access control
- **Single-Lot Auctions**: Each auction is dedicated to one specific lot/item
- **Lot Management**: Manage individual lots, each with its own dedicated auction
- **Bidding System**: Real-time bidding with automatic bid validation
- **Payment Processing**: Handle payments with commission and buyer premium calculations
- **Category Management**: Organize lots and auctions by categories
- **Department-Based Organization**: Three specialized departments with specific responsibilities
- **Bidding Number System**: Unique bidding numbers for buyers
- **Role-Based Permissions**: Comprehensive role system with department-specific access

## Auction Model

This system uses a **single-lot auction model** where:
- Each auction is dedicated to one specific lot/item
- Each lot can have only one auction
- This simplifies the bidding process and makes it easier to manage individual items
- Bids are placed directly on the lot, which is linked to its auction

## Department Structure

The auction house is organized into three specialized departments:

### 1. Registration Department (REG)
**Responsibilities:**
- Lot items validation and evaluation
- Registering sellers and buyers
- Assigning bidding numbers to buyers
- Approving/rejecting user registrations

**Roles:**
- **Registration Manager**: Full department access, can approve/reject registrations
- **Registration Staff**: Can register users and evaluate lots

### 2. Auction Department (AUCT)
**Responsibilities:**
- Managing auctions and bidding processes
- Auctioneer management
- Lot activation and status management

**Roles:**
- **Auctioneer**: Create and manage auctions, process bids, handle payments

### 3. Financial Department (FIN)
**Responsibilities:**
- Deposits and payment processing
- Invoicing and financial reporting
- Refunds and financial transactions

**Roles:**
- **Financial Manager**: Full financial access, can process refunds and view reports
- **Financial Staff**: Can process payments and create invoices

## User Roles

### Admin
- Full system access across all departments
- User management
- System configuration

### Consignor
- Create and manage their own lots
- Withdraw lots
- View their consigned items
- Make payments

### Bidder
- View auctions and lots
- Place bids using their bidding number
- Make payments
- View their bidding history

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user
- `GET /api/auth/me` - Get authenticated user
- `POST /api/auth/refresh` - Refresh token

### Auctions
- `GET /api/auctions` - List auctions (each auction has one lot)
- `POST /api/auctions` - Create auction for a specific lot (Admin/Auctioneer)
- `GET /api/auctions/{id}` - Get auction details with lot information
- `PUT /api/auctions/{id}` - Update auction (Admin/Auctioneer)
- `DELETE /api/auctions/{id}` - Delete auction (Admin/Auctioneer)
- `POST /api/auctions/{id}/start` - Start auction (Admin/Auctioneer)
- `POST /api/auctions/{id}/pause` - Pause auction (Admin/Auctioneer)
- `POST /api/auctions/{id}/complete` - Complete auction (Admin/Auctioneer)

### Lots
- `GET /api/lots` - List lots (each lot can have one auction)
- `POST /api/lots` - Create lot (Admin/Auctioneer/Consignor)
- `GET /api/lots/{id}` - Get lot details with auction information
- `PUT /api/lots/{id}` - Update lot (Admin/Auctioneer/Consignor)
- `DELETE /api/lots/{id}` - Delete lot (Admin/Auctioneer/Consignor)
- `POST /api/lots/{id}/activate` - Activate lot (Admin/Auctioneer)
- `POST /api/lots/{id}/mark-sold` - Mark lot as sold (Admin/Auctioneer)
- `POST /api/lots/{id}/withdraw` - Withdraw lot (Admin/Auctioneer/Consignor)

### Bids
- `GET /api/bids` - List bids (Admin/Auctioneer/Bidder)
- `POST /api/bids` - Place bid on a lot (Admin/Auctioneer/Bidder)
- `GET /api/bids/{id}` - Get bid details
- `PUT /api/bids/{id}` - Update bid (Admin/Auctioneer/Bidder)
- `DELETE /api/bids/{id}` - Delete bid (Admin/Auctioneer/Bidder)
- `POST /api/bids/{id}/cancel` - Cancel bid (Admin/Auctioneer/Bidder)
- `GET /api/bids/lot/{lot}` - Get bids for a specific lot
- `GET /api/bids/auction/{auction}` - Get bids for a specific auction
- `GET /api/my-bids` - Get user's bids

### Payments
- `GET /api/payments` - List payments (Admin/Auctioneer/Bidder)
- `POST /api/payments` - Create payment for a lot (Admin/Auctioneer/Bidder)
- `GET /api/payments/{id}` - Get payment details
- `PUT /api/payments/{id}` - Update payment (Admin/Auctioneer/Bidder)
- `DELETE /api/payments/{id}` - Delete payment (Admin/Auctioneer)
- `POST /api/payments/{id}/process` - Process payment (Admin/Auctioneer)
- `POST /api/payments/{id}/complete` - Complete payment (Admin/Auctioneer)
- `POST /api/payments/{id}/fail` - Mark payment as failed (Admin/Auctioneer)
- `POST /api/payments/{id}/refund` - Refund payment (Admin/Auctioneer)
- `GET /api/payments/lot/{lot}` - Get payments for a specific lot
- `GET /api/payments/auction/{auction}` - Get payments for a specific auction
- `GET /api/my-payments` - Get user's payments

### Categories
- `GET /api/categories` - List categories
- `POST /api/categories` - Create category (Admin/Auctioneer)
- `GET /api/categories/{id}` - Get category details
- `PUT /api/categories/{id}` - Update category (Admin/Auctioneer)
- `DELETE /api/categories/{id}` - Delete category (Admin/Auctioneer)
- `GET /api/categories/parents` - Get parent categories
- `GET /api/categories/tree` - Get category tree
- `POST /api/categories/{id}/toggle-active` - Toggle category status (Admin/Auctioneer)

### Registration Department
- `GET /api/registration/users` - List users for registration management
- `POST /api/registration/buyers` - Register new buyer
- `POST /api/registration/sellers` - Register new seller
- `POST /api/registration/{user}/approve` - Approve user registration
- `POST /api/registration/{user}/reject` - Reject user registration
- `POST /api/registration/{user}/bidding-number` - Assign bidding number
- `POST /api/registration/lots/{lot}/evaluate` - Evaluate lot
- `POST /api/registration/lots/{lot}/validate` - Validate lot

### Financial Department
- `GET /api/financial/dashboard` - Financial dashboard
- `POST /api/financial/invoices` - Create invoice
- `POST /api/financial/deposits` - Process deposit
- `POST /api/financial/payments/{payment}/refund` - Process refund
- `GET /api/financial/reports` - Get financial reports
- `GET /api/financial/users/{user}/payments` - Get user payment history

## Installation

1. Clone the repository
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Generate application key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Seed the database: `php artisan db:seed`
7. Start the server: `php artisan serve`

## Database Seeding

The application comes with comprehensive seeders that create:
- Roles and permissions
- Sample categories
- Admin, auctioneer, consignor, and bidder users
- Sample auctions and lots

Default login credentials:
- **Admin**: admin@auctionhouse.com / password
- **Auctioneer**: auctioneer@auctionhouse.com / password (Auction Department)
- **Consignor**: consignor@auctionhouse.com / password
- **Bidder**: bidder1@auctionhouse.com / password (Bidding Number: BN20240001)
- **Registration Manager**: reg.manager@auctionhouse.com / password
- **Registration Staff**: reg.staff@auctionhouse.com / password
- **Financial Manager**: fin.manager@auctionhouse.com / password
- **Financial Staff**: fin.staff@auctionhouse.com / password

## Configuration

### Environment Variables

Key environment variables to configure:
- `DB_*` - Database configuration
- `APP_URL` - Application URL
- `SANCTUM_STATEFUL_DOMAINS` - Domains for stateful authentication

### Permissions

The application uses Spatie Laravel Permission for role-based access control. Permissions are automatically created during seeding and can be managed through the API or directly in the database.

## API Authentication

The API uses Laravel Sanctum for authentication. Include the bearer token in the Authorization header:

```
Authorization: Bearer {token}
```

## Rate Limiting

API requests are rate limited to 60 requests per minute per user/IP.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
