# ATHLETIC CORE – Catálogo virtual deportivo

Tienda virtual de nutrición deportiva, indumentaria, equipamiento y deportes de contacto.
Proyecto del módulo **Proyecto – Desarrollo de Software en Equipos (TSPi)**, Politécnico Grancolombiano.
SubGrupo 14 · Tutora: Natalia Martínez · Ciclo 1: 02/11/2026 – 13/12/2026

## Equipo

| Rol TSPi | Integrante | Iniciales |
|---|---|---|
| Team Leader | Daniela Escobar Gutiérrez | DEG |
| Development Manager | Camilo Echavarria Vanegas | CEV |
| Planning Manager | Omar Fonseca Avellaneda | OFA |
| Planning Manager | Jose David Galeano Diaz | JOD |
| Quality/Process Manager | Maria Paula Ducuara Ruiz | MDR |
| Support Manager | Jennifer Díaz García | JDG |

## Arquitectura (3 capas)

| Capa | Tecnología | Carpeta |
|---|---|---|
| Presentación | HTML, CSS y JavaScript (web responsiva, mobile-first) | `frontend/` |
| Lógica de negocio | API REST en PHP: AuthService, CatalogService, CartOrderService, PaymentService | `backend/` |
| Persistencia | Base de datos relacional MySQL: usuarios, categorias, productos, ficha_tecnica, pedidos, detalle_pedido | `database/` |

Tecnologías elegidas por votación del equipo (encuesta del 23/11/2026). Ambiente local gratuito: XAMPP (Apache + PHP + MySQL). Pruebas unitarias con PHPUnit.

Pagos: Mercado Pago / PayU en modo de pruebas (sandbox).

## Prototipo del catálogo (ciclo 1)

| Página | Qué muestra | Requerimientos |
|---|---|---|
| Inicio (`index.html`) | Buscador, las 4 líneas de producto y un destacado por línea | RF-03 |
| Catálogo (`catalogo.html`) | 20 productos; búsqueda por nombre o marca; filtros por línea, marca, precio, talla y sabor; orden por precio o nombre | RF-03, RF-04, RF-07 |
| Ficha (`producto.html`) | Precio, stock, ficha técnica, información nutricional, imagen ampliable y compra con cantidad y talla | RF-05, RF-06, RF-08 |
| Carrito (`carrito.html`) | Cantidades, subtotal, IVA incluido, envío y total; compra con pago simulado | RF-09, RF-10 (simulado) |
| Ingreso (`ingresar.html`) | Registro e inicio de sesión con contraseña cifrada | RF-01 |

Pendientes para los siguientes ciclos: perfil y direcciones (RF-02), pasarela real en modo de pruebas y correo de confirmación (RF-10, RF-11) y panel administrativo (RF-12, RF-13).

API REST: `GET /api/categorias`, `GET /api/productos` (filtros `q`, `categoria`, `marca`, `precio_min`, `precio_max`, `talla`, `sabor`, `orden`), `GET /api/productos/{id}`, `POST /api/usuarios/registro`, `POST /api/usuarios/login`, `POST /api/usuarios/logout`, `GET /api/usuarios/sesion`, `POST /api/pedidos`.

Diseño: basado en la plantilla gratuita «Agent Wave» de MotionSites (fondo negro, video de fondo en la portada, titular grande con Inter e Instrument Serif autoalojadas en `frontend/fonts`, botones de vidrio y metal líquido, un solo naranja). Mientras no haya fotos de los productos, cada tarjeta muestra la medida real del producto (2 lb, 12 oz, S a XL); para poner una foto se guarda en `frontend/img/productos/` y se actualiza `imagen_url` en la tabla `productos`. El video de la portada se carga desde internet; sin conexión se ve un degradado naranja sobre negro.

El pago es simulado (referencia `SIM-...`): valida el stock, registra el pedido y descuenta el inventario. La conexión con la pasarela en modo de pruebas queda para el ciclo 5.

### Cómo verlo en tu computador

No hace falta Composer para ver el prototipo. Con XAMPP (PHP 8.1 o superior y MySQL):

1. Prende MySQL en el panel de XAMPP.
2. Abre la Shell de XAMPP, entra a la carpeta `database` y carga los tres archivos:
   ```
   mysql -u root -h 127.0.0.1 < 01_crear_tablas.sql
   mysql -u root -h 127.0.0.1 < 02_datos_iniciales.sql
   mysql -u root -h 127.0.0.1 athletic_core < 03_productos.sql
   ```
   El 03 lleva el nombre de la base porque no trae `USE`: las pruebas también lo cargan en SQLite.
3. En la carpeta `backend`: `copy config\config.example.php config\config.local.php`. Si tu MySQL tiene clave, ponla en `db_clave`.
4. En la carpeta `backend`: `php -S localhost:8000 public/index.php` (fuera de la Shell de XAMPP: `C:\xampp\php\php.exe -S localhost:8000 public/index.php`).
5. Abre `http://localhost:8000`. El mismo servidor entrega las páginas y la API.

Composer solo se necesita para correr las pruebas con PHPUnit.

## Cómo ejecutar las pruebas

```bash
./scripts/run-tests.sh        # Linux / Mac / Git Bash
scripts\run-tests.bat         # Windows
```

Las pruebas usan una base SQLite en memoria con los mismos 20 productos, así que no necesitan MySQL. Las mismas pruebas se ejecutan automáticamente en GitHub (pestaña **Actions**) en cada pull request.

## Reglas de trabajo

Ramas, pull requests y registro TSPi: ver [CONTRIBUTING.md](CONTRIBUTING.md).
Ambiente de pruebas: ver [docs/ambiente-pruebas.md](docs/ambiente-pruebas.md).

### Fotos de producto

Las fotos vienen de Wikimedia Commons (licencias libres) y se cargan desde internet. El origen de cada una está en `frontend/creditos.html`, enlazado desde el pie de página. Si no hay conexión o una foto falla, la página muestra la ilustración del producto que está en `frontend/img/productos/`. Para cambiar una foto basta con actualizar `imagen_url` en la tabla `productos`.
