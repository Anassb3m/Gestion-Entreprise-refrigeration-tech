# Security and release assurance

**Assessment date: 24 December 2026.** This is a tested public-source review, not a production deployment or security certification.

## What was verified

- PHP 8.4.29, Composer 2.11.4, Laravel 12.78.0, PHPUnit 11.5.58, Node 24.24.0/npm 11.21.3; locked dependency installation and asset build.
- Complete SQLite suite: 39 tests, 444 assertions, including the original 38 tests and one organization-defaults regression test.
- MySQL-compatible integration: 27 tests, 261 assertions, actual local MariaDB 11.8.9 server over PDO MySQL. Cross-engine tests use tenant isolation, scoped references, staff invitations, work-order and report workflows, invoicing, inventory and cash operations. This does not exercise concurrent traffic or prove parity with a particular production database.
- Disposable SQLite recovery drill: restore seven synthetic work orders and one verified dummy attachment; deliberate attachment loss was correctly detected.
- Authorization and secret-handling evidence: tests cover cross-tenant isolation, unauthorized staff invitations, activation and reset links, private report download, hosted demo isolation and fail-closed readiness. The demo seeder refuses production and the public review source contains no actual hosted credentials. Application keys and test passwords are generated. Test bootstrap refuses unintended database targets and mail/queue/cache/session transports.
- CI runs the full SQLite suite, MariaDB integration gate and recovery exercise on both review and main, and has a separate audit job. The workflow is read-only and does not deploy.

## Dependency advisory remediation

Registry audits before remediation found **142 Composer advisories across 22 packages** (1 critical, 29 high, 90 medium, 22 low), and **12 vulnerable npm dependencies** (2 critical, 8 high, 2 moderate). Applications on Laravel 10 cannot be made current by lockfile refresh alone: advisory constraints on the framework, Carbon and serializable-closure required a supported framework upgrade. An intermediate Laravel 10.50.5 candidate removed the critical finding but still had 38 Composer advisories. It was not selected.

The selected source targets PHP 8.4 and Laravel 12, with compatible Sanctum, Collision, PHPUnit and Vite 6. Dependencies were resolved through normal Composer advisory blocking, without persistent advisory policy exclusions. The framework upgrade exposed a Carbon 3 timezone incompatibility on new organization model instances; the code now mirrors the existing database defaults in-memory, preserving custom timezones. A regression test verifies the fix. All original application tests continue to pass.

Fresh full and production-scope registry audits of these exact lockfiles found **zero known Composer advisories and zero known npm vulnerabilities**. These counts can change as advisory databases evolve. Sass deprecation warnings remain during the successful frontend build. Registry advisory scans cannot find arbitrary application bugs or prove the absence of vulnerabilities.

## Release checklist (not performed on a production system)

1. Confirm the target environment supports PHP 8.4 and the Composer extensions in the lock file; review Laravel 10→11→12, Sanctum, Carbon and Vite upgrade notes. Verify actual deployment image and database version, rather than assuming they match this test environment.
2. Identify and rotate any legacy demo or shared account passwords that may have been used in a real environment. Removed literals remain in historical commits, so removing them from current source is not credential revocation.
3. Generate and preserve independent environment secrets through the hosting platform, with access limited to operators. Never copy example or synthetic test credentials. Set production app debug off, secure HTTPS and cookie settings, and verify intended mail, queue, cache and storage providers. For the hosted demo, preserve the invitation gate and blocked real mail.
4. Back up the real database and attachments to an authorized private storage location. Rehearse a restore on a private staging copy; run migrations and check existing records, foreign keys, document totals and isolation. The disposable recovery drill is not evidence of real backups or production migration parity.
5. Run the published functional and advisory gates against the selected commit. Test real PDF generation, role permissions, representative workflows, queue failures, and database concurrency in staging. Complete independent application security review and load test where required.
6. Confirm invoice/tax requirements with qualified local expertise. No regulatory compliance or production-readiness certification is claimed.
7. Obtain explicit deployment authorization, prepare cutover and rollback instructions, and monitor health/errors after rollout. This review does not modify live systems.
