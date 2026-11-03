# Laravel Template

Base Laravel project for starting new projects without repeating the setup.

## Requirements
- PHP (version required by composer.json)
- Composer
- MySQL
- Node.js and npm

## Start a new project

1. Clone the template with the new project name:
   git clone <template-repo-url> project-name
   cd project-name

2. Remove the template's Git history and start fresh (or point origin to a new repo):
   git remote set-url origin <new-repo-url>

3. Install dependencies and prepare the environment:
   composer install
   copy .env.example .env
   php artisan key:generate

4. Edit .env: set APP_NAME and DB_DATABASE, then create the empty database.

5. Run the migrations:
   php artisan migrate
