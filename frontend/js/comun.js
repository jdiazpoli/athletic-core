// Funciones compartidas por todas las páginas: API, carrito, formato de precios, encabezado y tarjetas.

const API = {
  async pedir(ruta, opciones = {}) {
    const respuesta = await fetch(`/api${ruta}`, {
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      ...opciones,
      body: opciones.body ? JSON.stringify(opciones.body) : undefined,
    });
    const datos = await respuesta.json().catch(() => ({}));
    if (!respuesta.ok) throw new Error(datos.error || 'No se pudo completar la solicitud.');
    return datos;
  },
  get(ruta) { return this.pedir(ruta); },
  post(ruta, body) { return this.pedir(ruta, { method: 'POST', body }); },
};

const pesos = new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 });
const precio = (valor) => pesos.format(valor);

// El carrito vive en el navegador (localStorage) hasta que el cliente confirma la compra.
const Carrito = {
  clave: 'athletic-core-carrito',
  leer() {
    try { return JSON.parse(localStorage.getItem(this.clave)) || []; } catch { return []; }
  },
  guardar(items) {
    try { localStorage.setItem(this.clave, JSON.stringify(items)); } catch { /* navegador sin almacenamiento */ }
    actualizarContador();
  },
  agregar(producto, cantidad) {
    const items = this.leer();
    const existente = items.find((i) => i.id_producto === producto.id_producto);
    if (existente) existente.cantidad = Math.min(existente.cantidad + cantidad, producto.stock);
    else items.push({ id_producto: producto.id_producto, nombre: producto.nombre, precio: producto.precio, imagen_url: producto.imagen_url, stock: producto.stock, cantidad });
    this.guardar(items);
  },
  cambiar(id, cantidad) {
    const items = this.leer().map((i) => (i.id_producto === id ? { ...i, cantidad } : i)).filter((i) => i.cantidad > 0);
    this.guardar(items);
  },
  vaciar() { this.guardar([]); },
  unidades() { return this.leer().reduce((s, i) => s + i.cantidad, 0); },
};

function escapar(texto) {
  const div = document.createElement('div');
  div.textContent = texto ?? '';
  return div.innerHTML;
}

function actualizarContador() {
  const contador = document.getElementById('contador-carrito');
  if (contador) contador.textContent = Carrito.unidades();
}

// Lo que se ve en el recuadro del producto mientras no haya foto: su medida real (peso, onzas, tallas).
function medida(p) {
  const enNombre = (p.nombre || '').match(/(\d+(?:,\d+)?)\s?(lb|kg|g|m|oz)\b/i);
  if (p.onzas) return `${p.onzas} oz`;
  if (enNombre) return `${enNombre[1]} ${enNombre[2]}`;
  if (p.peso_kg) return `${p.peso_kg.toLocaleString('es-CO')} kg`;
  if (p.talla) { const t = p.talla.split(', '); return t.length > 1 ? `${t[0]} a ${t[t.length - 1]}` : t[0]; }
  return (p.categoria || '').split(' ')[0];
}

// Foto del producto: si es una foto de internet y no carga, se reemplaza por la ilustración del producto.
function imagenProducto(p, extra = '') {
  if (!p.imagen_url) return '';
  const real = /^https?:/.test(p.imagen_url);
  return `<img src="${escapar(p.imagen_url)}" alt="${escapar(p.nombre)}" width="800" height="800" loading="lazy"${real ? ` class="foto-real" data-respaldo="img/productos/${p.id_producto}.svg"` : ''} ${extra}>`;
}

function fotoProducto(p, etiqueta = '') {
  const foto = imagenProducto(p);
  return `<div class="foto-producto" data-slot="producto-${p.id_producto}" data-alt="${escapar(p.nombre)}">${foto}
    <span class="medida">${escapar(medida(p))}${etiqueta ? `<small>${escapar(etiqueta)}</small>` : ''}</span></div>`;
}

const ICONO_MARCA = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="1.5" y="8" width="3.2" height="8" rx="1.2"/><rect x="5.2" y="5.5" width="3.6" height="13" rx="1.4"/><rect x="8.8" y="10.9" width="6.4" height="2.2" rx="1.1"/><rect x="15.2" y="5.5" width="3.6" height="13" rx="1.4"/><rect x="19.3" y="8" width="3.2" height="8" rx="1.2"/></svg>';

