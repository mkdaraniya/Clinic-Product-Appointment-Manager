# Clinic Product & Appointment Manager

A Laravel 10 application for clinics to manage **patient appointments** and a **product catalogue**, with role-based access for admins and clinicians, a versioned **REST API** (Laravel Sanctum) and an **activity log** of every change.

## Features

- **Appointments:** create, update and track appointments (patient, clinic location, clinician, date, status)
- **Role-based access:** admins see all appointments; clinicians see only their own (`forClinician` query scope)
- **Product catalogue:** products with categories and subcategories, price, quantity and active status
- **Activity log:** a reusable `ActivityLogTrait` records changes to users, products and appointments
- **Authentication:** registration, login, email verification and password reset (web + API)
- **REST API v1:** token-based API with Sanctum, protected by auth and email-verification middleware
- **Lookups API:** categories, subcategories by category, and clinicians, for dynamic dropdowns
- **Dashboard & profile** pages for signed-in users

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.1+, Laravel 10 |
| API auth | Laravel Sanctum |
| Database | MySQL |
| Frontend | Blade, Tailwind CSS, Alpine.js, Axios |
| Build | Vite |

## API Overview (`/api/v1`)

| Method | Endpoint | Description |
|---|---|---|
| POST | `/auth/register` | Register a user |
| POST | `/auth/login` | Log in and receive a token |
| POST | `/auth/password/email` | Send a password reset link |
| POST | `/auth/password/reset` | Reset the password |
| POST | `/auth/logout` | Log out (revoke token) |
| GET / POST | `/products` | List / create products |
| GET / PUT / DELETE | `/products/{id}` | View / update / delete a product |
| GET / POST | `/appointments` | List / create appointments |
| GET / PUT / DELETE | `/appointments/{id}` | View / update / delete an appointment |
| GET | `/lookups/categories` | Product categories |
| GET | `/lookups/subcategories/{category}` | Subcategories of a category |
| GET | `/lookups/clinicians` | Clinicians for appointment forms |

All routes except register, login and password reset need a Sanctum token and a verified email.

## Getting Started

**Requirements:** PHP 8.1+, Composer, MySQL, Node.js 18+

```bash
git clone https://github.com/mkdaraniya/Clinic-Product-Appointment-Manager.git
cd Clinic-Product-Appointment-Manager

composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
# Create a MySQL database and update DB_* values in .env

php artisan migrate --seed
php artisan serve
```

Open `http://localhost:8000`.

## Demo Accounts (seeded)

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Clinician | clinician@example.com | password |

> These are local demo accounts from `database/seeders/DatabaseSeeder.php`. Change them before any real use.

## Author

**Milind Daraniya**, Senior PHP Laravel / Full Stack Developer
[milinddaraniya.com](https://milinddaraniya.com) · [LinkedIn](https://www.linkedin.com/in/milind-daraniya) · [GitHub](https://github.com/mkdaraniya)
