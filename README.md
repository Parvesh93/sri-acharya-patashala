# Sri Acharya Patashala — Laravel First Draft

Public website, admissions and contact enquiries, admin dashboard and student study-material access. Laravel 12 scaffold integrated; no Node build required.

## Local setup (Windows PowerShell)

```powershell
git clone https://github.com/Parvesh93/sri-acharya-patashala.git
cd sri-acharya-patashala
composer install
Copy-Item .env.example .env
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

PHP 8.2+, Composer and required PHP extensions including PDO SQLite are required. Open http://127.0.0.1:8000. Create accounts interactively:

```powershell
php artisan patashala:create-user admin@example.com --role=admin
php artisan patashala:create-user student@example.com --role=student
```

Routes: `/`, `/about`, `/education`, `/admissions`, `/contact`, `/login`, `/admin`, `/student`. Static preview: `preview/index.html`.

Laravel application scaffold based on the MIT-licensed Laravel 12 project skeleton (https://github.com/laravel/laravel). Draft has not been runtime-tested. Confirm current admissions, duration, contact details and official logo/photos before launch. No full LMS, public registration, payments, certificates, quizzes or transactional email. Production hardening and privacy review required. Never commit `.env`, private study materials or student data.
