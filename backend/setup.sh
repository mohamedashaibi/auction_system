#!/bin/bash

# Auction House API Setup Script

echo "🏛️  Setting up Auction House API..."

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.1 or higher."
    exit 1
fi

echo "📦 Installing dependencies..."
composer install

echo "🔧 Setting up environment..."
if [ ! -f .env ]; then
    cp env.example .env
    echo "✅ Created .env file from env.example"
else
    echo "⚠️  .env file already exists, skipping..."
fi

echo "🔑 Generating application key..."
php artisan key:generate

echo "🗄️  Setting up database..."
echo "Please make sure your database is configured in the .env file before continuing."
read -p "Press Enter to continue with database migration..."

php artisan migrate

echo "🌱 Seeding database with sample data..."
php artisan db:seed

echo "✅ Setup complete!"
echo ""
echo "🚀 You can now start the development server with:"
echo "   php artisan serve"
echo ""
echo "📚 Default login credentials:"
echo "   Admin: admin@auctionhouse.com / password"
echo "   Auctioneer: auctioneer@auctionhouse.com / password"
echo "   Consignor: consignor@auctionhouse.com / password"
echo "   Bidder: bidder1@auctionhouse.com / password"
echo ""
echo "🌐 API Documentation available at: /api"
echo "📖 Full documentation in README.md"
