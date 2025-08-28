# RiskWise IRM Development Guide

## Prerequisites
- Docker and Docker Compose
- PHP 8.1 or higher (for local development)
- Composer (for local development)

## Project Structure
```
riskwise/
├── app/                 # Laravel application code
│   ├── Console/         # Console commands
│   ├── Filament/        # Filament admin panel resources
│   ├── Http/            # Controllers, middleware, etc.
│   ├── Models/          # Eloquent models
│   ├── Providers/       # Service providers
│   └── Services/        # Custom services
├── bootstrap/           # Laravel bootstrap files
├── config/              # Configuration files
├── database/            # Database migrations, seeds, factories
├── docker/              # Docker configuration
├── resources/           # Views, assets
├── routes/              # Route definitions
├── storage/             # File storage
├── tests/               # Test files
└── vendor/              # Composer dependencies
```

## Getting Started

### Using Docker (Recommended)
1. Clone the repository
2. Run `make setup` to initialize the application
3. Run `make start` to start the services
4. Access the application at `http://localhost:8000`

### Local Development
1. Install PHP dependencies: `composer install`
2. Copy `.env.example` to `.env` and configure
3. Generate application key: `php artisan key:generate`
4. Run migrations: `php artisan migrate --seed`
5. Start the development server: `php artisan serve`

## Key Components

### Models
- `Tenant` - Multi-tenancy support
- `User` - Role-based access control
- `Risk` - Risk management
- `ComplianceFramework` - Compliance standards
- `ComplianceRequirement` - Specific requirements
- `IsoControl` - ISO 27001 controls
- `BusinessImpact` - Business impact analysis
- `Incident` - Incident tracking
- `ActionItem` - Task management
- `Document` - Document management

### Services
- `TenantService` - Tenant database management
- `RiskScoringService` - Risk calculation utilities

### Filament Resources
All models have corresponding Filament resources in `app/Filament/Resources/` for admin panel management.

## Testing
Run tests with:
```
make test
```
or
```
php artisan test
```

## Deployment
The application is containerized with Docker and can be deployed to any platform that supports Docker Compose.

## Contributing
1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a pull request

## Common Commands
- `php artisan migrate` - Run database migrations
- `php artisan migrate:fresh --seed` - Reset and seed database
- `php artisan make:model` - Create a new model
- `php artisan make:filament-resource` - Create a Filament resource
- `php artisan irm:setup` - Set up the IRM system