<?php
declare(strict_types=1);

namespace AthleticCore\Servicios;

use AthleticCore\Http\ErrorHttp;
use PDO;
use Throwable;

/**
 * Checkout del prototipo: valida el stock, calcula el total y registra el pedido.
 * El pago se simula (referencia SIM-...) mientras se integra la pasarela en modo de pruebas.
 */
class PedidoServicio
{
    public const IVA = 0.19;
    public const ENVIO = 12000.0;
    public const ENVIO_GRATIS_DESDE = 200000.0;

    public function __construct(private PDO $db)
    {
    }

    /** Calcula subtotal, IVA, envío y total. Los precios del catálogo ya incluyen IVA. */
    public static function totales(float $subtotal): array
    {
        $envio = $subtotal >= self::ENVIO_GRATIS_DESDE || $subtotal == 0.0 ? 0.0 : self::ENVIO;
        $iva = round($subtotal - $subtotal / (1 + self::IVA), 2);
        return ['subtotal' => $subtotal, 'iva_incluido' => $iva, 'envio' => $envio, 'total' => $subtotal + $envio];
    }

    /** @param list<array{id_producto:int|string,cantidad:int|string}> $items */
    public function crear(int $idUsuario, array $items): array
    {
        if ($items === []) {
            throw new ErrorHttp(422, 'El carrito está vacío.');
        }

        $this->db->beginTransaction();
        try {
            $lineas = [];
            $subtotal = 0.0;
            $consultaProducto = $this->db->prepare(
                "SELECT id_producto, nombre, precio, stock FROM productos WHERE id_producto = :id AND estado = 'ACTIVO'"
            );
            foreach ($items as $item) {
                $cantidad = (int)($item['cantidad'] ?? 0);
                if ($cantidad < 1) {
                    throw new ErrorHttp(422, 'Cada producto debe tener al menos 1 unidad.');
                }
                $consultaProducto->execute(['id' => (int)($item['id_producto'] ?? 0)]);
                $producto = $consultaProducto->fetch();
                if ($producto === false) {
                    throw new ErrorHttp(404, 'Uno de los productos ya no está disponible.');
                }
                if ((int)$producto['stock'] < $cantidad) {
                    throw new ErrorHttp(409, sprintf('No hay suficiente stock de %s (quedan %d).', $producto['nombre'], $producto['stock']));
                }
                $lineas[] = ['producto' => $producto, 'cantidad' => $cantidad];
                $subtotal += (float)$producto['precio'] * $cantidad;
            }

            $totales = self::totales($subtotal);
            $referencia = 'SIM-' . strtoupper(bin2hex(random_bytes(4)));

            $this->db->prepare(
                'INSERT INTO pedidos (id_usuario, total, estado_pedido, referencia_pago) VALUES (:usuario, :total, :estado, :referencia)'
            )->execute(['usuario' => $idUsuario, 'total' => $totales['total'], 'estado' => 'PENDIENTE', 'referencia' => $referencia]);
            $idPedido = (int)$this->db->lastInsertId();

            $insertarDetalle = $this->db->prepare(
                'INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES (:pedido, :producto, :cantidad, :precio)'
            );
            // Solo descuenta si todavía alcanza: si otra compra se llevó las unidades entre la consulta y este paso, no actualiza nada.
            $descontarStock = $this->db->prepare('UPDATE productos SET stock = stock - :cantidad WHERE id_producto = :producto AND stock >= :minimo');
            foreach ($lineas as $linea) {
                $insertarDetalle->execute([
                    'pedido'   => $idPedido,
                    'producto' => $linea['producto']['id_producto'],
                    'cantidad' => $linea['cantidad'],
                    'precio'   => $linea['producto']['precio'],
                ]);
                $descontarStock->execute(['cantidad' => $linea['cantidad'], 'producto' => $linea['producto']['id_producto'], 'minimo' => $linea['cantidad']]);
                if ($descontarStock->rowCount() !== 1) {
                    throw new ErrorHttp(409, sprintf('Otra compra se llevó las últimas unidades de %s. Revisa tu carrito.', $linea['producto']['nombre']));
                }
            }

            $this->db->commit();
            return ['id_pedido' => $idPedido, 'referencia_pago' => $referencia, 'estado_pedido' => 'PENDIENTE'] + $totales;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
