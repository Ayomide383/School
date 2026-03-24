# School Management System

This is a basic school management system built with PHP, MySQL, JavaScript, and TailwindCSS.

## Features
- Admin and Student roles
- Secure authentication (login/logout)
- Dashboard placeholders
- Database schema with sample data

> This project is scaffolded for further development. You'll need to implement additional pages and functionality as required.

## Setup Instructions (XAMPP)
1. Place the `school-system` folder inside your XAMPP `htdocs` directory.
2. Start Apache and MySQL from the XAMPP control panel.
3. Import the database:
   - Open phpMyAdmin (`http://localhost/phpmyadmin`).
   - Create a new database named `school_system` or import the `database.sql` file directly.
   - Run the SQL in `database.sql`. Replace password placeholders with real hashes (use `php -r "echo password_hash('yourpass', PASSWORD_DEFAULT);"`).
4. Update `config.php` if your database credentials are different.
5. Access the app:
   - `http://localhost/school-system/login.php` to login.
   - Use the admin credentials you inserted.

## Next Steps
- Build out the admin/student sections with CRUD pages.
- Add file upload handling, AJAX interactions, and validation.
- Implement security checks and session guards.
- Enhance UI with TailwindCSS components.

This skeleton gives you the starting point for the features described in your original prompt.