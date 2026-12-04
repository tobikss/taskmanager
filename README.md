# Task Manager

A task management web app built with **Laravel**. Users can sign up, create and organize their tasks by category, priority and deadline, attach files, and switch the interface between **English and Latvian**. Admins get a separate panel to see all users and tasks and to manage roles.

Built as the course project for *Tīmekļa tehnoloģijas II* at the University of Latvia.

## Features

- **Accounts:** registration, login, password reset and profile management (Laravel Breeze)
- **Tasks:** create, view, edit and delete tasks with a title, description, status (pending / in progress / completed), priority (low / medium / high) and due date
- **Quick status updates:** change a task's status straight from the list without reloading the page
- **Categories:** group tasks into color-coded categories
- **File attachments:** upload a file (up to 2 MB) to any task
- **Soft deletes:** deleted tasks are kept in the database and can be restored
- **Authorization:** users only see and edit their own tasks, enforced with a Laravel Policy
- **Admin panel:** admins see every user (with task counts) and every task, and can promote or demote users
- **Localization:** the whole UI is available in English and Latvian, with a language switcher

## Tech stack

| Layer    | Technology                                   |
|----------|----------------------------------------------|
| Backend  | PHP 8.3, Laravel 13                          |
| Frontend | Blade templates, Tailwind CSS, Alpine.js     |
| Build    | Vite                                         |
| Database | SQLite (works with MySQL too)                |
| Auth     | Laravel Breeze                               |

## Data model

- **User** has many **Tasks** and has a `role` (`user` or `admin`)
- **Task** belongs to a **User** and optionally to a **Category**
- **Category** has many **Tasks** and a display color

## Running it locally

Requirements: PHP 8.3+, Composer, Node.js and npm.

```bash
git clone https://github.com/tobikss/taskmanager.git
cd taskmanager
composer run setup      # installs dependencies, creates .env, generates the key, runs migrations, builds assets
php artisan storage:link
composer run dev        # starts the server, queue, logs and Vite together
```

Then open http://localhost:8000.

To make your account an admin, run:

```bash
php artisan tinker
>>> App\Models\User::where('email', 'you@example.com')->update(['role' => 'admin']);
```

## Project structure

```
app/Http/Controllers/   TaskController, CategoryController, AdminController, LanguageController
app/Http/Middleware/    AdminMiddleware (admin-only routes), SetLocale (language switching)
app/Policies/           TaskPolicy (who can view or edit a task)
database/migrations/    users, tasks, categories, roles, attachments
resources/lang/         en/ and lv/ translations
resources/views/        Blade views for tasks, categories, admin and auth
```

## Author

**Tobiass** · Computer Science student at the University of Latvia
