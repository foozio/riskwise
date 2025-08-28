# RiskWise Integrated Risk Management (IRM) System - Technical Documentation

## 1. Product Overview

RiskWise is a comprehensive web-based Integrated Risk Management (IRM) system built with Laravel 10 and Filament 3. The system provides organizations with tools to identify, assess, monitor, and manage risks while ensuring compliance with various regulatory frameworks. It features a multi-tenant SaaS architecture that allows multiple organizations to use the system with complete data isolation.

The system addresses critical business needs including risk assessment, compliance monitoring, incident management, and business continuity planning. It serves risk managers, compliance officers, and business stakeholders who need to maintain comprehensive oversight of organizational risks and regulatory requirements.

## 2. Core Features

### 2.1 User Roles

| Role | Registration Method | Core Permissions |
|------|---------------------|------------------|
| Admin | System-level access | Full system administration, tenant management, user management |
| Manager | Tenant-level invitation | Risk management, compliance oversight, reporting, user management within tenant |
| User | Email registration within tenant | Risk reporting, incident logging, document access |

### 2.2 Feature Modules

Our RiskWise IRM system consists of the following main modules:

1. **Risk Management Dashboard**: Risk register, risk assessment matrix, treatment planning
2. **Compliance Management**: Framework management, requirement tracking, compliance mapping
3. **ISO Control Management**: ISO 27001 controls, control-risk mapping, effectiveness tracking
4. **Business Impact Analysis**: Process analysis, recovery objectives, impact assessment
5. **Incident Management**: Incident reporting, tracking, resolution workflow
6. **Action Item Tracking**: Task assignment, progress monitoring, deadline management
7. **Document Management**: Secure storage, version control, access management
8. **Tenant Administration**: Multi-tenant configuration, white-labeling, client management

### 2.3 Page Details

| Page Name | Module Name | Feature Description |
|-----------|-------------|---------------------|
| Risk Management Dashboard | Risk Register | Create, assess, and monitor risks with likelihood/impact scoring (1-5 scale), treatment options (mitigate, accept, transfer, avoid), review scheduling |
| Risk Management Dashboard | Risk Matrix | Visual risk assessment matrix showing risk levels (Low, Medium, High, Critical) based on calculated scores (1-25 scale) |
| Compliance Management | Framework Management | Manage compliance frameworks (GDPR, HIPAA, SOX), track requirements, map to organizational risks |
| Compliance Management | Requirement Tracking | Monitor compliance status, generate compliance reports, track audit readiness |
| ISO Control Management | Control Library | Implement ISO 27001 controls, track implementation status, assess control effectiveness |
| ISO Control Management | Risk-Control Mapping | Link specific controls to identified risks, monitor control coverage |
| Business Impact Analysis | Process Analysis | Analyze critical business processes, define Recovery Time Objectives (RTO), Recovery Point Objectives (RPO) |
| Business Impact Analysis | Impact Assessment | Assess financial, operational, and reputational impacts of process disruptions |
| Incident Management | Incident Register | Log security incidents, operational failures, track resolution progress |
| Incident Management | Response Workflow | Assign incident response teams, track resolution steps, document lessons learned |
| Action Item Tracking | Task Management | Create action items from risks/incidents, assign owners, set deadlines, track progress |
| Action Item Tracking | Progress Monitoring | Dashboard view of pending actions, overdue items, completion statistics |
| Document Management | Document Repository | Upload, categorize, and store risk-related documents with metadata |
| Document Management | Version Control | Track document versions, maintain audit trails, control access permissions |
| Tenant Administration | Tenant Management | Configure tenant settings, manage white-labeling, database isolation |
| Tenant Administration | User Management | Manage tenant users, roles, permissions within organizational boundaries |

## 3. Core Process

### Admin Flow
Administrators access the system through the Filament admin panel, manage tenants and system-wide configurations, monitor system health, and oversee user management across all tenants.

### Manager Flow
Managers within each tenant access the risk management dashboard, create and assess risks, manage compliance frameworks, oversee incident responses, and generate reports for stakeholders.

