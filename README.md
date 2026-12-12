# GlowBook — Phase 2: Bookings
Sara Ali | CS383

## Install (Windows / Laragon terminal)
This ZIP contains the booking module, not Laravel vendor dependencies. Use a separate Laravel 12 project (or merge into your existing Bookings project after backing it up).

1. `composer create-project laravel/laravel glowbook-bookings "^12.0"`
2. `cd glowbook-bookings`
3. Copy the ZIP folders app, config, database and routes into this project, merging directories. Do not overwrite other students' projects.
4. In MySQL Workbench execute `CREATE DATABASE IF NOT EXISTS bookings_db CHARACTER SET utf8mb4;`
5. Edit .env (keep existing APP_KEY):
```
APP_ENV=local
APP_DEBUG=true
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookings_db
DB_USERNAME=root
DB_PASSWORD=
BOOKINGS_DEMO=true
USERS_API_URL=http://127.0.0.1:8001/api
```
Set your actual MySQL password. Set `timezone` in config/app.php to `Asia/Riyadh` for all services.
6. In bootstrap/app.php, inside `->withRouting(...)`, add `api: __DIR__.'/../routes/api.php',` if not already there. Do not add twice.
7. `php artisan config:clear`
8. `php artisan migrate`
9. `php artisan db:seed --class=BookingSeeder`
10. `php artisan route:list --path=api`
11. `php artisan serve --port=8002`
12. Import GlowBook.postman_collection.json into Postman. Run requests in order. Set the collection variable `day` to a future date (YYYY-MM-DD), with 10:00 and 10:30 available. Change date if repeating the demo.

## Demo and integration
Demo mode is explicitly local-only and simulates the Users API: admin ID 1, customer ID 2, beautician ID 3, second customer ID 4; hours 09:00–18:00 every day. It is not production authentication. Set BOOKINGS_DEMO=false to use real bearer tokens from Hanan's service. The agreed/proposed API uses GET /api/me and GET /api/beauticians/{id}/hours; assumed JSON either bare or under data, identity {id,role,is_active}, hours array [{day_of_week,start_time,end_time}], Sunday=0. Confirm that beautician_id is the user ID across both APIs and that the hours endpoint validates active beauticians. Adjust UsersGateway if the contract differs. No cross-database foreign keys. Price snapshot added for Payments. Appointments use local salon time; coordinate timezone with team. Catalog deletion is deactivation. Bookings use cancellation rather than physical deletion. Completion requires appointment end to have passed. A MySQL named lock serializes creates for the same beautician; all writes must use this service.

## Demo explanation
My part is the Bookings microservice. It owns services and bookings in bookings_db. The services table has a one-to-many relationship with bookings. Customer and beautician IDs are external references. I use the Users API for identity and working hours. The controller calculates end time and checks overlapping appointments before saving. Role-based access control limits customers to their own bookings and beauticians to assigned appointments. Admin manages the catalog and all bookings.

## Verification
PHP syntax lint passed for all 11 files (see php-lint.txt). Full Laravel/MySQL runtime tests were not executed in the preparation environment (Composer and MySQL project unavailable). Postman collection is a test plan with assertions, not evidence of successful execution. Run it on your machine before the demo. Phase 3 shared UI and service integration, and final project requirements, are outside this Phase 2 module. Disclose AI assistance in your development journal as required by the course.
