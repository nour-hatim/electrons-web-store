# ELECTRONS — E-commerce Web Store

A full electronics store built with **PHP, MySQL, JavaScript, HTML and CSS**: customer accounts, product browsing and search, a shopping cart, and an admin dashboard for managing products.

## Features

- **Accounts:** sign-up and login with hashed passwords (`password_hash` / `password_verify`) and PHP sessions
- **Roles:** admin and regular users. Admins are sent to the dashboard after login.
- **Products:** product cards by category, product search, and product details
- **Cart:** add to cart and view the cart, stored in the session
- **Admin dashboard:** add, update and delete products (name, price, image, description, category), using prepared statements

## Setup

1. Install XAMPP (or any PHP + MySQL server) and put this folder in `htdocs`.
2. Create the database by running `schema.sql` in phpMyAdmin.
3. Copy `db_connection.example.php` to `db_connection.php` and fill in your database login.
4. Open `http://localhost/electrons-web-store/`.

To make an admin account, sign up, then set `is_admin = 1` for that user in the `users` table.

## Known issues / what I'd fix next

- **SQL injection risk:** login, sign-up and search build SQL by inserting user input directly into the query string. The admin dashboard already uses prepared statements. Next step: switch the other pages to prepared statements too.
- Products are identified by name rather than by an ID, so two products can't share a name.
