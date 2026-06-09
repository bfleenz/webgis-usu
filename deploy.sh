#!/bin/bash

# Web GIS USU Deployment Script
# This script automates the deployment process

echo "================================"
echo "Web GIS USU Deployment Script"
echo "================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[✓]${NC} $1"
}

print_error() {
    echo -e "${RED}[✗]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[!]${NC} $1"
}

# Check if running as root
if [ "$EUID" -eq 0 ]; then 
    print_error "Please do not run this script as root"
    exit 1
fi

# Set maintenance mode
print_status "Enabling maintenance mode..."
php artisan down || print_error "Failed to enable maintenance mode"

# Pull latest code (if using git)
if [ -d ".git" ]; then
    print_status "Pulling latest code from repository..."
    git pull origin main || print_warning "Git pull failed or not configured"
fi

# Install/Update Composer dependencies
print_status "Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader || {
    print_error "Composer install failed"
    php artisan up
    exit 1
}

# Run migrations
print_status "Running database migrations..."
php artisan migrate --force || {
    print_error "Migration failed"
    php artisan up
    exit 1
}

# Clear caches
print_status "Clearing application cache..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
print_status "Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
print_status "Setting file permissions..."
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/logs

# Restart services (if using PHP-FPM)
if command -v systemctl &> /dev/null; then
    print_status "Restarting PHP-FPM..."
    sudo systemctl restart php8.1-fpm || print_warning "Could not restart PHP-FPM"
fi

# Disable maintenance mode
print_status "Disabling maintenance mode..."
php artisan up

echo ""
print_status "Deployment completed successfully!"
echo ""
echo "================================"
echo "Post-Deployment Checklist:"
echo "================================"
echo "1. Check application is running: ${GREEN}php artisan serve${NC}"
echo "2. Test critical features"
echo "3. Monitor logs: ${GREEN}tail -f storage/logs/laravel.log${NC}"
echo "4. Check database connections"
echo "================================"
