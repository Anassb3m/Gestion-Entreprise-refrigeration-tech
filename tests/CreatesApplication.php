<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     */
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // RefreshDatabase may drop and recreate schema. Fail closed if a developer
        // accidentally points a test run at a non-disposable application database.
        $config = $app['config'];
        $connection = $config->get('database.default');
        $integration = (string) env('AZUR_MYSQL_INTEGRATION', '') === '1';
        $db = $config->get('database.connections.'.$connection, []);
        $sqliteSafe = ! $integration && $connection === 'sqlite'
            && ($db['database'] ?? null) === ':memory:' && empty($db['url']);
        $mysqlSafe = $integration && $connection === 'mysql'
            && ($db['database'] ?? null) === 'azur_integration_test'
            && ($db['username'] ?? null) === 'azur_test'
            && ($db['host'] ?? null) === '127.0.0.1'
            && empty($db['url']) && empty($db['unix_socket'])
            && (int) ($db['port'] ?? 0) >= 1024
            && ! empty($db['password']);
        if (! $app->environment('testing') || (! $sqliteSafe && ! $mysqlSafe)) {
            throw new \RuntimeException('Refusing tests outside the disposable database configuration.');
        }
        if ($config->get('mail.default') !== 'array' || $config->get('queue.default') !== 'sync'
            || $config->get('cache.default') !== 'array' || $config->get('session.driver') !== 'array') {
            throw new \RuntimeException('Tests require isolated mail, queue, cache and session transports.');
        }

        return $app;
    }
}
