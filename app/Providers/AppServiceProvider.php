<?php

namespace App\Providers;

use App\Database\SqliteFunctions;
use Illuminate\Database\Connection;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Offline installs run on SQLite: teach it the MySQL functions our raw queries use.
        Connection::resolverFor('sqlite', function ($connection, $database, $prefix, $config) {
            $withFunctions = function () use ($connection) {
                $pdo = $connection instanceof \Closure ? $connection() : $connection;
                SqliteFunctions::register($pdo);

                return $pdo;
            };

            return new SQLiteConnection($withFunctions, $database, $prefix, $config);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
