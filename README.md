# Employee Management SaaS (Laravel)

A Laravel-based Employee Management System built as a SaaS-style application
with strict company-level data isolation.

---

## Features

- Multi-company (company_id based isolation)
- Company Management
- Employee Management
- Attendance Management
  - One clock-in per day
  - Clock-out only after clock-in
  - Automatic working hours calculation
- Leave Management
  - Leave types
  - Date range selection
  - Approval workflow (pending / approved / rejected)
- Clean Bootstrap-based UI

---

## Tech Stack

- Laravel
- PHP 8+
- MySQL
- Blade Templates
- Bootstrap 5

---

## Setup Instructions

Follow these steps to run the project locally.

### 1. Clone the Repository


git clone https://github.com/kushsandy/employee-management-saas.git
cd employee-management-saas

### 2. Install Dependencies

composer install

### 3. Environment Configuration

Create .env file from example:  cp .env.example .env

Generate application key:  php artisan key:generate

### 4. Database Configuration

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=root
DB_PASSWORD=

### 5. Run Database Migrations

php artisan migrate

### 6. Start the Development Server

php artisan serve

###  Usage Notes
---
Create a Company first

Employees must belong to a company

Attendance follows business rules (one clock-in/day)

Leave approval updates status in real time

Pagination applied where applicable.
---

###  Security Notes
---
.env file is intentionally excluded from the repository

.env.example is provided for configuration reference

No sensitive credentials are committed.
---

###  Author

Kushal Samanta

###  License

This project is for educational purposes.
