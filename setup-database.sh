#!/bin/bash

echo "🔧 Portfolio Database Configuration Helper"
echo "=========================================="

echo ""
echo "Choose your MySQL setup:"
echo "1. Homebrew MySQL (Port 3306) - Currently Active ✅"
echo "2. MAMP (Port 8889)"
echo "3. XAMPP (Port 3306 or 8889)"
echo "4. Custom port"
echo ""

read -p "Enter your choice (1-4): " choice

case $choice in
  1)
    echo "✅ Using Homebrew MySQL (Current setup)"
    sed -i '' 's/DB_PORT=.*/DB_PORT=3306/' .env
    sed -i '' 's/DB_USERNAME=.*/DB_USERNAME=portfolio_user/' .env
    sed -i '' 's/DB_PASSWORD=.*/DB_PASSWORD=portfolio_pass/' .env
    ;;
  2)
    echo "🔄 Configuring for MAMP..."
    sed -i '' 's/DB_PORT=.*/DB_PORT=8889/' .env
    sed -i '' 's/DB_USERNAME=.*/DB_USERNAME=root/' .env
    sed -i '' 's/DB_PASSWORD=.*/DB_PASSWORD=root/' .env

    echo "📋 Creating database in MAMP..."
    mysql -h 127.0.0.1 -P 8889 -u root -proot -e "CREATE DATABASE IF NOT EXISTS portfolio_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

    if [ $? -eq 0 ]; then
        echo "✅ Database created successfully"
        echo "🔄 Running migrations..."
        php artisan config:clear
        php artisan migrate:fresh --seed
    else
        echo "❌ Could not connect to MAMP. Please ensure:"
        echo "   - MAMP is running"
        echo "   - MySQL port is 8889"
        echo "   - Username: root, Password: root"
    fi
    ;;
  3)
    echo "🔄 Configuring for XAMPP..."
    read -p "Enter XAMPP MySQL port (3306 or 8889): " xampp_port
    sed -i '' "s/DB_PORT=.*/DB_PORT=$xampp_port/" .env
    sed -i '' 's/DB_USERNAME=.*/DB_USERNAME=root/' .env
    sed -i '' 's/DB_PASSWORD=.*/DB_PASSWORD=/' .env

    echo "📋 Creating database in XAMPP..."
    mysql -h 127.0.0.1 -P $xampp_port -u root -e "CREATE DATABASE IF NOT EXISTS portfolio_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

    if [ $? -eq 0 ]; then
        echo "✅ Database created successfully"
        echo "🔄 Running migrations..."
        php artisan config:clear
        php artisan migrate:fresh --seed
    else
        echo "❌ Could not connect to XAMPP. Please ensure:"
        echo "   - XAMPP is running"
        echo "   - MySQL service is started"
        echo "   - Port is correct ($xampp_port)"
    fi
    ;;
  4)
    read -p "Enter custom port: " custom_port
    read -p "Enter username: " custom_user
    read -p "Enter password: " custom_pass

    sed -i '' "s/DB_PORT=.*/DB_PORT=$custom_port/" .env
    sed -i '' "s/DB_USERNAME=.*/DB_USERNAME=$custom_user/" .env
    sed -i '' "s/DB_PASSWORD=.*/DB_PASSWORD=$custom_pass/" .env

    echo "📋 Testing connection..."
    mysql -h 127.0.0.1 -P $custom_port -u $custom_user -p$custom_pass -e "CREATE DATABASE IF NOT EXISTS portfolio_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

    if [ $? -eq 0 ]; then
        echo "✅ Database created successfully"
        echo "🔄 Running migrations..."
        php artisan config:clear
        php artisan migrate:fresh --seed
    else
        echo "❌ Could not connect with custom settings. Please check your credentials."
    fi
    ;;
  *)
    echo "❌ Invalid choice"
    exit 1
    ;;
esac

echo ""
echo "🧪 Testing database connection..."
php artisan config:clear > /dev/null 2>&1

if php artisan db:show > /dev/null 2>&1; then
    echo "✅ Database connection successful!"
    echo ""
    echo "📊 Data summary:"
    php artisan tinker --execute="
        echo 'Users: ' . App\Models\User::count() . PHP_EOL;
        echo 'Skills: ' . App\Models\Skill::count() . PHP_EOL;
        echo 'Projects: ' . App\Models\Project::count() . PHP_EOL;
        echo 'Experiences: ' . App\Models\Experience::count() . PHP_EOL;
    " 2>/dev/null
    echo ""
    echo "🚀 Portfolio is ready at: http://127.0.0.1:8000"
else
    echo "❌ Database connection failed. Please check your settings."
fi
