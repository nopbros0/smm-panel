# SMM Panel Starter (PHP + MySQL)

A starter panel for **legitimate social-media marketing services**: content planning, campaign requests, analytics/reporting, and manual order tracking. It does not automate fake followers, likes, views, comments, or other artificial engagement.

## Requirements
- PHP 8.1+
- MySQL 8+
- Apache/Nginx with PHP
- HTTPS in production

## Setup
1. Create a MySQL database and import `database/schema.sql`.
2. Copy `config.example.php` to `config.php` and set database credentials.
3. Set your web server document root to this folder's `public/` directory.
4. Create the first admin account using your own secure deployment process (see `docs/admin-setup.md`).
5. Configure `APP_URL`, HTTPS, and a strong `APP_KEY` before going live.

## Included
- Customer registration/login
- Service catalogue
- New campaign/service request form
- Customer order history/status
- Admin dashboard and order status management
- Provider integration placeholder (no provider configured yet)

## Important
Do not collect social-media passwords or platform login codes. Only request public URLs and campaign details. Payment should be marked paid only after verified server-side confirmation from a legitimate payment provider.
