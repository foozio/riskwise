# Changelog

All notable changes to the RiskWise IRM project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Additional feature tests for Compliance Frameworks, ISO Controls, and Business Impact modules
- LICENSE file with MIT license terms
- Documentation updates for running tests
- Enhanced dashboard and about pages with more comprehensive information
- New Filament widgets for compliance statistics, ISO controls, and business impact
- BusinessImpactFactory for testing and seeding
- Health check API endpoint

### Changed
- Fixed duplicate image key in docker-compose.yml
- Updated README with test running instructions
- Enhanced dashboard view with more comprehensive information
- Enhanced about page with detailed module information
- Fixed Dockerfile to properly handle composer dependencies
- Improved .dockerignore file for better Docker build performance
- Enhanced setup scripts and Makefile for more robust installation
- Updated docker-compose.yml with improved volume mounting
- Added memory allocation to Docker containers
- Improved error handling for composer installation
- Implemented multi-stage Docker build to reduce memory usage

### Deprecated
- N/A

### Removed
- N/A

### Fixed
- Duplicate image key in docker-compose.yml
- Docker build failure due to composer dump-autoload issue
- Docker build failure due to composer install memory issues (exit code 4)
- Improved Dockerfile dependency installation process
- Added retry mechanism for composer install
- Implemented multi-stage build to reduce memory consumption

### Security
- N/A

## [1.0.0] - 2025-08-27

### Added
- Initial release of RiskWise IRM