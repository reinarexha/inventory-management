# Inventory Management System

A university-style Inventory Management System for small businesses. It uses HTML, CSS, JavaScript, PHP OOP, and MySQL.

## Features

- Login and logout with hashed passwords
- Admin and User roles
- Dashboard statistics and recent activity
- Product CRUD with search and category filter
- Category CRUD
- Stock quantity updates with inventory history
- Current stock and low-stock reports with print support
- Admin user management and deactivation
- Session protection, input validation, prepared statements, and escaped output

## Setup

1. Copy this folder into your PHP server directory, for example `htdocs/inventory system`.
2. Create the database by importing `database/schema.sql` in phpMyAdmin or MySQL.
3. Edit `config/config.php` if your MySQL username, password, database name, or `BASE_URL` is different.
4. Open `http://localhost/inventory%20system/` in the browser.

## Demo Accounts

- Admin: `admin@example.com` / `admin123`
- User: `user@example.com` / `user123`

## Project Structure

- `config/` database and app constants
- `classes/` OOP classes for database, auth, users, products, categories, inventory, and reports
- `includes/` shared bootstrap and layout
- `pages/` protected application pages
- `assets/css/` styling
- `assets/js/` JavaScript interactions and chart
- `database/` SQL schema and seed data
