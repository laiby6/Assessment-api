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




