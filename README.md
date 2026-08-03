<div align="center">
  <h1>🏢 Multi-Tenant POS SaaS</h1>
  <p>An enterprise-grade, Multi-Tenant Point of Sale (POS) and Inventory Management system built with Laravel.</p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20.svg?style=for-the-badge&logo=laravel" alt="Laravel">
    <img src="https://img.shields.io/badge/PHP-8.3+-777BB4.svg?style=for-the-badge&logo=php" alt="PHP">
    <img src="https://img.shields.io/badge/Architecture-Multi--Tenant-blue.svg?style=for-the-badge" alt="Architecture">
    <img src="https://img.shields.io/badge/Database-MySQL-4479A1.svg?style=for-the-badge&logo=mysql" alt="MySQL">
  </p>
</div>

## 📖 Overview

**Multi-Tenant POS SaaS** is a robust, highly scalable Software as a Service platform designed for retail chains, franchises, and enterprise businesses. 

At its core, it implements a strict **Database-per-Tenant** architecture. This ensures absolute data isolation, enhanced security, and predictable performance scaling for each client (tenant) onboarded to the platform. 

Whether a tenant has a single storefront or a nationwide chain of supermarkets, this system handles hierarchical store management, real-time inventory synchronization, role-based access control, and seamless point-of-sale billing.

## ✨ Key Features

- **🛡️ True Multi-Tenancy (Database-per-Tenant)**
  - Complete data isolation: Every tenant receives their own dedicated database.
  - Custom domain/subdomain routing (`tenant.our-saas.com`).
  - Automated tenant provisioning and database migrations on the fly.
  
- **🛍️ Point of Sale (POS)**
  - Fast, responsive web-based billing interface.
  - Cart management, dynamic tax calculations, and discount rules.
  - Invoice and receipt generation.

- **📦 Advanced Inventory & Stock Management**
  - Real-time stock deductions with pessimistic locking (preventing race conditions during concurrent checkouts).
  - Inter-store stock transfers and adjustments.
  - Purchase orders and supplier management.

- **👥 Role-Based Access Control (RBAC)**
  - **Super Admin**: Manages the SaaS platform, tenants, and infrastructure.
  - **Head Office**: Full access to all stores under a specific tenant.
  - **Store Manager**: Scoped access restricted to their assigned store.
  - **Cashier**: Restricted to POS billing and basic customer lookup.

## 🏗️ System Architecture

### Central Database vs. Tenant Databases

To guarantee data integrity and compliance, the application splits data into two contexts:

1. **Central Database (`central_db`)**: 
   Manages the SaaS infrastructure. Contains the `tenants` and `domains` tables. It tracks *who* the clients are but knows nothing about their business data.
2. **Tenant Databases (`tenant_uuid`)**:
   Automatically generated upon tenant registration. Contains all business logic tables: `users`, `stores`, `products`, `sales`, `inventory`, etc.

```text
central_db (SaaS Platform)
│
├── tenant_1_db (e.g., D-Mart)
│   ├── Store 1 (Delhi)
│   └── Store 2 (Mumbai)
│
├── tenant_2_db (e.g., Vishal Mega Mart)
│   └── Store 1 (Jaipur)
│
└── tenant_3_db (e.g., Local Grocery)
```

### Technical Highlights & Engineering Decisions

- **Concurrency & Race Conditions**: Inventory deduction utilizes database-level pessimistic locking (`lockForUpdate()`) and atomic operations to guarantee that highly concurrent sales do not result in negative stock.
- **Service Repository Pattern**: Decouples complex business logic (like checkout flows and stock adjustments) from controllers, ensuring code is testable and maintainable.
- **Job Queues**: Heavy operations, such as generating monthly financial reports or sending bulk invoices, are offloaded to Redis/Database queues.
- **Dynamic Database Connections**: Seamlessly switches the active PDO connection based on the resolved tenant domain via middleware.

## 🚀 Getting Started (Local Development)

### Prerequisites

- PHP 8.3 or higher
- Composer
- MySQL 8.0+
- Node.js & NPM

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/multi-tenant-pos-saas.git
   cd multi-tenant-pos-saas
   ```

2. **Install PHP and Node dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Update your `.env` to configure your `DB_DATABASE` (this will act as your central database).*

4. **Run Central Migrations**
   ```bash
   php artisan migrate
   ```

5. **Build Frontend Assets**
   ```bash
   npm run build
   ```

6. **Serve the Application**
   ```bash
   php artisan serve
   ```
   *For multi-tenancy testing locally, you may need to update your OS `hosts` file to map tenant subdomains (e.g., `tenant1.localhost`) to `127.0.0.1`.*

## ☁️ Cloud Deployment readiness (AWS / GCP)

This application is engineered to be cloud-native and easily deployable to modern infrastructure like AWS (EC2/RDS) or Google Cloud Platform (Compute Engine/Cloud SQL).

- **Database**: Recommended to use AWS RDS or GCP Cloud SQL. The system dynamically creates databases on the same RDS instance for new tenants. Ensure your database user has `CREATE DATABASE` privileges.
- **Queues**: Ready for AWS SQS or Redis for handling asynchronous tasks.
- **Storage**: Configured for AWS S3 to store tenant-specific uploads (logos, product images) with isolated directories.
- **Routing**: Ensure your load balancer (AWS ALB / GCP Load Balancing) is configured to forward wildcard subdomains (`*.yourdomain.com`) to the application instance.

---
*Built with ❤️ for scalable retail operations.*
