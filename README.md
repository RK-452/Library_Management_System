# Library_Management_System
A PHP and MySQL-based Library Management System that allows administrators to manage books, authors, categories, publishers, and users. It includes book borrowing and returning features, user authentication, role-based access, and CRUD operations.


## Overview

This project is a database backed real_world library management system for a university. It was developed using PHP and MySQL. For the designs HTML and CSS were also used.

The system provides separate interfaces for administrators and users, allowing efficient management of library operations through a web-based GUI.

## Features

### Admin

- Add, view, update or delete existing transactions record and books.
- Manage authors (CRUD).
- Manage category (CRUD).
- Manage publisher (CRUD).
- Manage users (CRUD).
- Search books and user records.

### User

- Login to user dashboard.
- View all available books.
- Search books by title.
- Borrow books.
- View personal dashboard with borrow and return history.

## Database Schema

| Table | Purpose |
|---|---|
| Users | Login credentials and roles (Admin/User) |
| Books | Book Catalog |
| Authors | Book Authors |
| Publishers | Book publishers |
| Categories | Book categories |
| Transactions | Book borrow and return |
