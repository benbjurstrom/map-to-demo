# Laravel + React + Wayfinder Demo

This demo showcases a new `ObjectMapper` feature in a [fork of Laravel](https://github.com/benbjurstrom/framework/tree/add-object-mapper). Built on the React starter kit (without auth), it demonstrates end-to-end type safety between Laravel and React using Wayfinder. The app is a simple user creation form where form requests automatically map to typed DTOs via `$request->mapped()`, and Eloquent models map to DTOs using `ObjectMapper`.

## Getting Started

Run the following to get started:

```bash
composer install
pnpm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
pnpm run build
composer run dev
```

The app will be available at http://localhost:8000.
