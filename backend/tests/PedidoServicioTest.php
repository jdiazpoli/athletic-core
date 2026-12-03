<?php
declare(strict_types=1);

namespace AthleticCore\Tests;

use AthleticCore\Http\ErrorHttp;
use AthleticCore\Servicios\PedidoServicio;
use AthleticCore\Servicios\UsuarioServicio;
use PDO;
use PHPUnit\Framework\TestCase;

class PedidoServicioTest extends TestCase
{
    private PDO $db;
    private int $idUsuario;

    protected function setUp(): void
    {
        $this->db = BaseDeDatosDePrueba::crear();
        $this->idUsuario = (new UsuarioServicio($this->db))->registrar('Ana', 'ana@correo.com', 'segura123')['id_usuario'];
    }

    public function testCalculaTotalesConEnvio(): void
    {
        $this->assertSame(12000.0, PedidoServicio::totales(100000.0)['envio']);
        $this->assertSame(0.0, PedidoServicio::totales(250000.0)['envio']);
        $this->assertEqualsWithDelta(15966.39, PedidoServicio::totales(100000.0)['iva_incluido'], 0.01);
    }

    public function testCreaPedidoYDescuentaStock(): void
    {
        $pedido = (new PedidoServicio($this->db))->crear($this->idUsuario, [
            ['id_producto' => 6, 'cantidad' => 2],
            ['id_producto' => 15, 'cantidad' => 1],
        ]);
        $this->assertSame(179700.0, $pedido['subtotal']);
        $this->assertSame(191700.0, $pedido['total']);
        $this->assertSame(48, (int)$this->db->query('SELECT stock FROM productos WHERE id_producto = 6')->fetchColumn());
        $this->assertSame(2, (int)$this->db->query('SELECT COUNT(*) FROM detalle_pedido')->fetchColumn());
    }

    public function testNoPermiteComprarMasDelStock(): void
    {
        try {
            (new PedidoServicio($this->db))->crear($this->idUsuario, [['id_producto' => 17, 'cantidad' => 5]]);
            $this->fail('Debía rechazar la compra');
        } catch (ErrorHttp $e) {
            $this->assertSame(409, $e->estado);
        }
        $this->assertSame(3, (int)$this->db->query('SELECT stock FROM productos WHERE id_producto = 17')->fetchColumn());
        $this->assertSame(0, (int)$this->db->query('SELECT COUNT(*) FROM pedidos')->fetchColumn());
    }

    public function testNoDejaStockNegativoSiOtraCompraSeLlevaLaUltimaUnidad(): void
    {
        // Simula a otro cliente que compra las 3 unidades de los guantes justo después de que se revisó el stock.
        $this->db->exec("CREATE TRIGGER otra_compra AFTER INSERT ON pedidos BEGIN UPDATE productos SET stock = 0 WHERE id_producto = 17; END");
        try {
            (new PedidoServicio($this->db))->crear($this->idUsuario, [['id_producto' => 17, 'cantidad' => 1]]);
            $this->fail('Debía rechazar la compra');
        } catch (ErrorHttp $e) {
            $this->assertSame(409, $e->estado);
        }
        $this->db->exec('DROP TRIGGER otra_compra');
        $this->assertSame(3, (int)$this->db->query('SELECT stock FROM productos WHERE id_producto = 17')->fetchColumn());
        $this->assertSame(0, (int)$this->db->query('SELECT COUNT(*) FROM pedidos')->fetchColumn());
    }

    public function testCarritoVacioNoSePuedeComprar(): void
    {
        $this->expectException(ErrorHttp::class);
        (new PedidoServicio($this->db))->crear($this->idUsuario, []);
    }
}
