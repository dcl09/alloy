# Alloy

> A comprehensive web platform for fitness center management, class scheduling and equipment monitoring.


### Project Preview

<div align="center">
  <a href="docs/demo.webp">
    <img src="docs/video-thumbnail.png" alt="Watch Demo Video" width="85%">
  </a>
  <p><em>Click above to watch the full walkthrough video</em></p>
</div>

<br>

<div align="center">
  <img src="docs/admin_dashboard.png" alt="Admin Dashboard" width="32%"/>
  <img src="docs/trainer_dashboard.png" alt="Trainer Schedule" width="32%"/>
  <img src="docs/member_dashboard.png" alt="Member Area" width="32%"/>
</div>

## Table of Contents

- [Project Preview](#project-preview)
- [Installation & Setup](#installation--setup)
  - [Database Initialization](#database-initialization)
  - [Launch Development Server](#launch-development-server)
- [Default Test Credentials](#default-test-credentials)
- [Implemented Features](#implemented-features)
  - [General Features](#general-features)
  - [Member Capabilities](#member-capabilities)
  - [Trainer Features](#trainer-features)
  - [Administrator Features](#administrator-features)
- [Additional & Advanced Requirements](#additional--advanced-requirements)
- [Security Architecture](#security-architecture)
- [Academic Context](#academic-context)
- [Credits](#credits)

## Installation & Setup

### Database Initialization

Create and populate the SQLite database:

```bash
sqlite3 database/database.db < database/database.sql

```

### Launch Development Server

```bash
php -S localhost:9000

```

Open your browser and navigate to `http://localhost:9000`.

## Default Test Credentials

| Role | Username | Password | Notes |
| --- | --- | --- | --- |
| **Admin** | `admin` | `1234` | Full platform control & analytics |
| **Member** | `member` | `1234` | Standard tier member account |
| **Trainer** | `trainer1` | `1234` | Personal trainer with assigned classes |
| **Trainer** | `trainer2` | `1234` | Personal trainer |
| **Trainer** | `trainer3` | `1234` | Personal trainer |

## Implemented Features

### General Features

* **Authentication**: User registration, secure login, and session logout.
* **Profile Management**: Update name, username, password, and upload profile photos.

### Member Capabilities

* **Class Schedule & Booking**: Browse fitness class schedules filtered by type, trainer, day, and time slot.
* **Capacity Tracking**: Real-time enrollment and cancellation with dynamic capacity enforcement.
* **Trainer Profiles**: Inspect instructor bios, certifications, and assigned classes.
* **Gym Floor Availability**: Check live equipment status and occupancy in the main training floor.
* **Reviews & Ratings**: Submit ratings and reviews for completed classes.

### Trainer Features

* **Profile Customization**: Manage bio, specializations, and professional certifications.
* **Roster Management**: View detailed member attendance rosters for assigned classes.
* **Schedule Tracking**: Monitor upcoming teaching timetables and class allocations.

### Administrator Features

* **User Lifecycle Management**: Create, update, suspend, or deactivate member and trainer accounts.
* **Role Elevation**: Elevate existing accounts to administrator status.
* **Catalog Management**: Create, edit, and organize fitness class offerings and assign instructors.
* **Equipment Control**: Track, update availability, schedule maintenance, and register new gym floor equipment.

## Additional & Advanced Requirements

* **Tiered Membership Plans**: Subscription tiers with dynamic access rights and in-app upgrades.
* **Equipment Reservation Engine**: Time-slot reservation mechanism for specific equipment in the main workout zone.
* **Member Dashboard**: Dedicated hub showing active plans, upcoming class reservations, booked equipment, and live facility metrics.
* **Trainer Analytics Dashboard**: Attendance statistics, rating summaries, and class engagement trends.
* **Admin Analytics Dashboard**: High-level operational metrics, facility usage, popular classes, and member retention rates.
* **Dispute & Support System**: In-app ticketing pipeline allowing members to report faulty equipment or scheduling issues with admin resolution workflows.
* **Public REST API**: Endpoints allowing external consumers to query class timetables, equipment states, and trainer rosters.

## Security Architecture

* **SQL Injection Mitigation**: Prepared statements and parameterized queries via PDO across all database transactions.
* **Cross-Site Scripting (XSS)**: Context-aware HTML entity encoding and strict payload sanitization on dynamic outputs.
* **Cross-Site Request Forgery (CSRF)**: Anti-CSRF session token validation on state-altering requests (`POST`, `PUT`, `DELETE`).
* **Authentication Security**: Secure password hashing and verification using `password_hash()` and `password_verify()` (bcrypt).

## Academic Context

* **Institution**: Faculdade de Engenharia da Universidade do Porto (FEUP)
* **Curricular Unit**: Linguagens e Tecnologias Web ([FEUP-L.EIC019](https://sigarra.up.pt/feup/pt/ucurr_geral.ficha_uc_view?pv_ocorrencia_id=501681))
* **Semester**: 2nd Year, 2nd Semester

## Credits

| Name | Github |
| :--- | :--- |
| **Bruno Brandão** | [je8ix](https://github.com/je8ix)|
| **Daniel Lobo** | [dcl09](https://github.com/dcl09) |
| **Contributor** | |
