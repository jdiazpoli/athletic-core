<?php
declare(strict_types=1);

namespace AthleticCore\Tests;

use AthleticCore\Http\ErrorHttp;
use AthleticCore\Servicios\UsuarioServicio;
use PHPUnit\Framework\TestCase;

class UsuarioServicioTest extends TestCase
{
    private UsuarioServicio $servicio;

    protected function setUp(): void
    {
        $this->servicio = new UsuarioServicio(BaseDeDatosDePrueba::crear());
    }

    public function testRegistraYAutenticaConContrasenaCifrada(): void
    {
        $nuevo = $this->servicio->registrar('Camilo', 'Camilo@Correo.com', 'segura123');
        $this->assertSame('camilo@correo.com', $nuevo['correo']);
        $this->assertSame('CLIENTE', $this->servicio->autenticar('camilo@correo.com', 'segura123')['rol']);
    }

    public function testNoPermiteCorreoRepetido(): void
    {
        $this->servicio->registrar('Ana', 'ana@correo.com', 'segura123');
        $this->assertErrorHttp(409, fn() => $this->servicio->registrar('Ana 2', 'ana@correo.com', 'otra12345'));
    }

    public function testValidaCamposObligatoriosYLongitudDeContrasena(): void
    {
        $this->assertErrorHttp(422, fn() => $this->servicio->registrar('', 'a@b.co', 'segura123'));
        $this->assertErrorHttp(422, fn() => $this->servicio->registrar('Ana', 'no-es-correo', 'segura123'));
        $this->assertErrorHttp(422, fn() => $this->servicio->registrar('Ana', 'a@b.co', 'corta'));
    }

    public function testContrasenaIncorrectaDevuelve401(): void
    {
        $this->servicio->registrar('Ana', 'ana@correo.com', 'segura123');
        $this->assertErrorHttp(401, fn() => $this->servicio->autenticar('ana@correo.com', 'equivocada'));
    }

    private function assertErrorHttp(int $estado, callable $accion): void
    {
        try {
            $accion();
            $this->fail("Se esperaba un error $estado");
        } catch (ErrorHttp $e) {
            $this->assertSame($estado, $e->estado);
        }
    }
}
