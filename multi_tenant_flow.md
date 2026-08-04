# Multi-Tenant POS SaaS: Architecture & Data Flow

This document explains the complete lifecycle of how tenants are created, how routes are isolated, and how dynamic database switching occurs. This is an excellent reference for explaining the architecture during an interview.

---

## 1. Central SaaS Management Flow (Super Admin)

When the SaaS owner (Super Admin) manages the platform, they interact exclusively with the **Central Database**.

### Step-by-Step Flow:
1. **Access**: The Super Admin visits the central domain (e.g., `saas-pos.com` or `localhost`).
2. **Routing**: Laravel checks `routes/web.php`. We restrict these routes to only execute if the request is coming from the central domain.
3. **Middleware**: Standard `auth` middleware checks if the Super Admin is logged in.
4. **Tenant Creation**: 
   - The Admin fills out the "Add New Tenant" form (e.g., Company: D-Mart, Domain: `dmart.saas-pos.com`).
   - The `TenantManagementController` calls `Tenant::create()`.
5. **The Magic (Event Listeners)**:
   Behind the scenes, `stancl/tenancy` uses an event-driven architecture. When a tenant is created, the following jobs run automatically:
   - `CreateDatabase`: Executes `CREATE DATABASE tenant_dmart;` on the MySQL server.
   - `MigrateDatabase`: Automatically runs all migration files located in `database/migrations/tenant/` against the newly created database.
   - `SeedDatabase` (Optional): Seeds default roles (Store Manager, Cashier) into the new database.
   - `CreateDomain`: Associates `dmart.saas-pos.com` with this tenant in the central database.

> [!TIP]
> **Interview Point:** Explain that tenant creation is **event-driven**. We don't write manual SQL to create databases in the controller; the package listens to the `TenantCreated` event and handles infrastructure provisioning asynchronously.

---

## 2. Tenant Request & Database Switching Flow

This is the most critical part of the architecture: how the system knows which database to connect to when a customer or cashier accesses the app.

### Sequence Diagram

```mermaid
sequenceDiagram
    participant User as Browser (dmart.localhost)
    participant Route as Laravel Router
    participant Middleware as InitializeTenancyByDomain
    participant Central as Central DB
    participant Core as Tenancy Bootstrapper
    participant TenantDB as Tenant Database
    
    User->>Route: GET /pos (dmart.localhost/pos)
    Route->>Middleware: Trigger Middleware
    Middleware->>Central: SELECT tenant_id FROM domains WHERE domain = 'dmart.localhost'
    Central-->>Middleware: Returns tenant_id ('dmart')
    Middleware->>Core: tenancy()->initialize($tenant)
    Core->>Core: Change DB connection config to 'tenant_dmart'
    Core->>Core: Prefix Cache & Filesystem paths with 'tenant_dmart'
    Core-->>Route: Initialization Complete
    Route->>TenantDB: Controller queries Product::all()
    TenantDB-->>Route: Returns data from D-Mart's database
    Route-->>User: Renders POS View
```

### Step-by-Step Process:

1. **The Request**: A user visits `http://dmart.localhost/pos`.
2. **Route Resolution**: Laravel looks at `routes/tenant.php`. This file is wrapped in a special middleware array.
3. **Middleware Execution (`InitializeTenancyByDomain`)**:
   - The middleware inspects the `Host` header of the HTTP request (`dmart.localhost`).
   - It queries the **Central Database**'s `domains` table to find which tenant owns this domain.
4. **Context Switching**:
   - Once the tenant is identified, the middleware calls `tenancy()->initialize($tenant)`.
   - **Database Switch**: Laravel's default database configuration (`config('database.connections.tenant')`) is dynamically modified in memory. The database name is swapped to the tenant's specific database (e.g., `tenant_dmart`).
   - **Cache & Storage Switch**: The cache prefix and local storage paths (`storage/app/tenants/dmart/`) are also dynamically updated so tenants don't overwrite each other's uploaded files (like logos) or see each other's cached data.
5. **App Execution**:
   - Now, the request proceeds to the `POSController`.
   - When the controller calls `Product::all()`, Laravel's Eloquent ORM naturally uses the active database connection. Because the middleware switched it to `tenant_dmart`, the query executes on the tenant's database. No central data is touched.

> [!IMPORTANT]
> **Data Isolation Security:** Because the database switch happens at the very top level (Middleware) before any controllers run, a developer cannot accidentally leak data. `Product::all()` will *only* ever query the current tenant's database.

---

## 3. Separation of Routes

To ensure Central and Tenant logics never mix, routes are strictly separated:

- **`routes/web.php`**: Handled by standard Laravel logic. We wrap these routes in a `Route::domain(...)` block containing only our central domains (e.g., `localhost`, `saas-pos.com`). 
- **`routes/tenant.php`**: Loaded by the `TenantRouteServiceProvider`. These routes are completely hidden from the central domain and are protected by the `InitializeTenancyByDomain` middleware.

If someone tries to access `/pos` on the central domain, they will get a 404. If they try to access `/tenants` (Admin dashboard) on a tenant domain, they will get a 404. This provides strong boundary isolation.

---

## 4. Test Credentials for Demo

If you want to demonstrate the application flow live during an interview, use these pre-seeded credentials:

### Central SaaS Management (Super Admin)
- **URL**: `http://localhost/` (or your central domain)
- **Email**: `superadmin@pos.com`
- **Password**: `password`

### Tenant 1 (D-Mart)
- **URL**: `http://dmart.localhost/`
- **Head Office Admin**: `headoffice@dmart.com` / `password`
- **Store Manager (Chandigarh)**: `manager.chandigarh@dmart.com` / `password`
- **Cashier (Chandigarh)**: `cashier.chandigarh@dmart.com` / `password`

### Tenant 2 (Vishal Mega Mart)
- **URL**: `http://vishal.localhost/`
- **Head Office Admin**: `headoffice@vishal.com` / `password`
- **Store Manager (Panchkula)**: `manager.panchkula-vishal@vishal.com` / `password`
- **Cashier (Panchkula)**: `cashier.panchkula-vishal@vishal.com` / `password`
