# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Existing codebase: PHP, MySQL/MariaDB, HTML/CSS/JavaScript, and Bootstrap 5.3.3.

## Users

- Primary user: gym member who wants to register, choose a membership package, make payments, monitor membership status, view payment history, and receive due-date reminders.
- Secondary users: administrators who manage members, facilities, information, payments, reminders, and gym operations.
- Owner: manages administrators and member data and monitors the gym management system.

## Product Purpose

Pangeran Gym is a web-based gym management system that gives prospective and active members access to gym information and membership services while helping staff administer memberships and payments in one place.

## Positioning

The meaningful differentiator is an end-to-end membership lifecycle: registration, package selection, payment submission or verification, active-period tracking, and automated due-date reminders are connected in one system.

## Operating Context

Users access the system through a public website or role-based dashboards. Members operate in the public/member area, administrators operate in the admin area, and owners operate in the owner area. Payment workflows support transfer, e-wallet, and cash-at-cashier methods. The system is used for Indonesian gym operations and member administration.

## Capabilities and Constraints

- Public pages show gym information, promotions, facilities, personal trainers, membership packages, and registration/login actions.
- Members can register, log in, reset passwords, choose packages, submit payments, upload proof of transfer, view payment history, and receive notifications.
- Administrators can manage facilities, information, members, payment verification, cash payments, and reminders.
- Owners can manage administrators and view/manage member information.
- Membership records have waiting, active, due-soon/expired, and inactive states.
- Existing packages use 1-, 3-, and 6-month durations.
- Payment data and membership state are stored in MySQL.
- The project uses an Indonesian interface and copy.
- A one-time registration fee is configured as an application setting.

## Brand Commitments

- Product name: Pangeran Gym.
- Existing public identity uses a Pangeran Gym logo and Indonesian gym copy.
- Existing brand assets are stored in `assets/img/`, including logo, hero, facility, information, and trainer images.
- No additional brand, voice, or visual commitments were supplied beyond the existing implementation.

## Evidence on Hand

- Public entry point: `index.php`.
- Member, admin, and owner route areas are documented in the repository structure.
- Database schema and seed data: `database/pangeran_gym.sql`.
- Project overview: `deskripsi/deskripsi_proyek.md`.
- Public navigation and metadata: `includes/header_publik.php`.
- Existing CSS, Bootstrap integration, logo, and image assets under `assets/`.
- No formal testimonials, case studies, benchmarks, or external deployment evidence are present.

## Product Principles

- Keep the membership lifecycle clear and connected.
- Preserve role separation between members, administrators, and owner.
- Make payment and membership status understandable through direct status information.
- Keep the Indonesian gym operating context primary.
- Build on existing PHP/MySQL conventions and assets before introducing new dependencies.
