# RiskWise IRM System - Technical Architecture Document

## 1. Architecture Design

```mermaid
graph TD
    A[User Browser] --> B[Nginx Web Server]
    B --> C[Laravel Application]
    C --> D[Filament Admin Panel]
    C --> E[Multi-Tenant Middleware]
    E --> F[MySQL Database]
    C --> G[File Storage System]
    C --> H[Service Layer]
    
    subgraph "Frontend Layer"
        D[Filament 3 Admin Panel]
        I[Blade Templates]
        J[Alpine.js Components]
    end
    
    subgraph "Application Layer"
        C[Laravel 10 Framework]
        E[Tenant Middleware]
        K[Authentication Layer]
    end
    
    subgraph "Service Layer"
        H1[RiskScoringService]
        H2[TenantService]
    end
    
    subgraph "Data Layer"
        F[MySQL Database]
        G[File Storage]
        L[Redis Cache]
    end
    
    subgraph "Container Layer"
        M[Docker Containers]
        N[Docker Compose]
    end
```

## 2. Technology Description

- **Frontend**: Filament 3 + Laravel Blade + Alpine.js + Tailwind CSS
- **Backend**: Laravel 10 (PHP 8.1+) + MySQL 8.0
- **Containerization**: Docker + Docker Compose + Nginx
- **Authentication**: Laravel Sanctum + Built-in Laravel Auth
- **Admin Panel**: Filament 3 with custom resources
- **Caching**: Redis (optional)

## 3. Route Definitions

| Route | Purpose |
|-------|---------|
| /admin | Filament admin panel dashboard |
| /admin/login | Administrative authentication |
| /admin/tenants | Tenant management (super admin only) |
| /admin/risks | Risk register and management |
| /admin/compliance-frameworks | Compliance framework administration |
| /admin/compliance-requirements | Compliance requirement tracking |
| /admin/iso-controls | ISO 27001 control management |
| /admin/business-impacts | Business impact analysis |
| /admin/incidents | Incident reporting and tracking |
| /admin/action-items | Action item management |
| /admin/documents | Document repository |
| /api/auth/login | API authentication endpoint |
| /api/risks | RESTful risk management API |
| /api/tenants/{tenant}/switch | Tenant context switching |

## 4. API Definitions

### 4.1 Authentication API

**User Authentication**
```
POST /api/auth/login
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|------------|------------|-------------|
| email | string | true | User email address |
| password | string | true | User password |
| tenant_id | integer | false | Specific tenant context |

Response:
| Param Name | Param Type | Description |
|------------|------------|-------------|
| success | boolean | Authentication status |
| token | string | Sanctum API token |
| user | object | User information |
| tenant | object | Tenant information |

Example Request:
```json
{
  "email": "admin@example.com",
  "password": "password123",
  "tenant_id": 1
}
```

Example Response:
```json
{
  "success": true,
  "token": "1|abc123def456...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "admin@example.com",
    "role": "admin"
  },
  "tenant": {
    "id": 1,
    "name": "Acme Corporation",
    "domain": "acme.riskwise.com"
  }
}
```

### 4.2 Risk Management API

**Create Risk**
```
POST /api/risks
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|------------|------------|-------------|
| title | string | true | Risk title |
| description | text | false | Risk description |
| category | string | false | Risk category |
| likelihood | integer | true | Likelihood score (1-5) |
| impact | integer | true | Impact score (1-5) |
| treatment_option | string | false | Treatment strategy |

Response:
| Param Name | Param Type | Description |
|------------|------------|-------------|
| id | integer | Risk ID |
| score | integer | Calculated risk score (1-25) |
| risk_level | string | Risk level (low/medium/high/critical) |
| created_at | timestamp | Creation timestamp |

**Get Risk List**
```
GET /api/risks
```

Query Parameters:
| Param Name | Param Type | Description |
|------------|------------|-------------|
| category | string | Filter by risk category |
| risk_level | string | Filter by risk level |
| status | string | Filter by risk status |
| page | integer | Pagination page number |
| per_page | integer | Items per page (max 100) |

### 4.3 Tenant Management API

**Switch Tenant Context**
```
POST /api/tenants/{tenant}/switch
```

Request:
| Param Name | Param Type | isRequired | Description |
|------------|------------|------------|-------------|
| tenant_id | integer | true | Target tenant ID |

Response:
| Param Name | Param Type | Description |
|------------|------------|-------------|
| success | boolean | Switch operation status |
| tenant | object | New tenant context |
| message | string | Operation result message |

### 4.4 Compliance API

**Get Compliance Status**
```
GET /api/compliance/status
```

Response:
| Param Name | Param Type | Description |
|------------|------------|-------------|
| frameworks | array | List of compliance frameworks |
| overall_score | float | Overall compliance percentage |
| requirements_met | integer | Number of requirements satisfied |
| total_requirements | integer | Total compliance requirements |

