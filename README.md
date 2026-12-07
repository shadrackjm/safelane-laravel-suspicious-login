# Safelane: detect suspicious logins in Laravel

Demo app for the Code with SJM video **How to Detect Suspicious Logins in Laravel (Spatie Laravel Suspicious Login)**.
A tiny Laravel 13 app with a plain Blade login, protected by [spatie/laravel-suspicious-login](https://spatie.be/docs/laravel-suspicious-login/v1/introduction).

- `MyPreset` (app/SuspiciousLogin/MyPreset.php): a new IP address = 40 points (medium risk, the user is emailed); a new device plus a new IP = 70 points (high risk, the login is blocked).
- Location lookup is off (`geolocation.driver = null`), so no IP address is sent to an outside service.
- The demo trusts `X-Forwarded-For` (bootstrap/app.php) only so a different IP can be faked. In production, trust only your own proxy.

## Run it
```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Log in as `anna@example.com` with password `password`. Mail is written to `storage/logs/laravel.log`.

## Branch history
Tags: `start` (login only), `pkg` (package installed), `final` (preset added). Needs PHP 8.4+.
