# Chef Recipes

A recipe sharing web application built with Laravel. Users can browse recipes and save favourites; an admin panel manages recipes and users.

**Live Demo:** https://chef-recipes-shahd.vercel.app/ — choose **User** and sign in with the name `Demo User` to browse the seeded demo recipes.

## Features

- User registration/login and recipe browsing
- Favourite recipes (add/remove, my favourites)
- Admin panel: recipe CRUD, favourites overview, view-as-user
- REST API endpoints for recipes and favourites (`routes/api.php`)

## Tech stack

- Laravel (PHP) + Blade views
- MySQL
- Vite for front-end assets

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```
