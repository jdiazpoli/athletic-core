-- Mismo esquema de database/01_crear_tablas.sql, adaptado a SQLite para las pruebas unitarias.
CREATE TABLE usuarios (
  id_usuario      INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre          TEXT NOT NULL,
  correo          TEXT NOT NULL UNIQUE,
  password_hash   TEXT NOT NULL,
  rol             TEXT NOT NULL DEFAULT 'CLIENTE',
  direccion_envio TEXT
);
CREATE TABLE categorias (
  id_categoria INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre       TEXT NOT NULL,
  descripcion  TEXT
);
CREATE TABLE productos (
  id_producto  INTEGER PRIMARY KEY AUTOINCREMENT,
  id_categoria INTEGER NOT NULL REFERENCES categorias(id_categoria),
  nombre       TEXT NOT NULL,
  marca        TEXT,
  precio       REAL NOT NULL,
  stock        INTEGER NOT NULL DEFAULT 0,
  estado       TEXT NOT NULL DEFAULT 'ACTIVO',
  imagen_url   TEXT
);
CREATE TABLE ficha_tecnica (
  id_ficha               INTEGER PRIMARY KEY AUTOINCREMENT,
  id_producto            INTEGER NOT NULL UNIQUE REFERENCES productos(id_producto),
  tabla_nutricional_json TEXT,
  talla                  TEXT,
  peso_kg                REAL,
  onzas                  REAL,
  sabor                  TEXT
);
CREATE TABLE pedidos (
  id_pedido       INTEGER PRIMARY KEY AUTOINCREMENT,
  id_usuario      INTEGER NOT NULL REFERENCES usuarios(id_usuario),
  fecha           TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total           REAL NOT NULL,
  estado_pedido   TEXT NOT NULL DEFAULT 'PENDIENTE',
  referencia_pago TEXT
);
CREATE TABLE detalle_pedido (
  id_detalle      INTEGER PRIMARY KEY AUTOINCREMENT,
  id_pedido       INTEGER NOT NULL REFERENCES pedidos(id_pedido),
  id_producto     INTEGER NOT NULL REFERENCES productos(id_producto),
  cantidad        INTEGER NOT NULL CHECK (cantidad > 0),
  precio_unitario REAL NOT NULL
);
