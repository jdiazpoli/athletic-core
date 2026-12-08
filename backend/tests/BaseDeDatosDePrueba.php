<?php
declare(strict_types=1);

namespace AthleticCore\Tests;

use PDO;

/** Crea una base SQLite en memoria con el esquema y los 20 productos del catálogo. */
final class BaseDeDatosDePrueba
{
    public static function crear(): PDO
    {
        $db = new PDO('sqlite::memory:');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec(file_get_contents(__DIR__ . '/esquema_sqlite.sql'));
        foreach (['02_datos_iniciales.sql', '03_productos.sql'] as $archivo) {
            $sql = file_get_contents(__DIR__ . '/../../database/' . $archivo);
            $db->exec(preg_replace('/^USE .*;$/m', '', $sql));
        }
        return $db;
    }
}
