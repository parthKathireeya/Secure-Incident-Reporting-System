# Installation Guide

Follow these steps to deploy the **Secure Incident Reporting System (IRS)** locally.

### Prerequisites
- **PHP** >= 8.2 (With extensions: `dom`, `curl`, `mbstring`, `zip`, `pdo_mysql`)
- **Composer** (v2.x)
- **MySQL/MariaDB** database server
- **Node.js & NPM** (Optional - if compiling frontend assets later)

---

### Step 1: Clone & Install Dependencies
First, navigate to your desired directory (e.g., `C:\xampp\htdocs`) and clone the project, or copy the codebase in. Once inside the project root, run Composer:

```bash
cd irs
composer install
```

### Step 2: Environment Configuration
Copy the framework's `.env.example` file to create a `.env` specific to your local machine.

**(Windows / PowerShell)**
```powershell
cp .env.example .env
```

Open `.env` and configure your database parameters. If using XAMPP, it typically looks like this:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=irs
DB_USERNAME=root
DB_PASSWORD=
```
*Note: Make sure to actually create an empty database named `irs` in your MySQL server (e.g., via phpMyAdmin).*

### Step 3: Application Keys & Migrations
Generate the robust encryption key for Laravel:
```bash
php artisan key:generate
```

Then, migrate the database structure and seed the primary test accounts:
```bash
php artisan migrate --seed
```
*This command pushes all Tables, foreign keys, and default User Identities into your database.*

### Step 4: Storage Linking
Incidents allow for evidentiary file attachments. To ensure these files are publicly accessible in the browser, you must create a standard symbolic link mapping `storage/app/public` to `public/storage`:
```bash
php artisan storage:link
```

### Step 5: Boot Application
Start Laravel's local development server:
```bash
php artisan serve
```

You can now visit **`http://127.0.0.1:8000`** in your browser.

---

### Troubleshooting
- **Missing DOMPDF Extension Alert**: If Composer complains about `barryvdh/laravel-dompdf` requiring certain PHP extensions, ensure your `php.ini` has `extension=gd` and `extension=zip` uncommented.
- **Symlink Errors on Windows**: Ensure you execute `php artisan storage:link` inside an Administrator-level terminal prompt.
- **500 Server Error on First Boot**: Re-verify that `.env` is fully populated and you executed `php artisan key:generate`.
