<?php
declare(strict_types=1);

namespace AthleticCore\Config;

use PDO;

/**
 * Conexión a la base de datos con PDO.
 * Los datos de acceso se leen de config/config.local.php (no se sube a GitHub).
 * Las pruebas unitarias inyectan su propia conexión con Database::usar().
 */
class Database
{
    private static ?PDO $conexion = null;

    public static function conectar(): PDO
    {
        if (self::$conexion === null) {
            $config = require __DIR__ . '/../../config/config.local.php';
            $dsn = $config['dsn'] ?? sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $config['db_host'],
                $config['db_port'],
                $config['db_nombre']
            );
            self::$conexion = new PDO($dsn, $config['db_usuario'] ?? null, $config['db_clave'] ?? null);
            self::configurar(self::$conexion);
        }
        return self::$conexion;
    }

    public static function usar(PDO $conexion): void
    {
        self::configurar($conexion);
        self::$conexion = $conexion;
    }

    private static function configurar(PDO $conexion): void
    {
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
}
