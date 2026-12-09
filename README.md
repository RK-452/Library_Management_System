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

## User Roles

| Role | Access |
|---|---|
| Admin | CRUD on books,transactions,authors,publishers, and category |
| User | Limited access to only view book catalog and personal dashboard |

## Project Structure

library_management/
│
├── admin/
│   ├── authors/
│   │   ├── add_author.php
│   │   ├── view_author.php
│   │   ├── update_author.php
│   │   └── delete_author.php
│   │
│   ├── categories/
│   │   ├── add_category.php
│   │   ├── view_category.php
│   │   ├── update_category.php
│   │   └── delete_category.php
│   │
│   ├── publishers/
│   │   ├── add_publisher.php
│   │   ├── view_publisher.php
│   │   ├── update_publisher.php
│   │   └── delete_publisher.php
│   │
│   ├── ad_dashboard.php
│   ├── add_book.php
│   ├── view_book.php
│   ├── update_book.php
│   ├── delete_book.php
│   ├── manage_users.php
│   ├── deleteuser.php
│   ├── view_trsnsactions.php
│   ├── update.php
│   └── delete.php
│
├── borrow.php
├── dashboard.php
├── db.php
├── index.php
├── login.php
├── logout.php
├── register.php
├── requestcheck.php
└── return.php

## Project Setup

#### Prerequisite

- Install and open XAMPP (Apache and MySQL)
- Visual Studio Code (Recommended)

#### Create Folder

- Create a folder inside htdocs named library_management

  C:\xampp\htdocs\library_management

#### Create Database

- Open XAMPP
- Start Apache and MySQL
- Open Browser and visit http://localhost/phpmyadmin/
- Create a new database named library_management
- Create the neccessarry tables

#### Import Folders and files

- Open VS code
- Import the library_management
- Create the above mentioned files and folders according to the structure


#### Database Connection

- Include db.php file in every other code files to configure the database connection

#### Run the Project

http://localhost/library_management/index.php

Library homepage should appear.

#### Output

Screenshots of the output pages are included in the project report.


