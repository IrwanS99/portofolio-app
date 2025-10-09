#!/bin/bash

echo "🔄 Setting up MySQL for Portfolio Laravel App"
echo "=============================================="

# Install MySQL using Homebrew
echo "📦 Installing MySQL via Homebrew..."
if ! command -v brew &> /dev/null; then
    echo "❌ Homebrew not found. Please install Homebrew first:"
    echo "   /bin/bash -c \"\$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)\""
    exit 1
fi

# Install MySQL
brew install mysql

# Start MySQL service
echo "🚀 Starting MySQL service..."
brew services start mysql

# Wait for MySQL to start
echo "⏳ Waiting for MySQL to initialize..."
sleep 5

# Set root password (optional, for development)
echo "🔐 Setting up MySQL root password..."
mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED BY 'password';"

# Create database
echo "📊 Creating portfolio database..."
mysql -u root -ppassword -e "CREATE DATABASE IF NOT EXISTS portfolio_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Create user (optional)
echo "👤 Creating database user..."
mysql -u root -ppassword -e "CREATE USER IF NOT EXISTS 'portfolio_user'@'localhost' IDENTIFIED BY 'portfolio_pass';"
mysql -u root -ppassword -e "GRANT ALL PRIVILEGES ON portfolio_app.* TO 'portfolio_user'@'localhost';"
mysql -u root -ppassword -e "FLUSH PRIVILEGES;"

echo "✅ MySQL setup completed!"
echo ""
echo "📋 Database Details:"
echo "   Host: 127.0.0.1"
echo "   Port: 3306"
echo "   Database: portfolio_app"
echo "   Username: portfolio_user"
echo "   Password: portfolio_pass"
echo ""
echo "🔧 Next steps:"
echo "   1. Update .env file with MySQL configuration"
echo "   2. Run: php artisan migrate:fresh --seed"
