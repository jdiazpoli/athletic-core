<?php
declare(strict_types=1);

namespace AthleticCore\Repositorios;

use PDO;

/** Consultas del catálogo: categorías, listado con filtros y detalle de producto (RF-03, RF-04, RF-05). */
class ProductoRepositorio
{
    private const ORDENES = [
        'precio_asc'  => 'p.precio ASC',
        'precio_desc' => 'p.precio DESC',
        'nombre'      => 'p.nombre ASC',
    ];

    public function __construct(private PDO $db)
    {
    }

    public function categorias(): array
    {
        $sql = 'SELECT c.id_categoria, c.nombre, c.descripcion,
                       (SELECT COUNT(*) FROM productos p
                         WHERE p.id_categoria = c.id_categoria AND p.estado = \'ACTIVO\') AS total_productos
                  FROM categorias c
                 ORDER BY c.id_categoria';
        return array_map([$this, 'tiparCategoria'], $this->db->query($sql)->fetchAll());
    }

    /**
     * @param array{q?:string,categoria?:int|string,marca?:string,precio_min?:int|string,precio_max?:int|string,talla?:string,sabor?:string,orden?:string} $filtros
     */
    public function buscar(array $filtros = []): array
    {
        $condiciones = ["p.estado = 'ACTIVO'"];
        $valores = [];

        $texto = trim((string)($filtros['q'] ?? ''));
        if ($texto !== '') {
            $condiciones[] = '(LOWER(p.nombre) LIKE :q OR LOWER(p.marca) LIKE :q2)';
            $valores['q'] = $valores['q2'] = '%' . mb_strtolower($texto) . '%';
        }
        if (!empty($filtros['categoria'])) {
            $condiciones[] = 'p.id_categoria = :categoria';
            $valores['categoria'] = (int)$filtros['categoria'];
        }
        if (isset($filtros['precio_min']) && $filtros['precio_min'] !== '') {
            $condiciones[] = 'p.precio >= :precio_min';
            $valores['precio_min'] = (float)$filtros['precio_min'];
        }
        if (isset($filtros['precio_max']) && $filtros['precio_max'] !== '') {
            $condiciones[] = 'p.precio <= :precio_max';
            $valores['precio_max'] = (float)$filtros['precio_max'];
        }
        if (!empty($filtros['marca'])) {
            $condiciones[] = 'p.marca = :marca';
            $valores['marca'] = (string)$filtros['marca'];
        }
        if (!empty($filtros['talla'])) {
            $condiciones[] = 'f.talla LIKE :talla';
            $valores['talla'] = '%' . $filtros['talla'] . '%';
        }
        if (!empty($filtros['sabor'])) {
            $condiciones[] = 'LOWER(f.sabor) = :sabor';
            $valores['sabor'] = mb_strtolower((string)$filtros['sabor']);
        }

        $orden = self::ORDENES[$filtros['orden'] ?? ''] ?? 'p.id_producto ASC';
        $sql = 'SELECT p.id_producto, p.id_categoria, c.nombre AS categoria, p.nombre, p.marca,
                       p.precio, p.stock, p.imagen_url, f.talla, f.sabor, f.peso_kg, f.onzas
                  FROM productos p
                  JOIN categorias c ON c.id_categoria = p.id_categoria
             LEFT JOIN ficha_tecnica f ON f.id_producto = p.id_producto
                 WHERE ' . implode(' AND ', $condiciones) . '
              ORDER BY ' . $orden;

        $consulta = $this->db->prepare($sql);
        $consulta->execute($valores);
        return array_map([$this, 'tiparProducto'], $consulta->fetchAll());
    }

    public function detalle(int $id): ?array
    {
        $consulta = $this->db->prepare(
            'SELECT p.id_producto, p.id_categoria, c.nombre AS categoria, p.nombre, p.marca, p.precio,
                    p.stock, p.estado, p.imagen_url, f.tabla_nutricional_json, f.talla, f.peso_kg, f.onzas, f.sabor
               FROM productos p
               JOIN categorias c ON c.id_categoria = p.id_categoria
          LEFT JOIN ficha_tecnica f ON f.id_producto = p.id_producto
              WHERE p.id_producto = :id'
        );
        $consulta->execute(['id' => $id]);
        $fila = $consulta->fetch();
        if ($fila === false || $fila['estado'] !== 'ACTIVO') {
            return null;
        }
        $producto = $this->tiparProducto($fila);
        $producto['ficha_tecnica'] = [
            'tabla_nutricional' => $fila['tabla_nutricional_json'] ? json_decode($fila['tabla_nutricional_json'], true) : null,
            'talla'  => $fila['talla'],
            'peso_kg' => $fila['peso_kg'] !== null ? (float)$fila['peso_kg'] : null,
            'onzas'  => $fila['onzas'] !== null ? (float)$fila['onzas'] : null,
            'sabor'  => $fila['sabor'],
        ];
        unset($producto['talla'], $producto['sabor'], $producto['peso_kg'], $producto['onzas']);
        return $producto;
    }

    private function tiparCategoria(array $fila): array
    {
        $fila['id_categoria'] = (int)$fila['id_categoria'];
        $fila['total_productos'] = (int)$fila['total_productos'];
        return $fila;
    }

    private function tiparProducto(array $fila): array
    {
        return [
            'id_producto'  => (int)$fila['id_producto'],
            'id_categoria' => (int)$fila['id_categoria'],
            'categoria'    => $fila['categoria'],
            'nombre'       => $fila['nombre'],
            'marca'        => $fila['marca'],
            'precio'       => (float)$fila['precio'],
            'stock'        => (int)$fila['stock'],
            'imagen_url'   => $fila['imagen_url'],
            'talla'        => $fila['talla'] ?? null,
            'sabor'        => $fila['sabor'] ?? null,
            'peso_kg'      => isset($fila['peso_kg']) ? (float)$fila['peso_kg'] : null,
            'onzas'        => isset($fila['onzas']) ? (float)$fila['onzas'] : null,
        ];
    }
}
