# Expense Tracker Web App

A simple web-based CRUD application to record and manage daily expenses with user authentication.

## Technologies Used
- **Frontend:** HTML, CSS, JavaScript (Vanilla)
- **Backend:** PHP (PDO)
- **Database:** PostgreSQL
- **Version Control:** Git / GitHub

---

## Project Structure

```
expense-tracker/
├── index.php              # Main dashboard (protected)
├── login.php              # Login & Register page
├── database.sql           # PostgreSQL schema + sample data
├── includes/
│   ├── db.php             # Database connection (PDO)
│   └── auth.php           # Session helpers
├── api/
│   ├── auth.php           # Login / Register / Logout API
│   └── expenses.php       # Expenses CRUD API
├── css/
│   └── style.css          # Stylesheet
└── js/
    └── app.js             # Client-side JavaScript
```

---

## Setup Instructions

### 1. Requirements
- PHP 7.4+ with `pdo_pgsql` extension enabled
- PostgreSQL 12+
- Local server (XAMPP, Laragon, or PHP built-in server)

### 2. Create the Database

```bash
psql -U postgres -c "CREATE DATABASE expense_tracker;"
psql -U postgres -d expense_tracker -f database.sql
```

### 3. Configure DB Credentials

Edit `includes/db.php`:

```php
define('DB_USER', 'postgres');       // your PostgreSQL username
define('DB_PASS', 'your_password');  // your PostgreSQL password
```

### 4. Run the App

```bash
cd expense-tracker
php -S localhost:8000
```

Open: http://localhost:8000

---

## Sample Login

| Field    | Value            |
|----------|------------------|
| Email    | juan@email.com   |
| Password | password123      |

---

## Features
- Register and login with hashed passwords (bcrypt)
- Each user sees only their own expenses
- Add, View, Edit, Delete expenses (full CRUD)
- Summary: total spent, total records, average
- Spending breakdown by category with bar chart
- Session-based authentication
