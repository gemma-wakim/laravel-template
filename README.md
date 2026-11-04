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

4. Edit .env: set APP_NAME and DB_DATABASE, then create the empty database.

5. Run the migrations:
   php artisan migrate


- PHP extensions pdo_sqlite and sqlite3 (needed to run the tests; enable them in php.ini)
