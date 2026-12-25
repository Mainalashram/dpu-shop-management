# DPU Shop Management System - Laravel 8

This is a full-stack e-commerce management system developed as part of
the Web Programming course at **Dumlupınar University (DPU)**.

![Dashboard](public/img/config/dashboard.png)

## Project Overview

-   **Developer:** Main Alashram
-   **Completion Date:** May 2022
-   **Framework:** Laravel 8.x
-   **Template:** AdminLTE v2.4
-   **Database:** MySQL

------------------------------------------------------------------------

## Installation & Setup (Archived)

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

------------------------------------------------------------------------

## Admin Credentials (2022)

Email: dev@dev.com\
Password: root

------------------------------------------------------------------------

## Features (Legacy 2022 Version)

**Product Catalog**\
Pages to list, add, edit and delete products, categories and posts.

**Dashboard**\
The home page is the demo dashboard of AdminLTE. Its orders, sales and
visitors are sample numbers.

**Responsive UI**\
Fully compatible with mobile and tablet browsers.

------------------------------------------------------------------------

© 2022 Main Alashram - Dumlupınar University. All rights reserved.
