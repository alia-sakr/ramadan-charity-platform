# Ramadan Charity Platform

A PHP and MySQL donation platform with user accounts, campaigns, donations, orders and receipts, and an admin dashboard. Built on MVC, with the Strategy pattern for payment methods (card, cash, wallet) and the Decorator pattern for donation add-ons (receipt, notification).

Built by Alia Sakr and team.

## Contents
- `code/` – the application
- `Ramadan Charity - SRS.docx` – software requirements specification

## Run it (XAMPP)
1. Copy the `code` folder into `htdocs`.
2. In phpMyAdmin, import `code/database.sql` (creates the `ramadan_charity` database).
3. Open `http://localhost/code/` in a browser.
4. Sample login: `admin@example.com` / `admin123`.
