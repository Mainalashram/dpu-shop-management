# DPU Shop Management System - Laravel 8

This is a full-stack e-commerce management system developed as part of
the Web Programming course at **Dumlupınar University (DPU)**.

![The home page of the panel](public/img/config/dashboard.png)

*The home page of the panel, here with sample products.*

## Project Overview

-   **Developer:** Main Alashram
-   **Completion Date:** May 2022
-   **Last Update:** December 2026
-   **Framework:** Laravel 8.x with PHP 8.1 or newer
-   **Template:** AdminLTE v2.4
-   **Database:** MySQL
-   **Based on:** [mairorodrigues/Laravel-AdminLTE](https://github.com/mairorodrigues/Laravel-AdminLTE)

------------------------------------------------------------------------

## What Comes from the Base Project

The users, roles, permissions, settings and profile pages and the page
layout come from the public project
[Laravel-AdminLTE](https://github.com/mairorodrigues/Laravel-AdminLTE)
by mairorodrigues.

My own part is the shop:

-   categories, products and posts, with their tables, forms, lists and
    cover images
-   the permissions of these pages, connected to the roles of the base
    project
-   the home page with the numbers of the shop
-   the tests of the shop

------------------------------------------------------------------------

## Installation & Setup

### 1. Create Database

Create a new database named `dpu_shop_db` using phpMyAdmin or Terminal.

### 2. Clone Repository

``` bash
git clone https://github.com/MainAlashram/dpu-shop-management.git
cd dpu-shop-management
```

### 3. Environment Setup

``` bash
cp .env.example .env
```

### 4. Database Credentials

Set valid database credentials in `.env` for:

    DB_DATABASE
    DB_USERNAME
    DB_PASSWORD

### 5. Install Dependencies

``` bash
composer install
```

### 6. Create a Link for AdminLTE

Run the command for your system in the project folder.

**Windows Example** (Command Prompt, no administrator needed)

``` bat
mklink /j "public\assets\adminlte" "vendor\almasaeed2010\adminlte"
```

**Linux / Mac Example**

``` bash
ln -s ../../vendor/almasaeed2010/adminlte public/assets/adminlte
```

### 7. Database & Key Generation

``` bash
php artisan migrate
php artisan db:seed
php artisan key:generate
```

### 8. Launch Application

Run the local server:

``` bash
php artisan serve
```

Access the application at:

    http://127.0.0.1:8000

### Updating an Older Copy

``` bash
git pull
php artisan migrate
```

This corrects the tables, adds the permissions of the shop, and gives
new accounts the role "Members", which may only look. Accounts that
registered before keep the role of an administrator, so check them on the
page "Users".

### Running the Tests

``` bash
php artisan test
```

The tests use a database in memory, so the data of the shop stays as it
is.

------------------------------------------------------------------------

## Admin Credentials (2022)

Email: dev@dev.com\
Password: root

Change this password before you put the shop on the internet.

------------------------------------------------------------------------

## Features

**Product Catalog**\
Pages to list, add, edit and delete products, categories and posts, each
with a cover image.

**Permissions**\
Seeing, adding, editing and deleting are separate permissions for
products, categories and posts. They are given to roles, and the pages
show only the buttons that the user may use.

**Dashboard**\
The home page counts the products, categories, posts and users in the
database. It also lists the latest products and posts, and shows how
many products each category has. Every account sees only the parts that
it may open.

**Responsive UI**\
Fully compatible with mobile and tablet browsers.

------------------------------------------------------------------------

© 2022 Main Alashram - Dumlupınar University. The base project belongs
to its author.
