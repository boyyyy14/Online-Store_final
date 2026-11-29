# Online Store
## Requirements
- PHP 8.2+
- Composer
- SQLite (or MySQL)

DEMO account:
-   admin@example.com/password
-   customer@example.com/password

## Setup
1. `git clone <repo-url> && cd online-store`
2. `composer install`
3. `cp .env.example .env`
4. `php artisan key:generate`
5. `touch database/database.sqlite`
6. `php artisan migrate --seed`
7. `php artisan storage:link`
8. `php artisan serve`


## Tests
`php artisan test`
`php artisan storage:link`