#!/bin/bash
# setup.sh — Quick-start script for Complaint Management System
# Run: bash setup.sh

set -e

echo ""
echo "╔══════════════════════════════════════════════════════╗"
echo "║      Complaint Management System — Setup Script      ║"
echo "╚══════════════════════════════════════════════════════╝"
echo ""

# 1. Copy .env if not exists
if [ ! -f ".env" ]; then
    cp .env.example .env
    echo "✅ .env file created from .env.example"
    echo "⚠️  Please edit .env to set your DB credentials, then re-run this script."
    exit 0
fi

# 2. Install composer dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-interaction --prefer-dist

# 3. Generate app key
echo "🔑 Generating application key..."
php artisan key:generate

# 4. Create databases (requires MySQL CLI)
echo "🗄️  Creating databases in MySQL..."
mysql -u root -e "CREATE DATABASE IF NOT EXISTS cms_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null && \
    echo "   ✅ cms_auth created" || echo "   ⚠️  Could not create cms_auth — create it manually."

mysql -u root -e "CREATE DATABASE IF NOT EXISTS cms_complaints CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null && \
    echo "   ✅ cms_complaints created" || echo "   ⚠️  Could not create cms_complaints — create it manually."

# 5. Run migrations
echo "🚀 Running migrations for cms_auth..."
php artisan migrate --path=database/migrations/auth --database=mysql --force

echo "🚀 Running migrations for cms_complaints..."
php artisan migrate --path=database/migrations/complaints --database=complaints --force

# 6. Seed default manager accounts
echo "🌱 Seeding default manager accounts..."
php artisan db:seed --class=ManagerSeeder

# 7. Create storage link for file uploads
echo "🔗 Creating storage symbolic link..."
php artisan storage:link

echo ""
echo "╔══════════════════════════════════════════════════════╗"
echo "║                  Setup Complete! 🎉                  ║"
echo "╠══════════════════════════════════════════════════════╣"
echo "║  Run: php artisan serve                              ║"
echo "║  Visit: http://localhost:8000                        ║"
echo "╠══════════════════════════════════════════════════════╣"
echo "║  Manager:     manager@cms.com    / Manager@123       ║"
echo "║  Co-Manager:  comanager@cms.com  / CoManager@123     ║"
echo "╚══════════════════════════════════════════════════════╝"
echo ""