## 5. Server Architecture Diagram

```mermaid
graph TD
    A[HTTP Request] --> B[Nginx Load Balancer]
    B --> C[Laravel Application]
    
    subgraph "Application Server"
        C --> D[Route Handler]
        D --> E[Middleware Stack]
        E --> F[Controller Layer]
        F --> G[Service Layer]
        G --> H[Repository Layer]
        H --> I[Model Layer]
    end
    
    subgraph "Middleware Stack"
        E1[Authentication]
        E2[Tenant Resolution]
        E3[CORS]
        E4[Rate Limiting]
    end
    
    subgraph "Service Layer"
        G1[RiskScoringService]
        G2[TenantService]
        G3[ComplianceService]
        G4[DocumentService]
    end
    
    subgraph "Data Layer"
        I --> J[(MySQL Database)]
        I --> K[File Storage]
        I --> L[(Redis Cache)]
    end
    
    E --> E1
    E1 --> E2
    E2 --> E3
    E3 --> E4
    
    G --> G1
    G --> G2
    G --> G3
    G --> G4
```

## 6. Data Model

### 6.1 Core Entity Relationships

```mermaid
erDiagram
    TENANT ||--o{ USER : contains
    TENANT ||--o{ RISK : manages
    TENANT ||--o{ COMPLIANCE_FRAMEWORK : implements
    TENANT ||--o{ ISO_CONTROL : maintains
    TENANT ||--o{ BUSINESS_IMPACT : analyzes
    TENANT ||--o{ INCIDENT : tracks
    TENANT ||--o{ ACTION_ITEM : assigns
    TENANT ||--o{ DOCUMENT : stores
    
    USER ||--o{ RISK : creates
    USER ||--o{ INCIDENT : reports
    USER ||--o{ ACTION_ITEM : owns
    USER ||--o{ DOCUMENT : uploads
    
    RISK ||--o{ RISK_COMPLIANCE_MAPPING : maps
    RISK ||--o{ RISK_CONTROL_MAPPING : controls
    
    COMPLIANCE_FRAMEWORK ||--o{ COMPLIANCE_REQUIREMENT : defines
    COMPLIANCE_REQUIREMENT ||--o{ RISK_COMPLIANCE_MAPPING : requires
    
    ISO_CONTROL ||--o{ RISK_CONTROL_MAPPING : mitigates
    
    DOCUMENT ||--o{ DOCUMENT_VERSION : versions
    
    TENANT {
        bigint id PK
        string name
        string domain
        string database
        json settings
        boolean active
        timestamp created_at
        timestamp updated_at
    }
    
    USER {
        bigint id PK
        bigint tenant_id FK
        string name
        string email
        string password_hash
        enum role
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }
    
    RISK {
        bigint id PK
        bigint tenant_id FK
        bigint user_id FK
        string title
        text description
        string category
        integer likelihood
        integer impact
        enum status
        enum treatment_option
        text treatment_plan
        date review_date
        timestamp created_at
        timestamp updated_at
    }
```

### 6.2 Data Definition Language

**Tenants Table**
```sql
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

-- Indexes
CREATE INDEX idx_tenants_domain ON tenants(domain);
CREATE INDEX idx_tenants_active ON tenants(active);

-- Initial data
INSERT INTO tenants (name, domain, database, active) VALUES
('Demo Tenant', 'demo.riskwise.com', 'riskwise_demo', TRUE),
('Acme Corporation', 'acme.riskwise.com', 'riskwise_acme', TRUE);
```

**Users Table**
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'manager', 'user') DEFAULT 'user',
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- Indexes
CREATE UNIQUE INDEX idx_users_email_tenant ON users(email, tenant_id);
CREATE INDEX idx_users_tenant_id ON users(tenant_id);
CREATE INDEX idx_users_role ON users(role);

