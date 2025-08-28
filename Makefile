# Makefile for RiskWise IRM

# Default target
.PHONY: help
help:
	@echo "RiskWise IRM Makefile"
	@echo "Usage:"
	@echo "  make setup     - Set up the application"
	@echo "  make start     - Start the application"
	@echo "  make stop      - Stop the application"
	@echo "  make test      - Run tests"
	@echo "  make clean     - Clean up generated files"
	@echo "  make status    - Show status"

# Set up the application
.PHONY: setup
setup:
	@if [ ! -f .env ]; then cp .env.example .env; fi
	docker-compose down -v
	docker-compose up -d db
	sleep 20
	DOCKER_BUILDKIT=0 docker-compose build --no-cache
	docker-compose up -d
	sleep 20
	docker-compose exec app bash -c "export COMPOSER_MEMORY_LIMIT=-1 && composer install --ignore-platform-reqs --no-interaction --no-plugins --no-scripts --prefer-dist --no-progress"
	docker-compose exec app php artisan key:generate
	docker-compose exec app php artisan migrate:fresh --seed
	docker-compose exec app php artisan storage:link

# Start the application
.PHONY: start
start:
	docker-compose up -d

# Stop the application
.PHONY: stop
stop:
	docker-compose down

# Run tests
.PHONY: test
test:
	docker-compose exec app php artisan test

# Clean up generated files
.PHONY: clean
clean:
	docker-compose down -v
	rm -rf vendor/
	rm -rf node_modules/
	rm -rf storage/logs/*.log
	rm -rf storage/framework/cache/data/*
	rm -rf storage/framework/sessions/*
	rm -rf storage/framework/views/*

# Show status
.PHONY: status
status:
	docker-compose ps