WhiteGlow Beauty - Admin Panel (White Gold)
==========================================

Files added under /admin:
- db.php            : MySQL connection (edit if your MySQL user/password different)
- login.php         : Admin login page
- dashboard.php     : Manage products (add/delete). Uploads go to /assets/
- logout.php        : Logout
- create_tables.sql : SQL script to create database, tables, and insert default admin (username: whiteglow, password: 2025)

Installation (XAMPP):
1. extract the ZIP to your htdocs (e.g. C:\xampp\htdocs\whiteglow) or use your web server folder.
2. Start Apache + MySQL in XAMPP.
3. Open phpMyAdmin (http://localhost/phpmyadmin) and create database `whiteglow_db`.
4. With `whiteglow_db` selected, import `admin/create_tables.sql` or run its SQL contents.
5. Open browser: http://localhost/your-folder/admin/login.php
   Login with username: whiteglow  password: 2025
6. After login, you can upload product images (they'll be stored in assets/) and manage product list.

Security note:
- For simplicity this project stores the admin password in plain text inside the database (suitable only for learning/praktikum).
- For production, always store hashed passwords and use prepared statements (this project uses prepared statements for product inserts).

Enjoy!

