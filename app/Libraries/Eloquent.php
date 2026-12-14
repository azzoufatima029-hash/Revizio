<?php

namespace App\Libraries;

use Illuminate\Database\Capsule\Manager as Capsule;

class Eloquent
{
    private static bool $initialized = false;

    public static function init(): void
    {
        if (self::$initialized) {
            return;
        }

        $databaseConfig = config('Database');
        $database = $databaseConfig->default ?? [];

        $capsule = new Capsule();
        $capsule->addConnection([
            'driver'    => 'mysql',
            'host'      => $database['hostname'] ?? env('database.default.hostname', 'localhost'),
            'port'      => $database['port'] ?? (int) env('database.default.port', 3306),
            'database'  => $database['database'] ?? env('database.default.database', ''),
            'username'  => $database['username'] ?? env('database.default.username', ''),
            'password'  => $database['password'] ?? env('database.default.password', ''),
            'charset'   => $database['charset'] ?? 'utf8mb4',
            'collation' => $database['DBCollat'] ?? 'utf8mb4_unicode_ci',
            'prefix'    => $database['DBPrefix'] ?? env('database.default.DBPrefix', ''),
        ]);

        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        self::$initialized = true;
    }
}
