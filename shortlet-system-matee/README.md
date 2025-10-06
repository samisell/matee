# Matee — Short-Let Management System

A transparent short-let management system built with PHP, Bootstrap, jQuery, and SweetAlert.

## Installation

1. `git clone <repo>`
2. `composer install`
3. Copy `.env.example` to `.env` and fill values
4. Create database and run migrations (see migrations folder)
5. Configure web server root to `public/`
6. `php -S localhost:8000 -t public` (for local dev) or configure Nginx/Apache