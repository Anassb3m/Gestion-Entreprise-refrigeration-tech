# Reproducible verification

Run from a fresh checkout, never in a production application directory. This review branch excludes real databases, attachments, environment secrets and private business materials. Use only the supplied fictional fixtures.

## Requirements

Verified locally with PHP 8.4.29, Composer 2.11.4, PHPUnit 10.5.45, Node 24.24.0 and npm 11.21.3, plus Python 3.11+ for the recovery drill. Install the PHP extensions required by the lock file, including PDO SQLite, mbstring, DOM/XML, curl, zip, intl and gd.

## Run all checks

```sh
composer install --no-interaction --prefer-dist --no-scripts --no-plugins
test ! -e .env || { echo "Expected a clean checkout without .env"; exit 1; }
php -r 'echo "APP_ENV=testing\nAPP_URL=http://localhost\nAPP_KEY=base64:".base64_encode(random_bytes(32))."\nDB_CONNECTION=sqlite\nDB_DATABASE=:memory:\nCACHE_DRIVER=array\nSESSION_DRIVER=array\nQUEUE_CONNECTION=sync\nMAIL_MAILER=array\nHOSTED_DEMO=false\n";' > .env
php artisan package:discover
npm ci --ignore-scripts --no-audit --no-fund
npm run build
php vendor/bin/phpunit --colors=never
python3 scripts/test-recovery.py
```

The tests use isolated SQLite, in-memory mail/cache/session, synchronous queues and synthetic data. The recovery drill creates its own temporary SQLite database and one synthetic attachment, restores them, and verifies that deliberate attachment loss is detected. Do not run it against a real customer database.

## Local demonstration

For a separate disposable local development checkout, copy `.env.example` to `.env`, create a local application key with `php artisan key:generate`, configure a dedicated empty SQLite file named `service-demo.sqlite`, install locked dependencies, migrate, and run `php artisan db:seed --class=ServiceDemoSeeder`. The service demo seeder refuses production and non-dedicated databases. Set a newly generated local-only `DEMO_SEED_PASSWORD` in your local environment before seeding if interactive login is needed; the seeder otherwise assigns unpredictable random passwords. Never reuse a shared hosted or real credential. The ordinary registration flow is also available for local development. The example configuration logs mail and does not send real invitations.

## Result interpretation

A passing PHP suite, asset build, and synthetic recovery drill demonstrate that this reviewed source installs and exercises the application in the tested configuration. They do not establish production integration, real database parity, full security assurance, regulatory compliance, coverage or load capacity. Existing Sass deprecation warnings are not build failures and remain technical debt.

The review branch has a read-only GitHub Actions workflow to run the same checks on review-branch pushes and pull requests targeting that branch. No deployment action or application secret is required.
