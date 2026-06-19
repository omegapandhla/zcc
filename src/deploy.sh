#!/bin/bash
set -e

echo "🚀 Starting Deployment Process..."

# 1. Pull the latest code from your main branch
git checkout main
git pull origin main

# 2. Copy production environment file if it doesn't exist
if [ ! -f .env ]; then
    echo "📄 Creating .env file from production template..."
    cp .env.production .env
fi

# 3. Build and restart containers in detached mode
echo "🏗️ Building and starting Docker containers..."
docker compose up -d --build

# 4. Correct storage permissions inside the running container
echo "🔒 Adjusting storage permissions..."
docker compose exec -T app chown -R www-data:www-data storage bootstrap/cache
docker compose exec -T app chmod -R 775 storage bootstrap/cache

# 5. Run Database Routine (Migrations/Optimizations)
echo "📦 Optimizing Laravel and running migrations..."
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache
docker compose exec -T app php artisan migrate --force

echo "🎉 Deployment Successful!"
