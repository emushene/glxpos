# SaaS Manager Documentation

## Introduction

This application is the "SaaS Manager" for the GalaxyPOS system. It is a client-facing Laravel application that handles user registration, subscription plans, and the provisioning of new POS instances in the main GalaxyPOS application.

## Installation and Setup

1.  **Clone the repository** (or download the files).
2.  **Navigate to the `saas-manager` directory:**
    ```bash
    cd saas-manager
    ```
3.  **Install PHP dependencies:**
    ```bash
    composer install
    ```
4.  **Install JavaScript dependencies:**
    ```bash
    npm install
    ```
5.  **Create the environment file:**
    ```bash
    cp .env.example .env
    ```
6.  **Generate the application key:**
    ```bash
    php artisan key:generate
    ```
7.  **Configure the database:**

    Open the `.env` file and update the `DB_*` variables with your database credentials.

8.  **Configure the GalaxyPOS API:**

    Open the `.env` file and update the following variables with the details of your main GalaxyPOS application:

    ```
    GALAXYPOS_BASE_URL=http://your-galaxypos-app.com
    GALAXYPOS_API_TOKEN=your-secret-api-token
    ```

9.  **Run the database migrations and seeders:**
    ```bash
    php artisan migrate:fresh --seed
    ```

10. **Run the development servers:**

    You need to have two terminals open:

    *   **Terminal 1:** `npm run dev`
    *   **Terminal 2:** `php artisan serve`

## Architecture

### Key Components

*   **`GalaxyPOSService` (`app/Services/GalaxyPOSService.php`):** This class is responsible for all communication with the main GalaxyPOS application. It contains the `provisionTenantAndUser` method, which sends a `POST` request to the `/api/provision-tenant-and-user` endpoint of the GalaxyPOS application.

*   **`RegisterController` (`app/Http/Controllers/Auth/RegisterController.php`):** This controller has been modified to handle the creation of a `Tenant` when a new user registers. After creating the user and the tenant, it calls the `GalaxyPOSService` to provision the new POS instance.

*   **`Tenant` Model (`app/Models/Tenant.php`):** This model represents a tenant in the SaaS Manager application. It stores the subdomain, the IDs of the corresponding tenant and user in the GalaxyPOS application, and the provisioning status.

*   **`Plan` Model (`app/Models/Plan.php`):** This model represents a subscription plan. The plans are displayed on the "Our Plans" page.

### Database Schema

*   **`tenants` table:**
    *   `id`
    *   `user_id` (foreign key to `users` table)
    *   `subdomain`
    *   `galaxypos_tenant_id`
    *   `galaxypos_user_id`
    *   `pos_access_url`
    *   `pos_temporary_password`
    *   `provision_status`
    *   `provision_error`

*   **`plans` table:**
    *   `id`
    *   `name`
    *   `price`
    *   `description`

## Usage

1.  Access the application in your browser (usually at `http://127.0.0.1:8000`).
2.  Navigate to the "Register" page and create a new account.
3.  After registration, you will be redirected to the dashboard. The dashboard will show the provisioning status of your POS instance.
4.  Once the provisioning is complete, the dashboard will display a link to your POS instance and a temporary password.

## Integration with GalaxyPOS

The integration is triggered when a new user registers. Here is the flow:

1.  A new `User` is created in the `users` table.
2.  A new `Tenant` is created in the `tenants` table, associated with the new user.
3.  The `GalaxyPOSService->provisionTenantAndUser()` method is called.
4.  The service sends a `POST` request to the `GALAXYPOS_BASE_URL/api/provision-tenant-and-user` endpoint with the user's name, email, a temporary password, and the subdomain.
5.  The GalaxyPOS application receives the request, creates a new tenant and user in its own database, and returns the `galaxypos_tenant_id`, `galaxypos_user_id`, and `pos_access_url`.
6.  The `GalaxyPOSService` updates the `tenants` table in the SaaS Manager with the information received from the GalaxyPOS application.
