# Online Library Management System

A beginner-friendly Library Management System built with PHP, MySQL, and Bootstrap 5.

## Features

### User Panel
- **Registration & Login**: Secure account creation.
- **Dashboard**: View personal details and issued books.
- **Book Search**: Browse and search books by title, author, or category.
- **Borrowing History**: Track current and past issued books.

### Admin Panel
- **Dashboard**: Overview of total books, users, and active issues.
- **Manage Books**: Add, Edit, Delete books.
- **Manage Users**: View users and Block/Unblock access.
- **Issue System**: Issue books to users and manage returns with fine calculation.

## Setup Instructions

1.  **Requirement**: XAMPP or any PHP/MySQL Environment.
2.  **Files**: Ensure the project folder is in `htdocs` (e.g., `C:/xampp/htdocs/akshit`).
3.  **Database Setup**:
    - Open phpMyAdmin (`http://localhost/phpmyadmin`).
    - Creates a database named `library_system`.
    - Import the `library_system.sql` file located in the project root.
4.  **Configuration**:
    - Check `config/db.php`. Default credentials are `root` with no password. Update if necessary.

## Usage

- **Home Page**: `http://localhost/akshit/`
- **Admin Login**: `http://localhost/akshit/admin/login.php`
    - **Username**: `admin`
    - **Password**: `password` (or `admin123` if you changed the hash logic, but default seed is `password`).

## Folder Structure
- `admin/`: Admin panel files.
- `assets/`: CSS and JS files.
- `config/`: Database connection.
- `includes/`: Reusable header, footer, functions.
- `root`: User facing pages (index, login, books, etc).
