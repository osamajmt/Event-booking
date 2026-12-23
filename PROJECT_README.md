# Event Booking System (Laravel 12 + MySQL)

## Install
Copy the folders in this zip over your project folder and replace files when asked.
Your `.env`, `composer.json` and your own migrations stay as they are. No new packages, no npm.

    php artisan optimize:clear
    php artisan migrate        # adds one new migration
    php artisan db:seed        # demo accounts and events
    php artisan serve

If `migrate` says a table already exists (tables created by hand in phpMyAdmin), use
`php artisan migrate:fresh --seed`. **This deletes all data in the database.**

In a second terminal, to free unpaid seats every minute: `php artisan schedule:work`
(expired holds are also released whenever a seat map or booking list is opened).

| Role  | Email             | Password    |
|-------|-------------------|-------------|
| Admin | admin@example.com | Admin@12345 |
| User  | user@example.com  | User@12345  |

Times use the `timezone` in `config/app.php` (UTC by default). Set it to your local zone.

## Concurrency test (the required scenario)

    php artisan booking:stress                 # 50 users, 10 seats

It starts 50 separate PHP processes that book at the same instant, expects exactly 10
successes and no double booking, then deletes its test data.

## How double booking is prevented
1. Pessimistic locking: `DB::transaction` + `lockForUpdate()` on the seat row.
2. Same lock order everywhere (event, seat, booking), with retry on deadlock.
3. The database itself: unique index on `bookings.active_seat_id`, a generated column that
   holds `seat_id` only while a booking is pending or confirmed.

## ACID
Payment, booking status and seat status change in one transaction (`BookingService::pay`).
A failed payment is recorded, the booking cancelled and the seat released together.

## Architecture
- **Presentation:** `Http/Controllers`, `Http/Requests`, `resources/views`
- **Business:** `Services` (rules), `DTO` (data between layers)
- **Data:** `Repositories` (behind interfaces, bound in `AppServiceProvider`), `Models`

## Non-functional requirements
| Requirement | Where |
|---|---|
| Password hashing | `User` model `hashed` cast |
| SQL injection | Eloquent / query builder bindings only |
| CSRF, XSS | `@csrf` on forms, Blade `{{ }}` escaping |
| Authorization | `AdminOnly` middleware (403 on direct URL), ownership checks on bookings |
| Logging | `storage/logs/laravel.log` (bookings, payments, events, denied access) |
| Tracing | `TraceRequest`: a `trace_id` on each log line and an `X-Request-Id` header |
| Scalability | pagination, indexes, stateless token API, short transactions |
| Flexibility | repository and `PaymentGateway` interfaces |
| Resource management | hold expiry, rate limits, locks released at commit |

## Web API
Send `Accept: application/json`. Protected routes need `Authorization: Bearer <token>`.

| Method | Path | Body |
|---|---|---|
| POST | `/api/login` | `email`, `password` (returns the token) |
| GET | `/api/events` (also `/api/get/events`) | |
| GET | `/api/events/{id}` (with seats) | |
| POST | `/api/bookings` (also `/api/post/bookings`), token | `seat_id` |
| POST | `/api/bookings/{id}/pay`, token | `method`: mock_card, cash, wallet; `outcome`: success, fail |
| GET | `/api/bookings`, token | |
| POST | `/api/logout`, token | |

## Suggested team split (from the lecture notes)
1. Authentication and security: `AuthController`s, `Middleware`, `routes`
2. Events and database: `EventService`, event and seat repositories, migrations, seeder
3. Booking and concurrency: `BookingService`, payment gateway
4. API and testing: `Controllers/Api`, DTOs, `booking:stress`
