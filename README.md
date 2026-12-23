<div align="center">
<a href="https://github.com/dulanjayabhanu/OSMS">
<img src="assets/logo.png" alt="Salpila Main Logo" width="140" height="140">
</a>
<h1 align="center">Online Student Management System</h1>
</div>

## Overview

OSMS is a web-based student management system designed to support remote education management. It provides separate, role-based interfaces for administrators, teachers, students, and academic officers, covering user registration, lesson notes, assignments, and marks management.

The project was originally developed as a first-year university project using plain PHP and MySQL, without any framework.

<div>
  <img src="assets/osms_manage_teachers.png" alt="OSMS Manage Teachers" style="border-radius: 10px; margin: 10px;">
</div>

## Table of Contents

- [Features](#features)
- [Technology Stack](#technology-stack)
- [Getting Started](#getting-started)
  - [Run with Docker](#run-with-docker)
  - [Run with XAMPP or WAMP](#run-with-xampp-or-wamp)
- [Usage](#usage)
- [How It Works](#how-it-works)
- [Security](#security)
- [Known Limitations](#known-limitations)
- [Contributing](#contributing)
- [License](#license)
- [Contact](#contact)

## Features

### Administrator
- Sign in and manage administration settings
- Send registration invitations to teachers and academic officers
- Manage teachers, academic officers, and students
- View results
- Update profile

### Teacher
- Add lesson notes
- Create assignments
- View submitted answer sheets
- Add assignment marks
- Update profile

### Student
- Download assignments
- View lesson notes
- Upload answers
- Update profile

### Academic Officer
- Register students and send verification codes
- View assignment marks submitted by teachers
- Release marks to students
- Update profile

## Technology Stack

| Layer | Technologies |
|---|---|
| Backend | PHP (no framework) |
| Frontend | HTML, CSS, Bootstrap, JavaScript, AJAX, JSON |
| Database | MySQL |
| Local environment | Docker Compose or XAMPP/WAMP |

## Getting Started

### Run with Docker

No local PHP or MySQL installation is required, only [Docker](https://www.docker.com/).

1. Clone the repository:
   ```bash
   git clone https://github.com/dulanjayabhanu/OSMS.git
   cd OSMS
   ```
2. Start all services:
   ```bash
   docker compose up -d --build
   ```
3. Open the application at `http://localhost:8080`.
4. Optional: manage the database with Adminer at `http://localhost:8888`
   (server: `db`, username: `root`, password: `root`, database: `osms`).

The database is created automatically from `osms.sql` on the first start. To reset the database and re-import the SQL file:

```bash
docker compose down -v
docker compose up -d --build
```

To view application logs, including failed database queries:

```bash
docker compose logs web
```

The Docker setup consists of three services:

| Service | Description | Port |
|---|---|---|
| `web` | PHP 8.2 with Apache and the `mysqli` extension | 8080 |
| `db` | MySQL 8.0, initialised from `osms.sql` | 3306 |
| `adminer` | Web-based database manager | 8888 |

> **Note:** The credentials in `docker-compose.yml` (`root` / `root`) are intended for local development only. Do not use them in production.

### Run with XAMPP or WAMP

1. Clone the repository into your web server directory (for example, `htdocs` in XAMPP):
   ```bash
   git clone https://github.com/dulanjayabhanu/OSMS.git
   ```
2. Create a MySQL database named `osms` and import the `osms.sql` file.
3. Check the database settings in `connection.php`. By default it connects to `localhost` on port `3306` with user `root` and an empty password.
4. Start Apache and MySQL from your control panel.

## Usage

1. Open your browser and go to `http://localhost:8080` (Docker) or `http://localhost/OSMS` (XAMPP/WAMP).
2. Sign in as an administrator, teacher, student, or academic officer using the corresponding credentials.

## How It Works

<div>
  <img src="assets/osms_manage_students.png" alt="OSMS Manage Teachers" style="border-radius: 10px; margin: 10px;">
</div>

### Registration Process

- **Administrator:** Manages the entire system and sends registration invitations.
- **Teacher:** Receives an email containing a username, password, and a one-time verification code from the administrator.
- **Academic Officer:** Follows the same process as a teacher, and is responsible for student registration and marks release.
- **Student:** Receives a verification code from an academic officer to verify the account.

### Business Rules

- Teachers submit assignment marks to academic officers, who release them to students.
- Students have free access for one month and must pay for continued access after the trial period.
- Only the administrator can update a student's grade.

## Security

All database queries are executed through `Database::query()` in `connection.php`, which uses prepared statements with bound parameters to prevent SQL injection. Sign-in processes also regenerate the session ID after a successful sign-in, and passwords are no longer stored in cookies or session data.

SQL injection hardening in the sign-in processes was reported and fixed by Peter Wilfahrt ([@p-w](https://github.com/p-w)).

Every `*Process.php` endpoint loads `auth.php`, which enforces a default-deny access policy. Each endpoint must be listed in `$endpointPolicy` as either public or restricted to specific roles (`adminUser`, `officer`, `teacher`, `student`). Requests without a session receive a 401 response, requests from a role that is not allowed receive a 403 response, and endpoints that are not listed are rejected.

Missing authentication and authorization on the process endpoints was reported by Bruno Coelho Moraes ([@BrunoCoelho-dev](https://github.com/BrunoCoelho-dev)).

If you discover a security issue, please report it privately to the contact address below instead of opening a public issue.

## Known Limitations

This is a legacy project and some areas are still being modernised:

- Passwords are not hashed yet. Migrating to `password_hash()` and `password_verify()` is planned.
- The remember-me feature stores only the username. A token-based approach is planned.
- Sign-in pages still contain leftover code that reads the old password cookie, which is planned for cleanup.
- All source files are in the project root, and the code does not follow a framework or standard directory layout.
- Access control is role-based. Per-record ownership checks (for example, preventing a user from acting on another user's record) are not enforced everywhere yet.
- Some state-changing endpoints still accept GET requests and should be moved to POST.

## Contributing

Contributions are welcome.

1. Fork the repository.
2. Create a feature branch (`git checkout -b feature/your-feature`).
3. When adding a `*Process.php` endpoint, add `require_once "auth.php";` at the top of the file and register the endpoint in `$endpointPolicy` in `auth.php`. Unregistered endpoints are denied by default.
4. Commit your changes using [Conventional Commits](https://www.conventionalcommits.org/) (for example, `fix(security): ...`).
5. Push the branch and open a pull request.

## License

This project is licensed under the Apache License. See the `LICENSE` file for details.

## Contact

For questions or feedback, contact dulanjaywebs@gmail.com.