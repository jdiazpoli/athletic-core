<?php
declare(strict_types=1);

namespace AthleticCore\Controladores;

use AthleticCore\Http\ErrorHttp;
use AthleticCore\Repositorios\ProductoRepositorio;
use AthleticCore\Servicios\PedidoServicio;
use AthleticCore\Servicios\UsuarioServicio;
use PDO;

/**
 * Rutas de la API REST. Cada método recibe los parámetros de la ruta, la consulta y el cuerpo JSON
 * y devuelve un arreglo que index.php convierte a JSON.
 */
class Api
{
    /** @var array<string, string> patrón => método */
    private const RUTAS = [
        'GET /api/estado'                => 'estado',
        'GET /api/categorias'            => 'categorias',
        'GET /api/productos'             => 'productos',
        'GET /api/productos/(\d+)'       => 'producto',
        'POST /api/usuarios/registro'    => 'registro',
        'POST /api/usuarios/login'       => 'login',
        'POST /api/usuarios/logout'      => 'logout',
        'GET /api/usuarios/sesion'       => 'sesion',
        'POST /api/pedidos'              => 'pedido',
    ];

    public function __construct(private PDO $db)
    {
    }

    public function atender(string $metodo, string $ruta, array $consulta, array $cuerpo): array
    {
        foreach (self::RUTAS as $patron => $accion) {
            if (preg_match('#^' . $patron . '$#', $metodo . ' ' . $ruta, $partes)) {
                array_shift($partes);
                return $this->$accion($consulta, $cuerpo, ...$partes);
            }
        }
        throw new ErrorHttp(404, 'Ruta no encontrada.');
    }

    private function estado(): array
    {
        return ['aplicacion' => 'ATHLETIC CORE', 'estado' => 'ok'];
    }

    private function categorias(): array
    {
        return ['categorias' => (new ProductoRepositorio($this->db))->categorias()];
    }

    private function productos(array $consulta): array
    {
        $productos = (new ProductoRepositorio($this->db))->buscar($consulta);
        return ['total' => count($productos), 'productos' => $productos];
    }

    private function producto(array $consulta, array $cuerpo, string $id): array
    {
        $producto = (new ProductoRepositorio($this->db))->detalle((int)$id);
        if ($producto === null) {
            throw new ErrorHttp(404, 'Producto no encontrado.');
        }
        return ['producto' => $producto];
    }

    private function registro(array $consulta, array $cuerpo): array
    {
        $usuario = (new UsuarioServicio($this->db))->registrar(
            (string)($cuerpo['nombre'] ?? ''),
            (string)($cuerpo['correo'] ?? ''),
            (string)($cuerpo['password'] ?? '')
        );
        $_SESSION['usuario'] = $usuario;
        return ['usuario' => $usuario];
    }

    private function login(array $consulta, array $cuerpo): array
    {
        $usuario = (new UsuarioServicio($this->db))->autenticar(
            (string)($cuerpo['correo'] ?? ''),
            (string)($cuerpo['password'] ?? '')
        );
        $_SESSION['usuario'] = $usuario;
        return ['usuario' => $usuario];
    }

    private function logout(): array
    {
        $_SESSION = [];
        return ['ok' => true];
    }

    private function sesion(): array
    {
        return ['usuario' => $_SESSION['usuario'] ?? null];
    }

    private function pedido(array $consulta, array $cuerpo): array
    {
        $usuario = $_SESSION['usuario'] ?? null;
        if ($usuario === null) {
            throw new ErrorHttp(401, 'Inicia sesión para finalizar la compra.');
        }
        $pedido = (new PedidoServicio($this->db))->crear((int)$usuario['id_usuario'], (array)($cuerpo['items'] ?? []));
        return ['pedido' => $pedido];
    }
}
