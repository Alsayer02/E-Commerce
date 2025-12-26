
# 🛒 Enterprise E-Commerce Management System

A comprehensive, scalable backend solution for modern e-commerce platforms. This project goes beyond basic CRUD, implementing complex business rules and data integrity for online retail.

## 🚀 Technical Highlights
* **Advanced Catalog System:** Support for multi-level categories, product attributes, and inventory tracking.
* **Complex Cart Logic:** Implementation of cart persistence, discount coupon integration, and tax calculations.
* **Order Orchestration:** A complete workflow for orders (Pending -> Processing -> Shipped -> Delivered) with status history.
* **Security & Auth:** Robust authentication using Laravel Sanctum, including password hashing and secure API tokens.
* **Performance:** Optimized database queries using Eager Loading to prevent N+1 issues.

## 🛠 Tech Stack & Architecture
* **Backend:** Laravel (Latest Version)
* **Database:** MySQL (Relational Schema Design)
* **API Design:** RESTful principles with JSON Resources for consistent data output.
* **Validation:** Custom Form Requests for clean and dry controller logic.

## ⚙️ Setup Instructions
1. `git clone https://github.com/Alsayer02/E-Commerce.git`
2. `composer install`
3. `cp .env.example .env && php artisan key:generate`
4. `php artisan migrate --seed` (Seeds included for testing)
5. `php artisan serve`
