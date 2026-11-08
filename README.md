# Laravel Template

Base Laravel project for starting new projects without repeating the setup.

## Requirements
- PHP (version required by composer.json)
- Composer
- MySQL
- Node.js and npm

## Start a new project

1. On GitHub, open the template repository and click "Use this template",
   then "Create a new repository" and choose the new project name.

2. Clone the new repository:
   git clone <new-repo-url> project-name
   cd project-name

3. Install dependencies and prepare the environment:
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan jwt:secret

4. Edit .env: set APP_NAME and DB_DATABASE, then create the empty database.

5. Run the migrations:
   php artisan migrate


## Conventions

Where each kind of code goes:

- Input validation: Form Requests in `app/Http/Requests`
  (`php artisan make:request NameRequest`)
- Request handling: Controllers in `app/Http/Controllers`
  (`php artisan make:controller NameController`)
- Business logic: Services in `app/Services` (create the class manually)
- JSON response shape: Resources in `app/Http/Resources`
  (`php artisan make:resource NameResource`)
- Database structure: Migrations in `database/migrations`
  (`php artisan make:migration create_names_table`)

Rules:

- Controllers stay short: receive the request, call a service, return a response.
- Validation lives in Form Requests, never in controllers.
- Services never read the HTTP request directly. They receive plain values.
- API responses go through Resources.
- Every service has at least one test in `tests/Unit`.
- Before committing, run `php vendor/bin/pint` and `php artisan test`.


- PHP extensions pdo_sqlite, sqlite3 and sodium (enable them in php.ini)
