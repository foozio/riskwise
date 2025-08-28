#!/bin/bash

# RiskWise IRM Setup Example Script
# This script demonstrates how to set up the RiskWise IRM application

echo "Setting up RiskWise IRM..."

# Check if Docker is installed
if ! command -v docker &> /dev/null
then
    echo "Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null
then
    echo "Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file from .env.example..."
    cp .env.example .env
fi

# Clean any previous builds
echo "Cleaning previous builds..."
docker-compose down -v

# Start the database service first
echo "Starting database service..."
docker-compose up -d db

# Wait for the database to be ready
echo "Waiting for database to be ready..."
sleep 30

# Build with more memory
echo "Building services with increased memory..."
DOCKER_BUILDKIT=0 docker-compose build --no-cache

# Start all services
echo "Starting all services..."
docker-compose up -d

# Wait for services to start
echo "Waiting for services to start..."
sleep 30

# Install composer dependencies with error handling
echo "Installing composer dependencies..."
docker-compose exec app bash -c "export COMPOSER_MEMORY_LIMIT=-1 && composer install --ignore-platform-reqs --no-interaction --no-plugins --no-scripts --prefer-dist --no-progress"

# Generate application key
echo "Generating application key..."
docker-compose exec app php artisan key:generate

# Run migrations and seed the database
echo "Running migrations and seeding the database..."
docker-compose exec app php artisan migrate:fresh --seed

# Create storage symlink
echo "Creating storage symlink..."
docker-compose exec app php artisan storage:link

# Setup IRM system
echo "Setting up IRM system..."
docker-compose exec app php artisan irm:setup

echo "Setup complete!"
echo "You can now access the application at http://localhost:8000"
echo "The admin panel is available at http://localhost:8000/admin"