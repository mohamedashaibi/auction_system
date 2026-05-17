# Auction House Frontend

A modern Vue 3 frontend application for the auction house management system.

## Features

- **Authentication System**: User registration, login, and role-based access control
- **Auction Management**: Browse, view, and manage auctions
- **Lot Management**: View and manage auction lots with detailed information
- **Bidding System**: Place bids on active lots with real-time updates
- **Payment Management**: Track payment history and manage transactions
- **Dashboard**: Personalized dashboard with statistics and quick actions
- **Admin Panel**: Administrative interface for managing the platform
- **Responsive Design**: Mobile-first design with Tailwind CSS

## Tech Stack

- **Vue 3** with Composition API
- **TypeScript** for type safety
- **Vite** for fast development and building
- **Pinia** for state management
- **Vue Router** for client-side routing
- **Tailwind CSS** for styling
- **Axios** for API communication
- **Heroicons** for icons

## Getting Started

### Prerequisites

- Node.js 20.19.0 or higher
- npm or yarn package manager

### Installation

1. Install dependencies:
```bash
npm install
```

2. Create environment file:
```bash
cp .env.example .env
```

3. Update the environment variables in `.env`:
```env
VITE_API_BASE_URL=http://localhost:8000/api
VITE_APP_NAME=Auction House
VITE_APP_URL=http://localhost:5173
```

### Development

Start the development server:

```bash
npm run dev
```

The application will be available at `http://localhost:5173`.

### Building for Production

Build the application for production:

```bash
npm run build
```

The built files will be in the `dist` directory.

### Testing

Run unit tests:

```bash
npm run test:unit
```

### Linting and Formatting

Run ESLint:

```bash
npm run lint
```

Format code with Prettier:

```bash
npm run format
```

## Project Structure

```
src/
├── components/          # Reusable Vue components
│   └── layout/         # Layout components (header, footer)
├── services/           # API service functions
├── stores/             # Pinia stores for state management
├── views/              # Page components
│   ├── auth/           # Authentication pages
│   ├── auctions/       # Auction-related pages
│   ├── lots/           # Lot-related pages
│   ├── bids/           # Bidding pages
│   ├── payments/       # Payment pages
│   ├── categories/     # Category pages
│   └── admin/          # Admin pages
├── router/             # Vue Router configuration
├── assets/             # Static assets
└── main.ts            # Application entry point
```

## API Integration

The frontend communicates with the Laravel backend API. Make sure the backend is running on `http://localhost:8000` or update the `VITE_API_BASE_URL` environment variable accordingly.

### Authentication

The application uses Laravel Sanctum for authentication. Tokens are stored in localStorage and automatically included in API requests.

### State Management

Pinia stores are used for:
- `authStore`: User authentication and profile management
- `auctionStore`: Auction data and operations
- `lotStore`: Lot data and operations
- `bidStore`: Bidding functionality
- `paymentStore`: Payment management

## Role-Based Access Control

The application supports different user roles:
- **Admin**: Full access to all features
- **Auctioneer**: Can create and manage auctions and lots
- **Consignor**: Can create and manage lots
- **Bidder**: Can place bids and view their bidding history

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests and linting
5. Submit a pull request

## License

This project is part of the Auction House management system.