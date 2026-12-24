# Refrigeration Service Management — Laravel

> **Source snapshot (24 December 2026):** This review branch contains the extended work-order, organization scoping, field report, inventory, billing and payment implementation recovered from the VPS demonstration. It excludes the environment configuration, runtime database, private attachments and demo access credentials. The deployed bundle did not contain the complete newer test suite or original frontend build source. This is intentional source-review evidence, not a verified production or reproducible release. The original main branch and live deployment are unchanged.


A business operations application designed for a refrigeration and technical-maintenance company. It brings service jobs, staff activity, stock records and commercial documents into one workflow rather than relying on disconnected tools.

**Developer portfolio:** [Anass Benameur](https://anass.elevya.tech/)

## The workflow

```text
Manager plans an intervention
        ↓
Technician views assigned work
        ↓
Technician completes the task / report
        ↓
Office prepares the relevant commercial documents
```

This repository demonstrates the application source. The separately deployed Azur Froid demonstration is an illustrative version of the domain; this historical checkout should not be assumed to match it exactly.

## Features represented in the source

| Area | Scope |
| --- | --- |
| Intervention management | Task scheduling, assignment, completion and repair records |
| Technician workflow | Assigned task list, manager/technician navigation and intervention reports |
| Commercial documents | Quotes, invoices, purchase orders and delivery notes; PDF export routes |
| Operations | Employee and supplier records, articles, stock movements, customer receipts and cash operations |
| Dashboard | Manager reporting and operational overview |

The task-planning controller contains role checks and an assigned-technician completion check. These are examples of application-level rules; they are not a claim that every authorization path has been security-audited.

## Technology

- PHP 8.1+ and Laravel 10
- Eloquent ORM and relational database migrations
- Blade-based application views, Vite and Bootstrap
- Dompdf for document generation
- PHPUnit for the test framework

Key entry points: [web routes](routes/web.php), [task-planning controller](app/Http/Controllers/TachePlanningController.php), [backend dependencies](composer.json) and [frontend dependencies](package.json).

## Local setup

Use a disposable local database with fictional records. Review the configuration and dependencies before use; never reuse production credentials or import real customer records.

```bash
composer install
# Create .env from the available example/configuration; set local database settings.
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

## Verification

```bash
# Run with isolated test configuration
php artisan test
```

The repository contains a PHPUnit configuration. A clean local build, application tests and full authorization checks are separate verification tasks; no passing build or customer performance metric is asserted here.

## Project status

A portfolio source snapshot illustrating an operational workflow and its technical implementation. Any production use requires a fresh deployment and security review. Third-party dependencies retain their respective licenses.
