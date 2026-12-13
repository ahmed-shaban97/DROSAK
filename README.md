# DROSAK – Smart Private Lessons Management System

**DROSAK** is a Laravel-based Learning Management System (LMS) designed to help private teachers and educational centers manage their educational operations through one centralized platform.

The system provides dedicated dashboards and workflows for teachers, assistants, students, and parents, covering student management, groups, attendance, educational content, grades, subscriptions, payments, and notifications.

---

## Project Overview

Managing private lessons often involves multiple disconnected tools for tracking students, attendance, payments, educational materials, and communication with parents.

DROSAK aims to centralize these operations in one system, making daily management easier and providing better visibility into students' academic and financial activities.

## Main Features

### 1. Role-Based Access Control

The system uses a unified authentication system with role-based access:

- **Teacher:** Manages educational groups, students, assistants, schedules, attendance, grades, subscriptions, and payments.
- **Assistant:** Helps teachers manage students, groups, educational content, attendance, grades, and financial operations within the teacher's scope.
- **Student:** Accesses enrolled groups, educational materials, assignments, exams, grades, and subscription information.
- **Parent:** Views information and subscription details related to their children.
- **Admin:** An administrative role is defined in the authentication structure; its dashboard and management features are still under development.

### 2. Student & Group Management

- Create and manage student records.
- Organize students into educational groups.
- Associate assistants with teachers.
- Manage group schedules.
- Support parent-student relationships.

### 3. Attendance Management

- Record student attendance for each group.
- Track attendance history.
- View student attendance reports.
- Associate attendance records with the user who recorded them.

### 4. Educational Content

- Manage lessons, assignments, and exams.
- Organize content by educational group.
- Allow students to access their group materials.
- Support assignment submissions.

### 5. Grades & Academic Tracking

- Record and manage student grades.
- Associate grades with educational content and groups.
- View individual student grade reports.

### 6. Subscriptions & Payments

- Manage student subscriptions to educational groups.
- Track subscription status and validity dates.
- Record payments and payment status.
- Track payment and subscription information.
- Support payment refunds.

### 7. Parent Dashboard

- Allow parents to access their accounts.
- View their children's educational and subscription information.
- Support parents associated with multiple students.

### 8. Notifications & Activity Logs

- Manage system notifications.
- Support read/unread notification states.
- Track important system activities using activity logs.

---

## Tech Stack

| Technology | Usage |
|---|---|
| PHP 8.2+ | Backend programming language |
| Laravel 12 | Backend framework |
| MySQL | Relational database |
| Eloquent ORM | Database operations and relationships |
| Blade | Server-side templating |
| JavaScript | Frontend interactions |
| Vite | Frontend asset bundling |
| Tailwind CSS | UI styling |
| Alpine.js | Lightweight frontend interactions |
| Laravel Breeze | Authentication scaffolding |
| Laravel Sanctum | API authentication dependency |
| Spatie Activitylog | Activity logging |
| Pest PHP | Testing |

---

## Architecture & Design

The project follows Laravel's MVC architecture and uses additional application-level components to organize business logic and authorization.

Key implementation concepts include:

- **MVC Architecture:** Separating models, views, and controllers.
- **Eloquent Relationships:** Managing relationships between users, students, teachers, groups, subscriptions, and payments.
- **Form Requests:** Handling request validation.
- **Policies:** Managing resource-level authorization.
- **Middleware:** Enforcing authentication and role-based access.
- **Service Classes:** Encapsulating reusable business logic.
- **Traits:** Sharing common behavior, including teacher-context handling.
- **PHP Enums:** Representing roles and status values.
- **Database Transactions:** Protecting related database operations.
- **Polymorphic Relationships:** Supporting notifications for different entity types.

### Project Structure

```text
app/
├── Enums/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Assistant/
│   │   ├── Auth/
│   │   ├── Parent/
│   │   ├── Student/
│   │   └── Teacher/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
├── Services/
└── Traits/

database/
├── factories/
├── migrations/
└── seeders/

resources/
├── css/
├── js/
└── views/

routes/
├── web.php
├── student.php
├── teacher.php
├── assistant.php
└── parent.php

tests/
```

---

## Installation & Setup

### Requirements

Make sure you have the following installed:

- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL
- Git

### 1. Clone the Repository

```bash
git clone https://github.com/ahmed-shaban97/DROSAK.git

cd DROSAK
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Configure Environment Variables

Create your environment file:

```bash
cp .env.example .env
```

On Windows CMD, you can use:

```cmd
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Configure the Database

Create a MySQL database, then update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 8. Start the Laravel Development Server

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

---

## Testing

The project uses **Pest PHP** with Laravel's testing tools.

Run the test suite using:

```bash
php artisan test
```

---

## Current Development Status

DROSAK is an ongoing project.

The core workflows for teachers, assistants, students, and parents have been developed. Some areas, including the administrative dashboard and API implementation, still require further development and testing.

The project continues to evolve with improvements to business logic, authorization, data integrity, and overall application structure.

---

## Author

**Ahmed Shaban Reyad**

GitHub: [@ahmed-shaban97](https://github.com/ahmed-shaban97)

Project Repository: [DROSAK](https://github.com/ahmed-shaban97/DROSAK)

---

*Built with Laravel and a focus on solving real-world educational management challenges.*
