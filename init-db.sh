#!/bin/bash

# Exit immediately if a command exits with a non-zero status
set -e

echo "🚀 Starting Docker containers..."
docker compose up -d

echo "⏳ Waiting for MySQL database to become healthy..."
# Loops until the mysql container status switches from "starting" to "healthy"
until [ "$(docker inspect -f '{{.State.Health.Status}}' laravel_mysql 2>/dev/null)" == "healthy" ]; do
    printf '.'
    sleep 2
done

echo -e "\n✅ MySQL is ready!"

echo "📦 Running Laravel database migrations..."
# Removed -it to make it safe for automation / non-interactive environments
docker compose exec -T app php artisan migrate --force

echo "🌱 Seeding the database..."
# Removed -it here as well
docker compose exec -T app php artisan db:seed --force

echo "🎉 Database generation complete! Your application is ready."