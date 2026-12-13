# NutriTunsi

**NutriTunsi** is a modular web platform dedicated to Tunisian nutrition, local terroir products, recipe discovery, smart kitchen inventory, weekly meal planning, and anti-food-waste initiatives.

Built with **PHP (PDO)**, **MySQL**, **Vanilla JavaScript**, and **CSS** (with full **French / English / Arabic** multilingual & RTL support), the platform is organized into **six independent microservices/modules**, each with its own MVC structure and its own dedicated MySQL database.

---

## Architecture & Independent Modules

Each module operates independently with zero cross-database foreign keys:

| Module | Folder | Independent Database | Key Features |
| :--- | :--- | :--- | :--- |
| **Users** | `Users/` | `users_db` | Authentication, registration, user profiles, preferences, notifications, reports, audit logs, and admin back-office |
| **Recipes** | `Recipes/` | `recipes_db` | Tunisian & healthy recipes catalog, detailed recipe views, favorites, and recipe management back-office |
| **Products** | `Products/` | `products_db` | Tunisian terroir products catalog, seasonal calendar, and local producers directory |
| **Inventory** | `Inventory/` | `inventory_db` | Kitchen/pantry inventory tracking, expiration alerts, and ingredient-to-recipe matching |
| **Anti-Gaspillage** | `Anti_Gaspillage/` | `waste_db` | Anti-food-waste offers, eco challenges, and basket reservations |
| **Meal Planner** | `Meal_Planner/` | `meal_planner_db` | Weekly meal planning and automated shopping list generation |

---

## Technologies

- **Backend:** PHP 8+ (strict types, PDO with prepared statements, session management, CSRF protection)
- **Databases:** 6 independent MySQL / MariaDB databases (`utf8mb4_unicode_ci`)
- **Frontend:** HTML5, CSS3 (modular stylesheets + RTL support), Vanilla JavaScript (`ApiClient`, `i18n`)
- **Localization:** Multilingual support in French (`fr`), English (`en`), and Arabic (`ar` with RTL layout)

---

## Installation & Setup (XAMPP / Local MySQL)

### 1. Prerequisites
- **XAMPP** (or Apache + PHP 8.0+ + MySQL / MariaDB)

### 2. Clone the Repository
Place the project in your web server root (e.g. `C:\xampp\htdocs\nutritunsi` on Windows or `/var/www/html/nutritunsi` on Linux):

```bash
git clone https://github.com/Jojo622bdkd/NutriTunsi.git nutritunsi
cd nutritunsi
```

### 3. Import the Six Independent Databases
Each module includes a consolidated, idempotent `models/schema.sql` file containing its database creation, table schemas, and safe seed data. Import all six schemas into MySQL (via **phpMyAdmin** or the **MySQL CLI**):

```bash
mysql -u root -p < Users/models/schema.sql
mysql -u root -p < Recipes/models/schema.sql
mysql -u root -p < Products/models/schema.sql
mysql -u root -p < Inventory/models/schema.sql
mysql -u root -p < Anti_Gaspillage/models/schema.sql
mysql -u root -p < Meal_Planner/models/schema.sql
```

### 4. Configure Environment Variables (Optional)
Each module's `config.php` loads an optional `.env` file in its own module directory (e.g., `Users/.env`, `Recipes/.env`, etc.) and defaults to standard local XAMPP settings (`127.0.0.1:3306`, user `root`, empty password).

If your MySQL setup uses a password or custom host/port, create a `.env` file inside each module folder (never commit `.env` files):

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=users_db
DB_USER=root
DB_PASS=your_mysql_password
```

*(Set `DB_NAME` to the respective module database: `users_db`, `recipes_db`, `products_db`, `inventory_db`, `waste_db`, or `meal_planner_db`.)*

### 5. Run the Application
Start **Apache** and **MySQL** in XAMPP, then open any module in your browser:

- Users: `http://localhost/nutritunsi/Users/views/FrontOffice/index.php`
- Recipes: `http://localhost/nutritunsi/Recipes/views/FrontOffice/index.php`
- Products: `http://localhost/nutritunsi/Products/views/FrontOffice/index.php`
- Inventory: `http://localhost/nutritunsi/Inventory/views/FrontOffice/index.php`
- Anti-Gaspillage: `http://localhost/nutritunsi/Anti_Gaspillage/views/FrontOffice/index.php`
- Meal Planner: `http://localhost/nutritunsi/Meal_Planner/views/FrontOffice/index.php`

---

## Security Notes

- Sensitive files (`.env`, credentials, private keys, logs) are excluded via `.gitignore`.
- Database queries use PDO prepared statements (`ATTR_EMULATE_PREPARES => false`).
- Forms and API endpoints use CSRF tokens and `HttpOnly` session cookies.
