# Laravel + React + Wayfinder Demo

This demo showcases the new `ObjectMapper` feature being developed in a [fork of Laravel](https://github.com/benbjurstrom/framework). Built on the React starter kit (without auth), it demonstrates end-to-end type safety between Laravel and React using Wayfinder. The app is a simple user creation form where form requests automatically map to typed DTOs via `$request->mapped()`, and Eloquent models map to DTOs using `ObjectMapper`. Wayfinder generates TypeScript types from PHP—including request shapes, response data, and enums—so the frontend gets full autocomplete and type checking. The UI uses [shadcn/ui](https://ui.shadcn.com) components styled with Tailwind CSS v4.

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
