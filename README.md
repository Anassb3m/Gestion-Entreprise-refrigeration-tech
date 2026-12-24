# Refrigeration Service Management — Laravel

> **Reviewed source (24 December 2026):** This branch combines the extended application recovered from the VPS demonstration with the original development frontend and test source, sanitized for public review. It excludes live environment configuration, real databases, private attachments and hosted demo credentials. The reviewed branch is not deployed; the main branch and live application are unchanged.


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

- PHP 8.4 and Laravel 12
- Eloquent ORM and relational database migrations
- Blade-based application views, Vite and Bootstrap
- Dompdf for document generation
- PHPUnit for the test framework

Key entry points: [web routes](routes/web.php), [task-planning controller](app/Http/Controllers/TachePlanningController.php), [backend dependencies](composer.json) and [frontend dependencies](package.json).

## Local setup and verification

See [clean installation and verification](docs/verification.md) for the locked dependency installs, isolated PHPUnit tests, frontend build and synthetic backup recovery drill. The commands use disposable synthetic data only.

The verified local setup exercises authorization and organization scoping, work-order state and reporting, invoice and inventory workflows, employee invitations, password recovery, hosted-demo isolation and recoverability. The selected integration suite also runs on a real disposable MariaDB server using Laravel’s MySQL connection. See [security and release assurance](docs/security-assurance.md) for dated test and dependency-audit results, migration risks, and the remaining production gates.

## Project status

A portfolio source snapshot illustrating an operational workflow and its technical implementation. Any production use requires a fresh deployment and security review. Third-party dependencies retain their respective licenses.
