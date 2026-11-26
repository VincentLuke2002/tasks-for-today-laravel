# Daymark Tasks for Today

Daymark is a Laravel 13 task-management system created for IT0049 TSA3. It uses SQLite, migrations, a seeder, Eloquent models, controllers, and Blade views to present a focused daily task list and a complete schedule.

## Features

- Welcome page showing only tasks scheduled for today
- Complete task list ordered by date
- Profile page backed by the single seeded user record
- Static About page identifying the developer
- Eight seeded tasks across four dates
- Task completion status and daily progress summary
- Responsive task-planner interface
- Automated feature tests for routes, filtering, and seed counts

## Requirements

- PHP 8.3 or newer
- Composer
- PHP SQLite extension

## Local setup

```powershell
git clone https://github.com/VincentLuke2002/tasks-for-today-laravel.git
cd tasks-for-today-laravel
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File -Force
php artisan migrate:fresh --seed
php artisan serve --port=8084
```

Open `http://127.0.0.1:8084`.

## Required routes

| Route | Page | Data source |
| --- | --- | --- |
| `/` | Welcome and today's tasks | `Task::today()` Eloquent scope |
| `/tasks` | Complete task list | `Task::orderBy('task_date')` |
| `/profile` | User profile | First and only `User` record |
| `/about` | Project and developer information | Static Blade content |

## Database design

The `tasks` table contains `title`, `status` with a default value of `pending`, `task_date`, and timestamps. The `users` table contains a unique `username`, `full_name`, `email`, and timestamps.

`DatabaseSeeder` creates exactly one user and eight tasks across yesterday, today, tomorrow, and next week. Dates are generated relative to the day the seeder runs, so the Welcome page always has current tasks.

## Project structure

- `app/Models/Task.php` defines the date cast and reusable `today` query scope.
- `app/Models/User.php` represents the profile record.
- `app/Http/Controllers/TaskController.php` provides today's filtered view and the full ordered list.
- `app/Http/Controllers/ProfileController.php` retrieves the single user.
- `app/Http/Controllers/PageController.php` renders the About page.
- `database/migrations` contains the task and user schemas.
- `database/seeders/DatabaseSeeder.php` creates all required sample data.
- `resources/views` contains the shared layout and four distinct pages.
- `public/css/app.css` contains the responsive Daymark design.

## Verification

```powershell
php artisan route:list
php artisan test
vendor\bin\pint --test
```