-- Initial admin user
INSERT INTO users (tenant_id, name, email, password, role, email_verified_at) VALUES
(1, 'System Administrator', 'admin@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW());
```

**Risks Table**
```sql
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

-- Indexes
CREATE INDEX idx_risks_tenant_id ON risks(tenant_id);
CREATE INDEX idx_risks_user_id ON risks(user_id);
CREATE INDEX idx_risks_category ON risks(category);
CREATE INDEX idx_risks_status ON risks(status);
CREATE INDEX idx_risks_likelihood_impact ON risks(likelihood, impact);
CREATE INDEX idx_risks_review_date ON risks(review_date);

-- Sample risk data
INSERT INTO risks (tenant_id, user_id, title, description, category, likelihood, impact, status) VALUES
(1, 1, 'Data Breach Risk', 'Risk of unauthorized access to customer data', 'Security', 3, 5, 'identified'),
(1, 1, 'System Downtime', 'Risk of critical system unavailability', 'Operational', 2, 4, 'assessed');
```

**Compliance Frameworks Table**
```sql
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

-- Indexes
CREATE INDEX idx_compliance_frameworks_tenant_id ON compliance_frameworks(tenant_id);
CREATE INDEX idx_compliance_frameworks_abbreviation ON compliance_frameworks(abbreviation);

-- Standard compliance frameworks
INSERT INTO compliance_frameworks (tenant_id, name, abbreviation, description, version) VALUES
(1, 'General Data Protection Regulation', 'GDPR', 'EU data protection regulation', '2018'),
(1, 'Health Insurance Portability and Accountability Act', 'HIPAA', 'US healthcare data protection', '1996'),
(1, 'Sarbanes-Oxley Act', 'SOX', 'US financial reporting requirements', '2002');
```

**ISO Controls Table**
```sql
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

-- Indexes
CREATE INDEX idx_iso_controls_tenant_id ON iso_controls(tenant_id);
CREATE INDEX idx_iso_controls_control_id ON iso_controls(control_id);
CREATE INDEX idx_iso_controls_category ON iso_controls(category);
CREATE INDEX idx_iso_controls_status ON iso_controls(implementation_status);

-- Sample ISO 27001 controls
INSERT INTO iso_controls (tenant_id, control_id, title, description, category, implementation_status) VALUES
(1, 'A.5.1.1', 'Information Security Policy', 'Policies for information security', 'Information Security Policies', 'implemented'),
(1, 'A.6.1.1', 'Information Security Roles and Responsibilities', 'Assignment of information security responsibilities', 'Organization of Information Security', 'in_progress'),
(1, 'A.8.1.1', 'Inventory of Assets', 'Assets associated with information and information processing facilities', 'Asset Management', 'planned');
```

**Business Impacts Table**
```sql
CREATE TABLE business_impacts (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    tenant_id BIGINT UNSIGNED NOT NULL,
    process_name VARCHAR(255) NOT NULL,
    process_description TEXT,
    criticality_level ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    rto_hours INTEGER, -- Recovery Time Objective in hours
    rpo_hours INTEGER, -- Recovery Point Objective in hours
    financial_impact DECIMAL(15,2),
    operational_impact TEXT,
    reputational_impact TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- Indexes
CREATE INDEX idx_business_impacts_tenant_id ON business_impacts(tenant_id);
CREATE INDEX idx_business_impacts_criticality ON business_impacts(criticality_level);

-- Sample business impact data
INSERT INTO business_impacts (tenant_id, process_name, process_description, criticality_level, rto_hours, rpo_hours, financial_impact) VALUES
(1, 'Customer Order Processing', 'Online order processing system', 'critical', 2, 1, 50000.00),
(1, 'Email Communications', 'Internal and external email system', 'high', 8, 4, 10000.00);
```

## 7. Service Layer Architecture

### 7.1 RiskScoringService

```php
class RiskScoringService
{
    /**
     * Calculate risk score using likelihood × impact matrix
     * Returns score from 1-25 scale
     */
    public function calculateRiskScore(int $likelihood, int $impact): int
    {
        return $likelihood * $impact;
    }
    
    /**
     * Determine risk level based on calculated score
     * Critical: 16-25, High: 9-15, Medium: 4-8, Low: 1-3
     */
    public function getRiskLevel(int $score): string
    {
        return match(true) {
            $score >= 16 => 'critical',
            $score >= 9 => 'high', 
            $score >= 4 => 'medium',
            default => 'low'
        };
    }
}
```

### 7.2 TenantService

```php
class TenantService
{
    /**
     * Switch database connection to tenant-specific database
     */
    public function switchToTenantDatabase(Tenant $tenant): void
    {
        DB::purge('tenant');
        config(['database.connections.tenant.database' => $tenant->database]);
        DB::setDefaultConnection('tenant');
    }
    
    /**
     * Return to central database connection
     */
    public function switchToCentralDatabase(): void
    {
        DB::setDefaultConnection('mysql');
    }
}
```

## 8. Security Architecture

### 8.1 Multi-Tenant Security Model

- **Tenant Isolation**: Database-level isolation with tenant-scoped queries
- **Authentication**: Laravel Sanctum for API tokens, session-based for web
- **Authorization**: Role-based access control (Admin, Manager, User)
- **Data Protection**: Encrypted sensitive data, secure file storage

### 8.2 API Security

- **Rate Limiting**: Configurable rate limits per endpoint
- **CORS**: Cross-origin resource sharing configuration
- **Input Validation**: Laravel form request validation
- **SQL Injection Prevention**: Eloquent ORM with parameterized queries

### 8.3 Compliance Security

- **Audit Logging**: Comprehensive activity logging
- **Data Retention**: Configurable retention policies
- **Access Controls**: Granular permission system
- **Encryption**: At-rest and in-transit data encryption

This technical architecture document provides detailed implementation guidance for developers working with the RiskWise IRM system, covering all aspects from API design to database schema and security considerations.