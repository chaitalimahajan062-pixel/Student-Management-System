# Student Management System

A PHP and MySQL college minor project built to match the two supplied SQL table structures.

## Features
- Admin login using the supplied `admin` table
- Dashboard with total student count
- Add, view, search, edit and delete student records
- Prepared SQL statements and password hashing for newly entered passwords
- Responsive interface

## Database compatibility
Database name: `student_mgm`

The project matches the supplied SQL structures:
- `students_data`: `id`, `name`, `course`, `gender`, `email`, `password`, `mysqlTime`
- `admin`: `adminid`, `email`, `password`

The project `database.sql` creates these same structures without copying real student records or admin credentials into a public repository.

## Run locally with XAMPP
1. Copy this folder into `C:\xampp\htdocs\Student-Management-System`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Create database `student_mgm`.
5. Import the faculty-provided `students_data.sql` and `admin (1).sql` files into `student_mgm` (or use this project's `database.sql` for empty tables).
6. Open `http://localhost/Student-Management-System/login.php`.
7. Sign in using an admin email/password present in the imported admin table.

## Faculty demo login from the supplied admin SQL
- Email: `admin1@gmail.com`
- Password: `12345`

The supplied SQL stores demo passwords as plain text. On a successful login, this app upgrades that admin password to a secure PHP password hash.

## GitHub
Create a repository named `Student-Management-System` and upload the contents of this folder. Do not upload real student records or passwords from the faculty SQL dumps to a public repository.
