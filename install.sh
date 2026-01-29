#!/bin/bash

echo "Which OS are you using?"
echo "1) Linux/macOS"
echo "2) Windows / WSL"
read -p "Enter number (1 or 2): " OS_CHOICE

# Check Docker
if ! command -v docker &> /dev/null
then
    echo "Docker not found. Please install Docker first."
    exit 1
fi

# Check Docker Compose
if ! command -v docker-compose &> /dev/null
then
    echo "docker-compose not found. Please install docker-compose first."
    exit 1
fi

# Step 1: Start containers
echo "Starting Docker containers..."
docker-compose up -d --force-recreate

# Step 2: Create SQLite DB if missing
SQLITE_FILE="./storage/database/database.sqlite"
if [ ! -f "$SQLITE_FILE" ]; then
    echo "Creating SQLite database file..."
    mkdir -p "$(dirname "$SQLITE_FILE")"
    touch "$SQLITE_FILE"
fi

# Step 3: Install PHP dependencies
echo "Installing PHP dependencies with Composer..."
docker exec -it medior-workspace composer install --ignore-platform-reqs

# Step 4: Set permissions
echo "Setting permissions..."
docker exec -it medior-workspace chown -R www-data:www-data /var/www/html/storage

# Step 5: Run Laravel migrations
echo "Running Laravel migrations..."
docker exec -it medior-workspace php artisan migrate --force --seed

# Step 6: Done
echo "✅ Laravel app is up and running!"
echo "You can now visit http://medior.test if hosts file is set."
