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

        $database = config('Database')->default;

        $capsule = new Capsule();
        $capsule->addConnection([
            'driver'    => 'mysql',
            'host'      => $database['hostname'],
            'port'      => $database['port'] ?? 3306,
            'database'  => $database['database'],
            'username'  => $database['username'],
            'password'  => $database['password'],
            'charset'   => $database['charset'] ?? 'utf8mb4',
            'collation' => $database['DBCollat'] ?? 'utf8mb4_unicode_ci',
            'prefix'    => $database['DBPrefix'] ?? '',
        ]);

        $capsule->setAsGlobal();
        $capsule->bootEloquent();

        self::$initialized = true;
    }
}