async function pintarEncabezado(paginaActiva) {
  const actual = (href) => (href === paginaActiva ? ' aria-current="page"' : '');
  if (!document.querySelector('.grain')) document.body.insertAdjacentHTML('afterbegin', '<div class="grain" aria-hidden="true"></div>');
  const encabezado = document.createElement('div');
  encabezado.className = 'nav';
  encabezado.setAttribute('role', 'banner');
  encabezado.innerHTML = `
    <a class="saltar" href="#contenido-principal">Saltar al contenido</a>
    <div class="barra">
      <a class="marca aparece aparece--escala" style="--d:.08s" href="index.html" aria-label="ATHLETIC CORE, inicio">${ICONO_MARCA}Athletic<span>Core</span></a>
      <nav class="pildoras" id="menu-principal" aria-label="Principal">
        <a class="pildora aparece aparece--escala" style="--d:.16s" href="catalogo.html"${actual('catalogo.html')}>Catálogo</a>
        <a class="pildora aparece aparece--suave" style="--d:.28s" href="catalogo.html?categoria=1">Nutrición</a>
        <a class="pildora aparece aparece--escala" style="--d:.40s" href="catalogo.html?categoria=3">Pesas</a>
        <a class="pildora aparece aparece--suave" style="--d:.52s" href="catalogo.html?categoria=4">Contacto</a>
        <a class="pildora solo-movil" href="carrito.html">Ver carrito</a>
      </nav>
      <div class="acceso-nav aparece aparece--escala" style="--d:.34s">
        <a class="btn btn--vidrio ocultar-movil" href="carrito.html"${actual('carrito.html')}>Carrito<span class="contador" id="contador-carrito">0</span></a>
        <span id="zona-usuario"><a class="btn btn--solido" href="ingresar.html"${actual('ingresar.html')}>Ingresar</a></span>
        <button class="hamburguesa" type="button" aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir menú"><span></span></button>
      </div>
    </div>`;
  document.body.prepend(encabezado);
  const principal = document.querySelector('main');
  if (principal) principal.id = principal.id || 'contenido-principal';

  // Menú de pantalla completa en el celular.
  const boton = encabezado.querySelector('.hamburguesa');
  const cerrarMenu = () => { document.body.classList.remove('menu-abierto'); boton.setAttribute('aria-expanded', 'false'); boton.setAttribute('aria-label', 'Abrir menú'); };
  boton.addEventListener('click', () => {
    const abierto = document.body.classList.toggle('menu-abierto');
    boton.setAttribute('aria-expanded', String(abierto));
    boton.setAttribute('aria-label', abierto ? 'Cerrar menú' : 'Abrir menú');
  });
  encabezado.querySelectorAll('.pildora').forEach((a) => a.addEventListener('click', cerrarMenu));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') cerrarMenu(); });
  matchMedia('(min-width: 901px)').addEventListener('change', (e) => { if (e.matches) cerrarMenu(); });

  if (!document.querySelector('.pie')) {
    const pie = document.createElement('footer');
    pie.className = 'pie';
    pie.innerHTML = `<div class="container">
      <p class="marca-grande">Athletic <em>Core</em></p>
      <nav class="pie-enlaces" aria-label="Pie de página"><a href="catalogo.html">Catálogo</a><a href="carrito.html">Carrito</a><a href="ingresar.html">Mi cuenta</a><a href="creditos.html">Créditos de las fotos</a></nav>
      <small>Prototipo del catálogo virtual del SubGrupo 14, Politécnico Grancolombiano. Los pagos están en modo de prueba y no se cobra nada.</small>
    </div>`;
    document.body.append(pie);
  }
  actualizarContador();
  activarEntradas();

  try {
    const { usuario } = await API.get('/usuarios/sesion');
    if (usuario) {
      document.getElementById('zona-usuario').innerHTML =
        `<button class="btn btn--vidrio" type="button" id="salir" title="Cerrar la sesión de ${escapar(usuario.nombre)}">Salir (${escapar(usuario.nombre.split(' ')[0])})</button>`;
      document.getElementById('salir').addEventListener('click', async () => {
        await API.post('/usuarios/logout');
        location.reload();
      });
    }
    return usuario;
  } catch {
    return null;
  }
}

// Las entradas animadas quedan fijas al terminar; si el navegador no anima, se muestran de una vez.
function activarEntradas() {
  const elementos = document.querySelectorAll('.aparece');
  elementos.forEach((el) => el.addEventListener('animationend', () => el.classList.add('listo'), { once: true }));
  requestAnimationFrame(() => requestAnimationFrame(() => {
    const anima = [...elementos].some((el) => el.getAnimations?.().some((a) => a.playState === 'running' || a.playState === 'finished'));
    if (!anima) elementos.forEach((el) => el.classList.add('listo'));
  }));
}

function tarjetaProducto(p) {
  return `
    <a class="tarjeta" href="producto.html?id=${p.id_producto}">
      ${fotoProducto(p, p.categoria)}
      <div class="info">
        <span class="etiqueta">${escapar(p.marca)}</span>
        <span class="nombre">${escapar(p.nombre)}</span>
        <span class="pie-tarjeta">
          <span class="precio">${precio(p.precio)}</span>
          ${p.stock > 0 && p.stock <= 5 ? `<span class="aviso-stock">Quedan ${p.stock}</span>` : ''}
        </span>
      </div>
    </a>`;
}

function esqueletos(n) {
  return Array.from({ length: n }, () => '<div class="esqueleto" aria-hidden="true"></div>').join('');
}

// Ranuras de foto: si una imagen no carga, se quita y queda la medida del producto.
document.addEventListener('error', (e) => {
  const img = e.target;
  if (img.tagName !== 'IMG') return;
  if (img.dataset.respaldo) { img.src = img.dataset.respaldo; img.classList.remove('foto-real'); delete img.dataset.respaldo; return; }
  if (img.parentElement?.hasAttribute('data-slot')) img.remove();
}, true);
