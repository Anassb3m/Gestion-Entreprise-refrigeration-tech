# Reproducible verification

Run from a fresh checkout, never in a production application directory. This review branch excludes real databases, attachments, environment secrets and private business materials. Use only the supplied fictional fixtures.

## Requirements

Verified locally with Laravel 12.78.0, PHP 8.4.29, Composer 2.11.4, PHPUnit 11.5.58, Node 24.24.0 and npm 11.21.3, plus Python 3.11+ for the recovery drill. Install the PHP extensions required by the lock file, including PDO SQLite, mbstring, DOM/XML, curl, zip, intl and gd.

## Run all checks

```sh
composer install --no-interaction --prefer-dist --no-scripts --no-plugins
test ! -e .env || { echo "Expected a clean checkout without .env"; exit 1; }
php -r 'echo "APP_ENV=testing\nAPP_URL=http://localhost\nAPP_KEY=base64:".base64_encode(random_bytes(32))."\nDB_CONNECTION=sqlite\nDB_DATABASE=:memory:\nCACHE_DRIVER=array\nSESSION_DRIVER=array\nQUEUE_CONNECTION=sync\nMAIL_MAILER=array\nHOSTED_DEMO=false\n";' > .env
php artisan package:discover
composer check-platform-reqs --lock
npm ci --ignore-scripts --no-audit --no-fund
npm run build
php vendor/bin/phpunit --colors=never
python3 scripts/test-recovery.py
```

The tests use isolated SQLite, in-memory mail/cache/session, synchronous queues and synthetic data. The recovery drill creates its own temporary SQLite database and one synthetic attachment, restores them, and verifies that deliberate attachment loss is detected. Do not run it against a real customer database.

## Local demonstration

For a separate disposable local development checkout, copy `.env.example` to `.env`, create a local application key with `php artisan key:generate`, configure a dedicated empty SQLite file named `service-demo.sqlite`, install locked dependencies, migrate, and run `php artisan db:seed --class=ServiceDemoSeeder`. The service demo seeder refuses production and non-dedicated databases. Set a newly generated local-only `DEMO_SEED_PASSWORD` in your local environment before seeding if interactive login is needed; the seeder otherwise assigns unpredictable random passwords. Never reuse a shared hosted or real credential. The ordinary registration flow is also available for local development. The example configuration logs mail and does not send real invitations.

## MySQL-compatible integration suite

The example application configuration defaults to MySQL. The hosted demonstration and its synthetic seeder use SQLite intentionally, so those demo-specific tests remain in the complete SQLite suite. A separate integration configuration selects the cross-engine workflow tests for a real MySQL-compatible server.

Create **an empty disposable database only** named `azur_integration_test` on a MariaDB 11.8 test instance, create a limited account `azur_test` restricted to that database, and generate an ephemeral password. Never point this suite at an existing database: Laravel's RefreshDatabase trait recreates the schema. The guard in the test bootstrap refuses non-testing environments, other database names/users, non-loopback hosts, URL overrides, Unix sockets, empty credentials and non-isolated mail/queues.

Run after building the frontend assets, using a temporary environment with the test user password and local port:

```sh
# Export DB_PASSWORD only from your disposable test setup (never a production password).
DB_PORT=3306 php vendor/bin/phpunit --configuration phpunit.mysql.xml --colors=never
```

The workflow uses an ephemeral MariaDB service with per-run test-only credentials and runs this suite after the complete SQLite suite. The exact local verified database was MariaDB 11.8.9 with PDO MySQL.

## Dependency audits

```sh
composer audit --locked
composer audit --locked --no-dev
npm audit
npm audit --omit=dev
```

The separate advisory-audit CI job returns nonzero when the registry reports vulnerabilities; its status is independent of functional test results. Audit results are time-sensitive, not a guarantee of security. See the [security assurance report](security-assurance.md).

## Result interpretation

A passing PHP suite, asset build, and synthetic recovery drill demonstrate that this reviewed source installs and exercises the application in the tested configuration. They do not establish production integration, real database parity, full security assurance, regulatory compliance, coverage or load capacity. Existing Sass deprecation warnings are not build failures and remain technical debt.

The repository has a read-only GitHub Actions workflow for pushes and pull requests targeting the review branch or main. No deployment action or application secret is required.
