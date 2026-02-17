# Laravel Ecommerce Query Profiler

Query profiling and N+1 detection toolkit for Laravel-based ecommerce applications.  
Designed to help you find slow endpoints (orders, products, reports) and highlight potential N+1 query issues.

## Features

- Middleware to profile database queries on selected routes.
- Collects executed queries, execution time and count per request.
- Simple heuristics to flag potential N+1 problems.
- Minimal dashboard to review recent profiled requests.
- Built with Laravel queues in mind (ready for async processing later).

## Requirements

- PHP 8.0+
- Laravel 10+ (or adjust in `composer.json`).

## Installation

> This is an early skeleton. Implementation is in progress.

1. Install via Composer (planned):
   ```bash
   composer require mommath-spec/laravel-ecommerce-query-profiler
