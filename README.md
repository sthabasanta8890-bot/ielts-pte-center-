# IELTS PTE Center: website and student management

Laravel 13, Blade, Tailwind CSS, Alpine.js, Filament 5 (admin). Database: SQLite to start, MySQL for the live site.

## Run it on your computer

You need **PHP 8.3 or newer** (on Windows, XAMPP or Laravel Herd work). The libraries are already in the `vendor` folder and the design is already compiled, so **Composer and Node are not needed to run it**.

PHP extensions that must be on: `intl`, `mbstring`, `pdo_sqlite` (or `pdo_mysql`), `fileinfo`, `openssl`, `zip`, `gd`.
In XAMPP, open `php.ini`, remove the `;` before `extension=intl`, `extension=zip` and `extension=gd`, and save. Also set `upload_max_filesize=12M` and `post_max_size=14M` for document uploads.

Open a terminal inside this folder:

```bash
# Windows Command Prompt: use  copy .env.example .env
cp .env.example .env
php artisan key:generate
php artisan migrate --seed        # answer "Yes" if it asks to create the database
php artisan storage:link
php artisan app:make-admin        # choose your admin email and password
php artisan serve
```

| Page | Address |
|---|---|
| Website | http://127.0.0.1:8000 |
| Staff admin | http://127.0.0.1:8000/admin |
| Student sign in | http://127.0.0.1:8000/login |

There is no default password. To create a student, go to Admin → Accounts → New account, role **Student**, then add them to a batch under **Enrollments**.

## What staff can do in the admin

| Area | Who |
|---|---|
| Inquiries (status, counselor, follow-up notes), appointments | Admin, Counselor |
| Applications and private documents | Admin, Counselor |
| Batches, courses and downloads, practice tests | Admin, Teacher |
| Destinations | Admin, Counselor |
| Enrollments, services, success stories, blog, FAQ, team, accounts, site settings | Admin |

**Phone, email, address, opening hours, social links, video link, WhatsApp, main picture and the home page highlights** are changed in Admin → Site settings.

A success story is shown only when "permission given" and "published" are both on.

## Your logo

Save your logo as **`public/images/logo.png`** (`.svg`, `.webp` or `.jpg` also work). Keep only one of these files. It then appears in the header, footer and admin panel. A wide image with a transparent background, at least 120 pixels high, looks best. Delete the file to return to the built-in logo.

## Before going live: please confirm

- [ ] Phone, email, address, WhatsApp number (the current ones were taken from the design picture)
- [ ] Courses, class times, duration and fees (empty fields show "Ask us")
- [ ] Destination guidance, services, FAQ and blog text (starter text written for you to check)
- [ ] Privacy policy and terms (starter text, not legal advice)
- [ ] A high-resolution main picture and logo. The current picture was enlarged from the design and looks soft on large screens. Make sure you have the right to use it.
- [ ] Real student stories, with permission

## Put it on a live server

1. Point the domain to the **`public`** folder, never the project root.
2. In `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`, `SESSION_SECURE_COOKIE=true`.
3. For MySQL set `DB_CONNECTION=mysql`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
4. Set the `MAIL_*` values and `INQUIRY_NOTIFY_EMAIL` to receive new inquiries by email.
5. Run `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force --seed`, `php artisan storage:link`, `php artisan optimize`, `php artisan filament:optimize`.
6. Use HTTPS and schedule daily backups of the database and `storage/app`. Test that you can restore them.

## For developers

```bash
npm install && npm run build   # after changing styles or views
php artisan test               # 22 tests
```

| What | Where |
|---|---|
| Public pages | `resources/views/pages`, `resources/views/components` |
| Colours and fonts | `resources/css/app.css` |
| Routes | `routes/web.php` |
| Admin screens | `app/Filament` |
| Database | `database/migrations`, `app/Models` |

## Not built yet (later releases in the project plan)

Online payments (Khalti, eSewa), listening audio, writing and speaking practice, automatic feedback, student notifications, audit log, Google Analytics, automatic backups and automated WhatsApp messages. The WhatsApp button is click-to-chat only.
