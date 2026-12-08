<?php
declare(strict_types=1);

namespace AthleticCore\Tests;

use AthleticCore\Repositorios\ProductoRepositorio;
use PHPUnit\Framework\TestCase;

class ProductoRepositorioTest extends TestCase
{
    private ProductoRepositorio $repo;

    protected function setUp(): void
    {
        $this->repo = new ProductoRepositorio(BaseDeDatosDePrueba::crear());
    }

    public function testElCatalogoTiene20ProductosEn4Categorias(): void
    {
        $this->assertCount(20, $this->repo->buscar());
        $categorias = $this->repo->categorias();
        $this->assertCount(4, $categorias);
        $this->assertSame(5, $categorias[0]['total_productos']);
    }

    public function testBusquedaBasicaPorPalabraClave(): void
    {
        $resultado = $this->repo->buscar(['q' => 'guantes']);
        $this->assertCount(2, $resultado);
    }

    public function testBusquedaNoDistingueMayusculas(): void
    {
        $this->assertCount(2, $this->repo->buscar(['q' => 'PROTEÍNA']));
    }

    public function testFiltroPorCategoriaYRangoDePrecio(): void
    {
        $resultado = $this->repo->buscar(['categoria' => 3, 'precio_min' => 100000, 'precio_max' => 250000]);
        $this->assertSame(['Mancuernas hexagonales 10 kg (par)', 'Kettlebell 12 kg'], array_column($resultado, 'nombre'));
    }

    public function testFiltroPorTallaYSabor(): void
    {
        $this->assertCount(3, $this->repo->buscar(['talla' => 'XL']));
        $this->assertSame('Proteína Whey Core 2 lb', $this->repo->buscar(['sabor' => 'chocolate'])[0]['nombre']);
    }

    public function testFiltroPorMarca(): void
    {
        $this->assertCount(4, $this->repo->buscar(['marca' => 'Strike Gear']));
    }

    public function testOrdenPorPrecio(): void
    {
        $precios = array_column($this->repo->buscar(['orden' => 'precio_asc']), 'precio');
        $ordenados = $precios;
        sort($ordenados);
        $this->assertSame($ordenados, $precios);
    }

    public function testDetalleIncluyeFichaTecnicaNutricional(): void
    {
        $producto = $this->repo->detalle(1);
        $this->assertSame(24, $producto['ficha_tecnica']['tabla_nutricional']['proteina_g']);
        $this->assertNull($this->repo->detalle(999));
    }
}
