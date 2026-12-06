<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Kikii's Portfolio

A professional portfolio website for Kikii, a full-stack web developer based in West Java. The application presents selected projects, describes Kiki's development approach, and provides a direct contact experience.

## Overview

The portfolio is built with Laravel and Blade. It combines a responsive, data-driven project catalogue with working contact functionality, so visitors can browse the work and communicate without leaving the site.

Key features include:

- Project listings grouped by category
- Detailed project information and direct links to live previews or source code
- A responsive navigation and project browsing experience
- A validated contact form with database storage and email notifications
- Graceful handling when project data or the database is unavailable

## Project Catalogue

Projects are stored in the database and displayed in a consistent format. Each entry can include a title, category, tagline, description, technology stack, architecture notes, key features, live URL, source URL, and featured status.

The seeded portfolio includes:

- **Paksadita Paksi** - a personal website with stories, projects, and a Spotify playlist
- **Travelguard** - an accommodation and transport management application
- **E-Lib** - a library management application

## Technology

- PHP 8.5
- Laravel 13
- Blade templates
- Vite
- Tailwind CSS
- SQLite or another Laravel-supported database
- PHPUnit

## Getting Started

Requirements:

- PHP 8.3 or newer
- Composer
- Node.js and npm

Install and start the application:

```bash
composer setup
npm run dev
php artisan serve
```

To seed the project catalogue:

```bash
php artisan migrate
php artisan db:seed
```

## Testing

Run the application's test suite with:

```bash
php artisan test
