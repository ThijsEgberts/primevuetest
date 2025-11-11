### Prerequisites

TODO: add minimum required versions.

* PHP
* Composer
* Node.js
* (Optional) [Laravel Valet](https://github.com/laravel/valet)
* PostgreSQL database

TODO: check if the following extensions are all required and whether any are missing:

* BCMath PHP Extension
* Ctype PHP Extension
* cURL PHP Extension
* DOM PHP Extension
* Fileinfo PHP Extension
* JSON PHP Extension
* Mbstring PHP Extension
* OpenSSL PHP Extension
* PCRE PHP Extension (optional, for extended timeouts on jobs)
* PDO PHP Extension
* PDO_PGSQL PHP Extension
* Tokenizer PHP Extension
* XML PHP Extension
* Xdebug PHP Extension

### Installation

#### Manual installation

1. Execute `composer install` to install all composer dependencies.
2. Execute `npm install` to install all npm dependencies.
3. Copy `.env.example` to `.env` and complete it.
4. Execute `php artisan key:generate`.
5. Execute `php artisan migrate` to create all tables in the database.
6. Execute `php artisan db:seed` to seed the database with some test data and a default user.
7. Execute `composer ide-helper` to generate helper files that aid the IDE with code suggestions etc.

### Running

#### Local development using Laravel Valet

1. Link the project using `valet link`.
2. Secure the project using `valet secure` to serve it over HTTPS.
3. Ensure the `APP_URL` in the .env file is set to `https://primevuetest.test` or your chosen Valet domain.
4. Start the vite dev server using `npm run dev`.
5. Visit http://primevuetest.test/login and login using the default user credentials (see DatabaseSeeder.php).
6. You should now be redirected to the dashboard.
