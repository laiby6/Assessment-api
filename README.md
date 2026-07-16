<<<<<<< HEAD
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
=======
# Candidate Assessment API (Laravel Backend)
A clean, production-ready REST API developed in Laravel to manage candidate technical assessment submissions, automated validation, and reviewer evaluation logging.

---

##  Setup & Installation

Follow these quick steps to get the environment up and running locally:

## 1. Prerequisites

Ensure you have PHP 8.2+ and Composer installed on your machine.

## 2. Clone and Install Dependencies

## 3. Environment Configuration
   
Copy the sandbox environment file and generate the application key:
### On Windows Command Prompt (CMD):
copy .env.example .env

### On Git Bash / Linux / Mac:
cp .env.example .env

### Generate app key
php artisan key:generate

## 3. Setup Database
   
We use SQLite so you don't need to install MySQL. It runs out of a single file.
touch database/database.sqlite
php artisan migrate:fresh --seed

## 5. Run Server
   
6. php artisan serve
7. Open http://127.0.0.1:8000 in Postman.
   
#  Code Decisions
### SQLite Database
The database lives inside a simple file in the project folder.
It’s like carrying a pocket dictionary (SQLite) even it works slows at production server level instead of installing a massive bookcase on your wall (MySQL).
### Custom Token Auth (Instead of Heavy Packages)
I built a quick security check for candidate tokens without installing large login packages like Sanctum or Passport.
Instead of installing a facial-recognition security gate, I just put a guard at the door checking names against a guest list.
### Duplicate Submission Blocker
A candidate cannot submit their test twice. If they try, the system stops them and throws a 409 Conflict error.
### Review Audit Logging
Every time an evaluator saves a review (accepted, rejected), the system logs the event securely.

#  Tests Covered (php artisan test)
### Auth Test: 
Blocks anyone trying to hit endpoints without a valid token.

### Validation Test:
Checks that forms reject missing links or bad formats.

### Double Submission Guard:  
Tests that a candidate cannot spam the submit button.

### Review Permissions: 
Ensures only designated evaluators can grade submissions.

### Audit Trail Test:
Confirms that final decisions log correctly into the database.




>>>>>>> c3404569e48988521a20eaf02c35678a86369197
