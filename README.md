# ISI Kef Student Portal

A PHP/MySQL website for the Higher Institute of Computer Science of Kef (ISI Kef). It presents the institute, its student life, events and services, and includes authentication, registration, contact, feedback, and contact-management features.

## Preview

![ISI Kef home page](docs/home.png)

## Features

- Institute, services, events, cultural and sports activity pages.
- Student/teacher registration and sign-in.
- Contact and feedback forms backed by a MySQL database.
- A CRUD module for managing contacts.
- Responsive Bootstrap-based interface.

## Tech stack

- PHP
- MySQL / MariaDB
- HTML5, CSS3 and JavaScript
- Bootstrap 5, jQuery and local front-end libraries

## Project structure

```text
.
├── index.php                # Main dynamic entry point
├── index.html               # Static home-page variant
├── pages/                   # Website pages and PHP form handlers
├── assets/
│   ├── css/                 # Application stylesheets
│   ├── images/              # Site images
│   ├── js/                  # JavaScript files
│   └── vendor/              # Third-party front-end libraries
├── modules/
│   └── contacts/            # Contact CRUD module
├── database/
│   └── mabase.sql           # Database schema and sample data
└── docs/
    ├── home.png             # README screenshot
    ├── template-info.txt    # Template information
    └── snippets/            # Unused code snippets
```

## Local installation

### Requirements

- XAMPP with Apache, PHP and MySQL/MariaDB
- A web browser

### Setup

1. Place the project folder inside XAMPP's `htdocs` directory.
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Create a database called `mabase` in phpMyAdmin.
4. Import [database/mabase.sql](database/mabase.sql) into that database.
5. Update the database settings, if needed, in:
   - [pages/authentification.php](pages/authentification.php)
   - [modules/contacts/functions.php](modules/contacts/functions.php)

Default local database settings:

```text
Host: localhost
Username: root
Password: (empty)
Database: mabase
```

## Run the application

Open the application in your browser:

```text
http://localhost/isi-kef-student-portal/
```

Replace `isi-kef-student-portal` with the actual name of your project folder inside XAMPP's `htdocs` directory.

## Attribution

The visual interface is based on the **Startup Website Template** by [HTML Codex](https://htmlcodex.com/startup-website-template). See [LICENSE.txt](LICENSE.txt) for its license terms.
