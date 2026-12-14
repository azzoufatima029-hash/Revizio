<?php

namespace App\Libraries;

use Illuminate\Database\Capsule\Manager as Capsule;

class Eloquent
{
    // Empêche l'initialisation d'Eloquent plusieurs fois.
    private static bool $initialized = false;

    // Configure Eloquent avec la base MySQL utilisée par CodeIgniter.
    public static function init(): void
    {
        if (self::$initialized) {
            return;
        }

        // 1. Lit la configuration de la base déclarée dans CodeIgniter.
        $databaseConfig = config('Database');
        $database = $databaseConfig->default ?? [];

        // 2. Crée une capsule Eloquent et lui fournit les paramètres de connexion.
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

        // 3. Rend cette connexion disponible pour tous les modèles Eloquent.
        $capsule->setAsGlobal();

        // 4. Active Eloquent afin que les relations puissent être utilisées.
        $capsule->bootEloquent();

        self::$initialized = true;
    }
}
