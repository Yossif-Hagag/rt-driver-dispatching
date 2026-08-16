# Real-Time Driver Dispatching

A Laravel project for real-time driver dispatching, built with **Laravel 13** + **Filament v5** with responsive design and interactive UI.

## Prerequisites

> This Project Required Composer To Be Installed And PHP 8.3 Or Above

-   PHP 8.3 Or Above
-   [Composer](https://getcomposer.org/)

## Installation

### Clone The Project

```bash
git clone https://github.com/Yossif-Hagag/rt-driver-dispatching.git
cd rt-driver-dispatching
```

### Install Composer Dependencies

```bash
composer install

```

### Create .env Then Edit It

```bash
cp .env.example .env
```

### Generate Laravel Key

```bash
php artisan key:generate
```

### Migrate The DB

```bash
php artisan migrate
```

OR

### Migrate The DB With Seed

```bash
php artisan migrate --seed
```

### Link Storage

```bash
php artisan storage:link
```

### Install Node Dependencies & Build Assets

```bash
npm install
npm run build
```
