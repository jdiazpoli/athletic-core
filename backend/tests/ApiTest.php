<?php
declare(strict_types=1);

namespace AthleticCore\Tests;

use AthleticCore\Controladores\Api;
use AthleticCore\Http\ErrorHttp;
use PHPUnit\Framework\TestCase;

class ApiTest extends TestCase
{
    private Api $api;

    protected function setUp(): void
    {
        $_SESSION = [];
        $this->api = new Api(BaseDeDatosDePrueba::crear());
    }

    public function testLaApiRespondeEstadoOk(): void
    {
        $this->assertSame('ok', $this->api->atender('GET', '/api/estado', [], [])['estado']);
    }

    public function testDetalleDeProductoPorRuta(): void
    {
        $respuesta = $this->api->atender('GET', '/api/productos/16', [], []);
        $this->assertSame('Guantes de boxeo 12 oz', $respuesta['producto']['nombre']);
        $this->assertSame(12.0, $respuesta['producto']['ficha_tecnica']['onzas']);
    }

    public function testRutaInexistenteDevuelve404(): void
    {
        $this->expectException(ErrorHttp::class);
        $this->api->atender('GET', '/api/no-existe', [], []);
    }

    public function testComprarSinSesionDevuelve401(): void
    {
        try {
            $this->api->atender('POST', '/api/pedidos', [], ['items' => [['id_producto' => 1, 'cantidad' => 1]]]);
            $this->fail('Debía pedir inicio de sesión');
        } catch (ErrorHttp $e) {
            $this->assertSame(401, $e->estado);
        }
    }

    public function testRegistroIniciaSesionYPermiteComprar(): void
    {
        $this->api->atender('POST', '/api/usuarios/registro', [], ['nombre' => 'Ana', 'correo' => 'ana@correo.com', 'password' => 'clave1234']);
        $pedido = $this->api->atender('POST', '/api/pedidos', [], ['items' => [['id_producto' => 3, 'cantidad' => 2]]])['pedido'];
        $this->assertSame(199800.0, $pedido['subtotal']);
        $this->assertStringStartsWith('SIM-', $pedido['referencia_pago']);
    }
}
