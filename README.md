# UniEvents

University events and clubs platform built with Laravel.

## How to run

**Requirements:** PHP 8.2+, Composer, MySQL (Laragon works great).

```bash
# 1. Clone the project
git clone https://github.com/YOUR_USERNAME/uni-events-modern.git
cd uni-events-modern

# 2. Install dependencies
composer install

# 3. Environment file
copy .env.example .env      # on Mac/Linux: cp .env.example .env
php artisan key:generate

# 4. Create a MySQL database named: uni_events
#    then check these lines in .env
#    DB_CONNECTION=mysql
#    DB_DATABASE=uni_events
#    DB_USERNAME=root
#    DB_PASSWORD=

# 5. Create tables and sample data
php artisan migrate --seed
php artisan storage:link

# 6. Start the server
php artisan serve
```

Open http://127.0.0.1:8000 (or http://uni-events.test with Laragon).

## Event posters and club logos

After pulling the changes, run `php artisan migrate` to add the image fields. The public storage link is created once with `php artisan storage:link`.

Admins can upload or replace club logos from **Admin → Clubs**. Admins and club managers can upload or replace event posters from **Manage events**. Accepted formats are JPG, PNG and WebP; posters are limited to 5 MB and logos to 2 MB. Leave the file input empty when editing to keep the current image.

## Demo accounts

Password for all accounts: `password`

| Role | Email |
|---|---|
| Admin | admin@univ.test |
| Club manager | ieee.manager@univ.test |
| Student | student1@univ.test |

## Security

- **Login** is handled by [Laravel Fortify](https://laravel.com/docs/fortify), limited to **5 attempts per minute** for the same email and IP address. After that the user must wait one minute.
- **Two-factor authentication (2FA):** every user can switch it on from **Security** in the top menu. It works with any authenticator app (Google Authenticator, Microsoft Authenticator, Authy) and gives 8 one-time recovery codes.
- **Forgot password:** the login page has a "Forgot your password?" link. It emails a reset link (valid 60 minutes, one request per minute per user), so the `MAIL_*` settings must work.
- **Password hashing:** passwords are hashed with **Argon2id** (`config/hashing.php`). Old bcrypt passwords still work and are upgraded automatically at the next login. If your PHP has no Argon2 support, add `HASH_DRIVER=bcrypt` to `.env`.
- Roles (admin, club manager, student) are checked by a middleware on every protected route, and public sign-up always creates a student.
- After pulling, run `composer install` and `php artisan migrate` (adds the 2FA columns).
- Tests: `php artisan test --filter=AuthSecurityTest`

## Email notifications

- **Confirmation:** sent immediately when a student registers for an event.
- **Reminder:** `php artisan events:send-reminders` emails everyone registered for an event that starts *tomorrow* (app timezone). It is scheduled daily at 09:00 and never sends the same reminder twice (`registrations.reminder_sent_at`). Use `--dry-run` to preview.
- Run `php artisan migrate` after pulling.
- In development mails go to `storage/logs/laravel.log` (`MAIL_MAILER=log`). For real delivery set the `MAIL_*` values in `.env` (SMTP).
- The scheduler must be running: `php artisan schedule:work` locally, or a cron entry `* * * * * php /path/to/artisan schedule:run` in production.
- Tests: `php artisan test --filter=EmailNotificationsTest`

### Testing real email confirmation

1. Edit `.env`

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=youraddress@gmail.com
MAIL_PASSWORD=your16characterapppassword
MAIL_FROM_ADDRESS="youraddress@gmail.com"
MAIL_FROM_NAME="UniEvents"
```

Leave `MAIL_SCHEME=null` as it is, and type the app password with no spaces. Then run:

```bash
php artisan config:clear
```

2. Use your real email on a student account

The email goes to the account's email address, and the seeded ones like `student1@univ.test` aren't real. Either:
- Register a new account on the site at `/register` using your real email, or
- Change the email of an existing student in the database.

3. Test
- Log in with that account and register for an event. The confirmation arrives in your inbox, and check spam if you don't see it.
