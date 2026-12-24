# TimetableEditor

A web-based academic timetable management and scheduling application built with **Laravel 10**, **AdminLTE 3**, and **MySQL**. TimetableEditor lets administrators manage users, subjects, groups, lecture halls, and weekly class schedules with automatic clash detection, drag-and-drop rescheduling, personalized views for students and lecturers, and `.ics` calendar export.

---

## Features

- **Visual Weekly Timetable Grid & Table View**
  - Color-coded Days × Hourly Time Slots calendar grid with a one-click **Grid View / Table View** toggle.
  - Admins can click any empty slot to add a class with day and time pre-filled, or **drag and drop** class cards to reschedule while preserving class duration.
- **Automatic Clash Detection**
  - Blocks overlapping schedules on the same day across **Halls**, **Groups**, and **Lecturers**.
  - Allows back-to-back slots (e.g., `08:00–10:00` followed by `10:00–12:00`).
  - Live hall availability indicator on create/edit forms marks halls as `(Available)` or `(Occupied)` in real time.
- **Role-Based Access Control (RBAC)**
  - **Admin**: Full CRUD management for Users & Roles, Subjects, Groups, Halls, and Timetables.
  - **Lecturer**: Read-only timetable access and a personal **My Timetable** view scoped to assigned subjects.
  - **Student**: Read-only timetable access and a personal **My Timetable** view scoped to their assigned group.
- **Filtering, Personal Views & Export**
  - Filter timetables by **Group**, **Hall**, **Lecturer**, and **Subject**.
  - **My Timetable** (`/my-timetable`) and a Dashboard **Today's Classes** widget tailored to the logged-in user's role.
  - **Print / PDF** landscape layout (`@media print`) and **`.ics` (iCalendar)** export with weekly recurring events (`RRULE:FREQ=WEEKLY`) for Google Calendar, Apple Calendar, and Outlook.
- **User Profile Settings**
  - Accessible from the top-right navbar gear icon (`/profile`).
  - Students and lecturers can view their name/email (read-only) and update their own **profile picture** and **password**; only administrators can modify names and emails.
- **System Status & Error Logging**
  - Dedicated `storage/logs/system-status.log` capturing HTTP 4xx/5xx issues, slow requests, unhandled exception summaries, and on-demand health checks via `php artisan system:status`.

---

## Tech Stack

- **Architecture**: MVC + Service Layer (`TimetableClashService`, `IcsExportService`)
- **Backend**: PHP 8.1+ (tested on PHP 8.3), Laravel 10, Laravel UI, Laravel Sanctum
- **Frontend**: Blade, AdminLTE 3 (Bootstrap 4 + jQuery), Vite 5, Sass
- **Database**: MySQL 8.x (SQLite in-memory for automated PHPUnit tests)

---

## Prerequisites

Make sure the following tools are installed on your machine:

- **PHP** >= 8.1 (with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd` extensions)
- **Composer** >= 2.x
- **Node.js** >= 18.x & **npm**
- **MySQL** >= 8.0 (or MariaDB; tools like Laragon, XAMPP, or Docker work great)

---

## Installation

### 1. Clone the repository
```bash
git clone https://github.com/azimazali/TimetableEditor.git
cd TimetableEditor
```

### 2. Install PHP and Node dependencies
```bash
composer install
npm install
```

### 3. Configure the environment
Copy `.env.example` to `.env` and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```
*(On Windows PowerShell, use `Copy-Item .env.example .env`.)*

Open `.env` and update your database settings:
```dotenv
APP_NAME=TimetableEditor
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=timetable_editor
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the database, run migrations, and seed starter data
Create an empty MySQL database named `timetable_editor`, then run:
```bash
php artisan migrate --seed
```

This creates all tables and seeds default days, groups, halls, subjects, sample timetables, and demo user accounts.

### 5. Link public storage (for profile pictures)
```bash
php artisan storage:link
```

### 6. Build frontend assets
```bash
npm run build
```
*(During active frontend development, you can run `npm run dev` instead.)*

### 7. Start the application
```bash
php artisan serve
```
Visit **`http://127.0.0.1:8000`** in your browser (or your local virtual host such as `https://timetableeditor.test` if using Laragon/Valet).

---

## Default Demo Accounts

After running `php artisan migrate --seed`, you can sign in with any of these accounts (all share the password **`password`**):

| Role | Email | Password | Access |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@timetable.test` | `password` | Full CRUD, drag-and-drop scheduling, user & role management |
| **Lecturer** | `lecturer@timetable.test` | `password` | Read-only timetables, My Timetable (taught subjects), own profile picture & password |
| **Student** | `student@timetable.test` | `password` | Read-only timetables, My Timetable (assigned group), own profile picture & password |

---

## Useful Commands

- **Run the automated test suite** (uses in-memory SQLite, safe for your local DB):
  ```bash
  php artisan test
  ```
- **Run a system health check** (verifies app, DB connection, and folder permissions and logs to `storage/logs/system-status.log`):
  ```bash
  php artisan system:status
  ```
- **Reset and re-seed the database from scratch**:
  ```bash
  php artisan migrate:fresh --seed
  ```

---

## Project Structure

```text
app/
├── Console/Commands/       # system:status health check command
├── Exceptions/             # Exception handler logging to system-status.log
├── Http/
│   ├── Controllers/        # Timetable, Student/User, Subject, Group, Hall, Profile, Home
│   └── Middleware/         # EnsureUserHasRole ('role'), LogSystemStatus
├── Models/                 # User, Timetable, Subject, Group, Hall, Day
└── Services/               # TimetableClashService, IcsExportService
database/
├── factories/              # UserFactory (with admin/lecturer/student states)
├── migrations/             # Schema migrations
└── seeders/                # Day, Group, User, Hall, Subject, Timetable seeders
resources/views/
├── layouts/                # AdminLTE main layout (template.blade.php)
├── profile/                # User profile settings
└── timetables/             # Weekly grid, table, filters, print styles, forms
tests/Feature/              # Feature tests covering CRUD, RBAC, clashes, grid, export, profile, logging
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
