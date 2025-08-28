#!/bin/bash

echo "Checking RiskWise IRM setup..."

# Check if required directories exist
echo "Checking directory structure..."
REQUIRED_DIRS=("app" "config" "database" "routes" "resources" "storage")
for dir in "${REQUIRED_DIRS[@]}"; do
    if [ ! -d "$dir" ]; then
        echo "❌ Missing directory: $dir"
        exit 1
    else
        echo "✅ Found directory: $dir"
    fi
done

# Check if required files exist
echo "Checking required files..."
REQUIRED_FILES=("composer.json" "Dockerfile" "docker-compose.yml" "README.md" ".env.example")
for file in "${REQUIRED_FILES[@]}"; do
    if [ ! -f "$file" ]; then
        echo "❌ Missing file: $file"
        exit 1
    else
        echo "✅ Found file: $file"
    fi
done

# Check if migrations exist
echo "Checking migrations..."
if [ ! -d "database/migrations" ] || [ -z "$(ls -A database/migrations)" ]; then
    echo "❌ No migrations found"
    exit 1
else
    echo "✅ Migrations found"
fi

# Check if models exist
echo "Checking models..."
if [ ! -d "app/Models" ] || [ -z "$(ls -A app/Models)" ]; then
    echo "❌ No models found"
    exit 1
else
    echo "✅ Models found"
fi

# Check if Filament resources exist
echo "Checking Filament resources..."
if [ ! -d "app/Filament/Resources" ] || [ -z "$(ls -A app/Filament/Resources)" ]; then
    echo "❌ No Filament resources found"
    exit 1
else
    echo "✅ Filament resources found"
fi

echo "✅ All checks passed! RiskWise IRM setup looks good."