<?php
declare(strict_types=1);

namespace AthleticCore\Servicios;

use AthleticCore\Http\ErrorHttp;
use PDO;

/** Registro e inicio de sesión de usuarios (RF-01, RF-02). La contraseña se guarda cifrada con password_hash. */
class UsuarioServicio
{
    public function __construct(private PDO $db)
    {
    }

    public function registrar(string $nombre, string $correo, string $password): array
    {
        $nombre = trim($nombre);
        $correo = mb_strtolower(trim($correo));

        if ($nombre === '' || $correo === '' || $password === '') {
            throw new ErrorHttp(422, 'Nombre, correo y contraseña son obligatorios.');
        }
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new ErrorHttp(422, 'El correo no es válido.');
        }
        if (mb_strlen($password) < 8) {
            throw new ErrorHttp(422, 'La contraseña debe tener al menos 8 caracteres.');
        }
        if ($this->buscarPorCorreo($correo) !== null) {
            throw new ErrorHttp(409, 'Ya existe una cuenta con ese correo.');
        }

        $consulta = $this->db->prepare(
            'INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES (:nombre, :correo, :hash, :rol)'
        );
        $consulta->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'hash'   => password_hash($password, PASSWORD_DEFAULT),
            'rol'    => 'CLIENTE',
        ]);

        return ['id_usuario' => (int)$this->db->lastInsertId(), 'nombre' => $nombre, 'correo' => $correo, 'rol' => 'CLIENTE'];
    }

    public function autenticar(string $correo, string $password): array
    {
        $usuario = $this->buscarPorCorreo(mb_strtolower(trim($correo)));
        if ($usuario === null || !password_verify($password, $usuario['password_hash'])) {
            throw new ErrorHttp(401, 'Correo o contraseña incorrectos.');
        }
        return [
            'id_usuario' => (int)$usuario['id_usuario'],
            'nombre'     => $usuario['nombre'],
            'correo'     => $usuario['correo'],
            'rol'        => $usuario['rol'],
        ];
    }

    private function buscarPorCorreo(string $correo): ?array
    {
        $consulta = $this->db->prepare('SELECT * FROM usuarios WHERE correo = :correo');
        $consulta->execute(['correo' => $correo]);
        $fila = $consulta->fetch();
        return $fila === false ? null : $fila;
    }
}