### Regular User Flow
Users log risks and incidents, update action items assigned to them, access relevant documents, and participate in the risk management process within their assigned permissions.

```mermaid
graph TD
    A[Login Page] --> B[Dashboard]
    B --> C[Risk Management]
    B --> D[Compliance Management]
    B --> E[ISO Controls]
    B --> F[Business Impact Analysis]
    B --> G[Incident Management]
    B --> H[Action Items]
    B --> I[Document Management]
    C --> J[Risk Register]
    C --> K[Risk Assessment]
    D --> L[Frameworks]
    D --> M[Requirements]
    E --> N[Control Library]
    E --> O[Risk-Control Mapping]
    F --> P[Process Analysis]
    G --> Q[Incident Register]
    H --> R[Task Dashboard]
    I --> S[Document Repository]
```

## 4. User Interface Design

### 4.1 Design Style
- **Primary Colors**: Blue (#3B82F6) for primary actions, Gray (#6B7280) for secondary elements
- **Secondary Colors**: Green (#10B981) for success states, Red (#EF4444) for critical risks/errors, Yellow (#F59E0B) for warnings
- **Button Style**: Rounded corners with subtle shadows, consistent with Filament 3 design system
- **Font**: Inter font family with 14px base size, 16px for headings, 12px for metadata
- **Layout Style**: Card-based design with clean spacing, top navigation with sidebar for modules
- **Icons**: Heroicons for consistency with Filament, risk-specific icons for visual hierarchy

### 4.2 Page Design Overview

| Page Name | Module Name | UI Elements |
|-----------|-------------|-------------|
| Risk Management Dashboard | Risk Matrix | Color-coded grid (Green: Low, Yellow: Medium, Orange: High, Red: Critical), interactive cells, risk count badges |
| Risk Management Dashboard | Risk Register | Tabular layout with sortable columns, status badges, action buttons, search/filter functionality |
| Compliance Management | Framework List | Card-based layout showing framework details, progress indicators, compliance status badges |
| ISO Control Management | Control Library | Hierarchical tree view of controls, implementation status indicators, effectiveness ratings |
| Business Impact Analysis | Process Dashboard | Process flow diagrams, RTO/RPO metrics, impact severity indicators |
| Incident Management | Incident Timeline | Chronological incident list, severity badges, status indicators, assignment tags |
| Action Item Tracking | Kanban Board | Drag-and-drop task cards, progress columns (To Do, In Progress, Done), due date indicators |
| Document Management | File Browser | Grid/list view toggle, file type icons, version indicators, access permission badges |

### 4.3 Responsiveness
The system is desktop-first with mobile-adaptive design. Touch interactions are optimized for tablet use, with responsive breakpoints at 768px and 1024px. The Filament admin panel provides built-in responsive behavior for forms and tables.

## 5. Technical Architecture

### 5.1 Architecture Design

```mermaid
graph TD
    A[User Browser] --> B[Nginx Web Server]
    B --> C[Laravel Application]
    C --> D[Filament Admin Panel]
    C --> E[Multi-Tenant Middleware]
    E --> F[MySQL Database]
    C --> G[File Storage]
    
    subgraph "Container Layer"
        B
        C
        D
    end
    
    subgraph "Data Layer"
        F
        G
    end
    
    subgraph "Service Layer"
        H[RiskScoringService]
        I[TenantService]
    end
    
    C --> H
    C --> I
```

### 5.2 Technology Stack
- **Frontend**: Laravel Blade templates + Filament 3 admin panel + Alpine.js + Tailwind CSS
- **Backend**: Laravel 10 (PHP 8.1+) + MySQL 8.0
- **Containerization**: Docker + Docker Compose + Nginx
- **Authentication**: Laravel Sanctum for API tokens, built-in Laravel Auth

### 5.3 Route Definitions

| Route | Purpose |
|-------|---------|
| /admin | Filament admin panel entry point |
| /admin/login | Admin authentication |
| /admin/risks | Risk management interface |
| /admin/compliance-frameworks | Compliance framework management |
| /admin/iso-controls | ISO control management |
| /admin/business-impacts | Business impact analysis |
| /admin/incidents | Incident management |
| /admin/action-items | Action item tracking |
| /admin/documents | Document management |
| /admin/tenants | Tenant administration (admin only) |

### 5.4 Core Services

#### RiskScoringService
- **calculateRiskScore(likelihood, impact)**: Calculates risk score (1-25 scale)
- **getRiskLevel(score)**: Determines risk level (low, medium, high, critical)
- **getLikelihoodLabel(likelihood)**: Returns likelihood description
- **getImpactLabel(impact)**: Returns impact description

#### TenantService
- **switchToTenantDatabase(tenant)**: Switches database connection for multi-tenancy
- **switchToCentralDatabase()**: Returns to central database
- **createTenantDatabase(tenant)**: Sets up tenant-specific database configuration

## 6. Data Model

### 6.1 Entity Relationship Diagram

```mermaid
erDiagram
    TENANT ||--o{ USER : has
    TENANT ||--o{ RISK : contains
    TENANT ||--o{ COMPLIANCE_FRAMEWORK : manages
    TENANT ||--o{ ISO_CONTROL : implements
    TENANT ||--o{ BUSINESS_IMPACT : analyzes
    TENANT ||--o{ INCIDENT : tracks
    TENANT ||--o{ ACTION_ITEM : manages
    TENANT ||--o{ DOCUMENT : stores
    
    USER ||--o{ RISK : creates
    USER ||--o{ INCIDENT : reports
    USER ||--o{ ACTION_ITEM : assigned_to
    USER ||--o{ DOCUMENT : uploads
    
    RISK ||--o{ RISK_COMPLIANCE_MAPPING : maps_to
    RISK ||--o{ RISK_CONTROL_MAPPING : controlled_by
    
    COMPLIANCE_FRAMEWORK ||--o{ COMPLIANCE_REQUIREMENT : contains
    COMPLIANCE_REQUIREMENT ||--o{ RISK_COMPLIANCE_MAPPING : mapped_from
    
    ISO_CONTROL ||--o{ RISK_CONTROL_MAPPING : controls
    
    DOCUMENT ||--o{ DOCUMENT_VERSION : versioned
    
    TENANT {
        uuid id PK
        string name
        string domain
        string database
        json settings
        boolean active
    }
    
    USER {
        uuid id PK
        uuid tenant_id FK
        string name
        string email
        string role
        timestamp email_verified_at
    }
    
    RISK {
        uuid id PK
        uuid tenant_id FK
        uuid user_id FK
        string title
        text description
        string category
        integer likelihood
        integer impact
        string status
        string treatment_option
        text treatment_plan
        date review_date
    }
    
    COMPLIANCE_FRAMEWORK {
        uuid id PK
        uuid tenant_id FK
        string name
        string abbreviation
        text description
        string version
        date effective_date
    }
    
    ISO_CONTROL {
        uuid id PK
        uuid tenant_id FK
        string control_id
        string title
        text description
        string category
        string implementation_status
        integer effectiveness_rating
    }
```

### 6.2 Database Schema (Key Tables)

```sql
-- Tenants table for multi-tenancy
CREATE TABLE tenants (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    domain VARCHAR(255) UNIQUE,
    database VARCHAR(255),
    settings JSON,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Users table with tenant isolation
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT UNSIGNED,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'manager', 'user') DEFAULT 'user',
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    UNIQUE KEY unique_email_per_tenant (tenant_id, email)
);

-- Risks table with scoring system
CREATE TABLE risks (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    likelihood INTEGER CHECK (likelihood BETWEEN 1 AND 5),
    impact INTEGER CHECK (impact BETWEEN 1 AND 5),
    status ENUM('identified', 'assessed', 'treated', 'monitored') DEFAULT 'identified',
    treatment_option ENUM('mitigate', 'accept', 'transfer', 'avoid'),
    treatment_plan TEXT,
    review_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Compliance frameworks
CREATE TABLE compliance_frameworks (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    abbreviation VARCHAR(50),
    description TEXT,
    version VARCHAR(50),
    effective_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- ISO Controls
CREATE TABLE iso_controls (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT UNSIGNED NOT NULL,
    control_id VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    implementation_status ENUM('not_implemented', 'planned', 'in_progress', 'implemented') DEFAULT 'not_implemented',
    effectiveness_rating INTEGER CHECK (effectiveness_rating BETWEEN 1 AND 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- Risk-Compliance mapping
CREATE TABLE risk_compliance_mappings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    risk_id BIGINT UNSIGNED NOT NULL,
    compliance_requirement_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risk_id) REFERENCES risks(id) ON DELETE CASCADE,
    FOREIGN KEY (compliance_requirement_id) REFERENCES compliance_requirements(id) ON DELETE CASCADE
);

-- Risk-Control mapping
CREATE TABLE risk_control_mappings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    risk_id BIGINT UNSIGNED NOT NULL,
    iso_control_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (risk_id) REFERENCES risks(id) ON DELETE CASCADE,
    FOREIGN KEY (iso_control_id) REFERENCES iso_controls(id) ON DELETE CASCADE
);
```

## 7. Deployment & Operations

### 7.1 Docker Configuration

The system uses Docker Compose for containerized deployment:

```yaml
# docker-compose.yml structure
services:
  app: # Laravel application
  web: # Nginx web server
  db: # MySQL database
  redis: # Redis cache (optional)
```

### 7.2 Environment Setup

1. **Prerequisites**: Docker, Docker Compose
2. **Quick Start**: 
   ```bash
   make setup  # Automated setup
   make start  # Start services
   ```
3. **Manual Setup**: Copy `.env.example` to `.env`, configure database settings, run migrations

### 7.3 Testing Framework

- **Unit Tests**: PHPUnit for model and service testing
- **Feature Tests**: Laravel HTTP testing for API endpoints
- **Test Coverage**: Risk management, compliance tracking, user management
- **Run Tests**: `make test` or `php artisan test`

### 7.4 Development Workflow

1. **Local Development**: Docker-based development environment
2. **Code Quality**: Laravel Pint for code formatting
3. **Database**: Migrations for schema changes, seeders for test data
4. **Documentation**: Comprehensive README, development guides

## 8. Security & Compliance

### 8.1 Multi-Tenant Security
- **Data Isolation**: Tenant-scoped queries, middleware-enforced boundaries
- **Authentication**: Laravel Sanctum, role-based access control
- **Authorization**: Filament policies, tenant-aware permissions

### 8.2 Risk Management Security
- **Risk Data**: Encrypted sensitive risk information
- **Document Security**: Access-controlled document storage
- **Audit Trails**: Comprehensive logging of risk management activities

### 8.3 Compliance Features
- **Framework Support**: GDPR, HIPAA, SOX, ISO 27001
- **Audit Readiness**: Automated compliance reporting
- **Data Retention**: Configurable retention policies

## 9. Performance & Scalability

### 9.1 Database Optimization
- **Indexing**: Optimized indexes for tenant-scoped queries
- **Query Optimization**: Eager loading, efficient relationships
- **Caching**: Redis integration for session and cache management

### 9.2 SaaS Scalability
- **Horizontal Scaling**: Multi-container deployment support
- **Database Scaling**: Tenant database isolation options
- **Load Balancing**: Nginx configuration for multiple app instances

## 10. Maintenance & Monitoring

### 10.1 System Monitoring
- **Health Checks**: Application and database health endpoints
- **Logging**: Structured logging with Laravel's logging system
- **Error Tracking**: Exception handling and reporting

### 10.2 Backup & Recovery
- **Database Backups**: Automated MySQL backup procedures
- **Document Backups**: File storage backup strategies
- **Disaster Recovery**: Multi-tenant recovery procedures

This documentation provides a comprehensive overview of the RiskWise IRM system, covering all aspects from business functionality to technical implementation details. The system is designed to be scalable, secure, and compliant with various regulatory frameworks while providing an intuitive user experience through the Filament admin interface.