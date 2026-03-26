# Secure Cybersecurity Incident Reporting System (IRS)

A robust, multi-role incident management platform developed using **Laravel 12**, **Bootstrap 5.3**, and **Vanilla JavaScript**. This system emphasizes clean architecture, strict role-based access control, security, and an immutable audit trail.

## 🌟 Key Features

*   **Role-Based Access Control (RBAC):** Three distinct roles (`SuperAdmin`, `Admin`, `User`) managed natively through PHP Enums.
*   **Immutable Audit Trail:** All critical actions (creation, status updates, role changes) are asynchronously tracked to an immutable `audit_logs` table.
*   **Thin Controllers & Service-Repository Pattern:** Complex business logic is abstracted into Service classes (`IncidentService`, `UserService`), while database calls are abstracted into Repository interfaces, keeping controllers incredibly clean.
*   **Dynamic SVG/PDF Generation:** Instantly export incident data grids into structured PDFs utilizing `barryvdh/laravel-dompdf`.
*   **Security First:** Custom Middleware ensures strict route isolation. A `check.blocked` middleware immediately revokes session access for Suspended/Blocked users, triggering CSRF regeneration.

## 🛠 Tech Stack

*   **Backend:** PHP 8.2+ & Laravel 12.x
*   **Database:** MySQL / MariaDB (Strict relational integrity)
*   **Frontend UI:** Blade Templating Engine, Bootstrap 5.3 (CDN), Bootstrap Icons
*   **Export Tooling:** DOMPDF

---

## 🚀 Quick Setup & Installation

Please refer to [INSTALL.md](INSTALL.md) for detailed step-by-step installation instructions. 

**Short Version:**
```bash
# 1. Install dependencies
composer install

# 2. Setup Environment
cp .env.example .env
php artisan key:generate

# 3. Setup Database (Ensure your DB matches .env)
php artisan migrate --seed

# 4. Link Storage for Evidence uploads
php artisan storage:link

# 5. Serve locally
php artisan serve
```

## 🔐 Built-in User Accounts

The database comes pre-seeded with three default accounts for testing. All passwords are set to `password`.

| Role | Email Address | Description |
| :--- | :--- | :--- |
| **Super Admin** | `superadmin@example.com` | Full administrative access. Can oversee all users, block/unblock accounts, delete users, and view the global immutable Audit Log. |
| **Admin** | `admin@example.com` | Incident management capabilities. Can view all reported incidents, claim assignments, and update incident statuses towards resolution. |
| **User** | `user@example.com` | Standard user dashboard. Can report new incidents, attach evidentiary protocol files, and track the status of solely their own authored incidents. |

---

## 🏛 Architecture Highlights

### Enums for Data Integrity
Instead of arbitrary strings, this platform enforces logic using strongly typed PHP 8.1+ Enums:
*   `UserRole` (`user`, `admin`, `superadmin`)
*   `IncidentStatus` (`open`, `in_progress`, `resolved`, `closed`)
*   `IncidentPriority` (`low`, `medium`, `high`, `critical`)
*   `IncidentCategory` (`malware`, `phishing`, `data_breach`, `insider_threat`, `other`)

### Custom Interfaces & Blade Components
To reduce repetition and maintain DRY principles, UI elements like Status Badges, Statistical Widgets, Empty States, and Modal confirmations have been heavily modularized into standard `<x-component>` Blade directives.

## 📄 License
This system is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
