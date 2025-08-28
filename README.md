# Integrated Risk Management (IRM) System

A comprehensive web application for Integrated Risk Management built with Laravel and Filament.

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

## Features

- Risk Management Tools
- Governance and Compliance Monitoring
- ISO Control Management
- Business Effectiveness Tools
- Document Management System
- Role-Based User Management
- SaaS Deployment Ready

## Prerequisites

- Docker
- Docker Compose

## Installation

### Using Make (Recommended)
1. Clone the repository
2. Run `make setup` to initialize the application
3. Run `make start` to start the services
4. Access the application at `http://localhost:8000`

### Manual Setup
1. Clone the repository
2. Run `./setup-example.sh` to automatically set up the application
3. Access the application at `http://localhost:8000`

### Manual Docker Setup
1. Clone the repository
2. Create `.env` file from `.env.example`: `cp .env.example .env`
3. Run `docker-compose up -d --build`
4. Install dependencies: `docker-compose run --rm app composer install`
5. Generate app key: `docker-compose run --rm app php artisan key:generate`
6. Run migrations: `docker-compose run --rm app php artisan migrate --seed`
7. Access the application at `http://localhost:8000`

## Modules

### Risk Management
- Risk register for identifying, assessing, and documenting risks
- Risk scoring matrix (impact vs. likelihood)
- Risk treatment plans (mitigate, accept, transfer, avoid)

### Governance and Compliance
- Framework for mapping risks to regulations and standards
- Automated compliance checks and alerts
- Compliance dashboard

### ISO Control Management
- Controls based on ISO standards (e.g., ISO 27001)
- Link controls to specific risks and assets
- Control testing and effectiveness reporting

### Business Effectiveness
- Business impact analysis (BIA)
- Incident and issue tracking
- Action item management

### Document Management
- Secure storage for risk-related documents
- Version control and audit trail

### User Management
- Role-based access control (Administrator, Manager, User)
- Granular permissions system

### SaaS Features
- Tenant management for multiple clients
- White-labeling options
- Client-specific configurations

## Running Tests

To run the test suite:

```bash
# Using Docker
make test

# Or directly
docker-compose run --rm app php artisan test
```

## Documentation

- [Development Guide](DEVELOPMENT.md)
- [Contributing Guidelines](CONTRIBUTING.md)
- [Changelog](CHANGELOG.md)
- [License](LICENSE)