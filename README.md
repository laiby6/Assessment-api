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
### Database Schema:
Kept normalization simple with structured relationships: Candidates -> Submissions -> Reviews. Managed cascading constraints gracefully.
### Custom Token Auth (Instead of Heavy Packages)
I built a quick security check for candidate tokens without installing large login packages like Sanctum or Passport.
Instead of installing a facial-recognition security gate, I just put a guard at the door checking names against a guest list.
### Token Isolation:
Strict rule applied to keep system secrets secure—no real or hardcoded credentials used anywhere in the codebase.
### Review Audit Logging
Every time an evaluator saves a review (accepted, rejected), the system logs the event securely.

# Trade-offs Made
## SQLite over MySQL:
Chosen specifically for the local review process to ensure the evaluator can run migrations and tests natively with zero database engine configuration
# Testing Suite (5 Core Criteria Covered)
php artisan test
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

# API Examples & Verification (screenshots folder attached)
1. Fetching Assessment Brief
Endpoint: GET /api/assessments/brief

Headers: Authorization: Bearer token-JocPG4R9KyQr

2. Submitting Code Assessment
Endpoint: POST /api/assessments/submit

Headers: Authorization: Bearer token-JocPG4R9KyQr

Payload (JSON):

3. Reviewer Assessment Evaluation
Endpoint: POST /api/reviewer/submissions/{submission.id}/review

Payload (JSON):

# Operational Notes (Production Ready)
Deployment:
Ready for containerized setups via Docker or AWS Elastic Beanstalk. Ensure APP_ENV=production and APP_DEBUG=false.

## Environment Variables:
All third-party layers or environment behaviors are bound cleanly inside .env configurations; zero core logic files hold raw credentials.

## Logging: 
Integrated native Laravel logging channels (storage/logs/laravel.log) capturing critical runtime anomalies and audit validation failures.

## Backups: 
In production, scheduling daily automated backups of database dumps mapped directly to secure S3 buckets is recommended.
# Future Improvements
## Rate Limiting:
Throttle requests on submission endpoints to counter brute force attempts.

## Webhooks:
Fire immediate Slack/Email alerts once a candidate pushes a new code submission.
