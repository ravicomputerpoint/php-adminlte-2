# PHP AdminLTE Starter

A lightweight **PHP AdminLTE 4 Starter Template** with clean URLs, reusable layouts, and a simple routing system. This project is designed for developers who want an AdminLTE-based dashboard without using a full PHP framework.

## Features

* AdminLTE 4
* Bootstrap 5
* Bootstrap Icons
* Clean URL Routing (`/dashboard`, `/users`, `/settings`)
* Single Layout File
* Reusable Header, Navbar, Sidebar & Footer
* Simple PHP Routing
* Custom 404 Page
* Configuration File
* Easy to Extend
* No Composer Required

---

## Requirements

* PHP 8.0+
* Apache
* XAMPP / WAMP / Laragon (or any Apache server)
* `mod_rewrite` enabled

---

## Project Structure

```text
php-adminlte/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── config/
│   └── app.php
│
├── pages/
│   ├── dashboard.php
│   ├── users.php
│   ├── settings.php
│   └── 404.php
│
├── partials/
│   ├── header.php
│   ├── navbar.php
│   ├── sidebar.php
│   ├── footer.php
│   └── scripts.php
│
├── .htaccess
├── index.php
├── layout.php
└── README.md
```

---

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
```

Or download the ZIP and extract it into your web server directory.

Example:

```
C:\xampp\htdocs\php-adminlte
```

---

### 2. Enable Apache Rewrite Module

Ensure the following module is enabled:

```
mod_rewrite
```

---

### 3. Configure the Base URL

Edit:

```
config/app.php
```

Example:

```php
return [
    'base_url' => '/php-adminlte',
    'app_name' => 'Admin Panel',
];
```

If the project is hosted in the web root:

```php
'base_url' => ''
```

---

## Available Routes

| URL          | Description |
| ------------ | ----------- |
| `/`          | Dashboard   |
| `/dashboard` | Dashboard   |
| `/users`     | Users       |
| `/settings`  | Settings    |

Any undefined route automatically displays the custom **404 Page**.

Examples:

```
/abc
/student
/layout.php
/pages/dashboard.php
```

---

## Creating a New Page

### Step 1

Create a new file inside:

```
pages/
```

Example:

```
pages/students.php
```

### Step 2

Register the route in `index.php`

```php
$routes['students'] = [
    'title' => 'Students',
    'file'  => 'pages/students.php'
];
```

### Step 3

Add the menu item in `partials/sidebar.php`

```php
<a href="<?= $app['base_url'] ?>/students" class="nav-link">
    Students
</a>
```

---

## Layout System

Every page automatically uses:

* Header
* Navbar
* Sidebar
* Footer
* Scripts

Your page should contain only its own content.

Example:

```php
<div class="card">
    <div class="card-header">
        Students
    </div>

    <div class="card-body">
        Hello World
    </div>
</div>
```

No need to include headers or footers manually.

---

## Configuration

Application settings are stored in:

```
config/app.php
```

Example:

```php
return [
    'app_name' => 'Admin Panel',
    'base_url' => '/php-adminlte',
    'footer' => '© 2026 Admin Panel'
];
```

---

## Security

* Unknown routes return **404 Not Found**
* Internal files are not intended for direct access
* Routing is handled through a single entry point (`index.php`)

---

## Technologies Used

* PHP
* AdminLTE 4
* Bootstrap 5
* Bootstrap Icons
* Apache Rewrite Rules

---

## License

This project is open source and may be used for personal and commercial projects.

---

## Author

**Ravi Computer Point**

Website: https://rcpoint.in

GitHub: https://github.com/ravicomputerpoint
