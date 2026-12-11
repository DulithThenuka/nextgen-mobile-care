# NextGen Mobile Care

**Premium Device Care. Next Generation Service.**

A lightweight PHP MVC web application for mobile device repair bookings, product catalog browsing, stock-aware order requests, customer inquiries, and an admin management dashboard.

## Features

- **Customer Storefront**: Home showcase, product catalog with search/category/sort filtering, product detail pages with stock status and WhatsApp inquiry link, repair booking form, order request flow, and contact form.
- **Admin Panel**: Authenticated dashboard with Chart.js analytics, low/out-of-stock alerts, product CRUD with validated image uploads, repair booking status updates, atomic order approval/rejection with stock deduction, and contact message inbox.
- **Security Controls**: PDO prepared statements, `password_hash()` / `password_verify()`, CSRF token verification on `POST` actions, strict image MIME/size validation, `ReflectionMethod` routing protection, and `HttpOnly` / `SameSite=Lax` sessions.

## Tech Stack

- PHP 8.x (PDO MySQL, `fileinfo`, `gd`)
- MySQL / MariaDB
- Apache (`mod_rewrite` enabled via `public/.htaccess`)
- Chart.js (admin dashboard)

## Project Structure

```text
app/
  controllers/   # MVC controllers (Home, Products, Bookings, OrderRequests, Contact, Admin)
  models/        # Database models using PDO
  views/         # PHP view templates and partials
config/
  config.php           # Environment / local config loader
  config.example.php   # Sample local config template
core/
  App.php              # Front controller & router
  Controller.php       # Base controller (sessions, CSRF, views/models)
  Database.php         # PDO wrapper with transactions
database/
  schema.sql           # MySQL database schema
public/
  .htaccess            # URL rewrite rules
  index.php            # Application entry point
  uploads/             # Product images
```

## Local Setup

1. **Database Setup**:
   Import [database/schema.sql](database/schema.sql) into MySQL/MariaDB.

2. **Configuration**:
   Copy `config/config.example.php` to `config/config.local.php` (gitignored) and set `URLROOT`, `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME`, or provide `APP_URL`, `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` as environment variables.

3. **Create an Admin User**:
   Generate a bcrypt hash locally with PHP CLI and insert into `admins`:
   ```bash
   php -r "echo password_hash('your-strong-password', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   ```sql
   INSERT INTO admins (username, password) VALUES ('admin', '<generated-hash>');
   ```

4. **Serve the App**:
   Point Apache's document root to `public/` (or access via `/nextgen-mobile-care-main/public` matching `URLROOT`) with `mod_rewrite` enabled.
