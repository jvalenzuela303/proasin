# Tienda online PROASIN (puntoproasin.cl): documento de diseño

Fecha: 2026-10-14

## 1. Objetivo y decisiones

Tienda online de artículos de aseo para `puntoproasin.cl` (WordPress en hosting cPanel TWD, plan de 5 GB).

| Tema | Decisión |
|---|---|
| Pago | Transferencia bancaria y pedido por WhatsApp. Sin pasarela por ahora; Webpay, Flow o Mercado Pago se agregan después. |
| Plataforma | WordPress + WooCommerce + Elementor gratis. El usuario no tiene Elementor Pro. |
| Entorno | Se construye directamente en el sitio real, sin staging. |
| Catálogo | Claude propone nombres y categorías desde las fotos; el usuario corrige y pone precios. |
| Plantilla | Kit Furnatur como referencia visual. Sus plantillas de header, footer, catálogo y producto exigen Elementor Pro, así que no se importan; se aproxima el look con el tema y CSS propio. |

## 2. Arquitectura

- **Tema:** liviano y compatible con WooCommerce (Astra o Blocksy, versión gratis), con CSS propio.
- **WooCommerce:** catálogo, carrito, pedidos. Moneda CLP, país Chile, IVA según el público (ver sección 7).
- **Elementor gratis:** solo para Inicio, Nosotros y Contacto.
- **Header, footer, tienda y ficha de producto:** salen del tema y de WooCommerce.
- **WhatsApp:** botón "Pedir por WhatsApp" en cada producto y en el carrito, más un ícono fijo en el header.
- **Pago:** pasarela de transferencia bancaria de WooCommerce, con instrucciones y datos de cuenta en la página de confirmación y en el correo del pedido.

## 3. Catálogo

Fuente: 112 fotos JPG (`IMG_7605` a `IMG_7717`, sin `IMG_7621`) de 3024x4032 px, unos 4 MB cada una.

- **Marcas propias PROASIN:** Cera Pro-Wax, LA-200, Kenmop, Kensilk, Car Clean, Jet Clean, Cristalux, Brizol, Cloro Hogar y la línea División Industrial (etiquetas manuscritas: Acid-clean, alcohol gel, LD-100, desodorantes).
- **Marcas de terceros:** Clorysol, Aqualimp, Clorox, Cif, Quix, Virginia, Fuzol, Popeye, OMO, Rinso, Soft, Ariel, Killer, Sapolio, Poett, Igenix.
- **Agrupación:** muchas fotos son el mismo producto en 5 L y 1 L, o en otros colores o aromas. Se agrupan como productos variables, lo que da unos 55 a 65 productos en lugar de 112.
- **Precio:** vacío o "consultar" hasta que el usuario lo entregue.

### Categorías

1. Ceras y mantenedores de pisos (Pro-Wax, Kenmop)
2. Desengrasantes y limpieza industrial (LA-200, Acid-clean, LD-100, División Industrial)
3. Cloros y desinfectantes (Cloro Hogar, Cloro Gel, Clorox, Igenix)
4. Cocina y lavalozas (Brizol, Quix, Virginia, Fuzol)
5. Ropa: detergentes y suavizantes (Jet Clean, Popeye, OMO, Rinso, Ariel, Soft)
6. Vidrios, muebles y multiuso (Cristalux, Cif, LustraMuebles)
7. Automotriz (Car Clean, Kensilk)
8. Piscinas (Clorysol)
9. Insecticidas y ambientadores (Killer, Sapolio, Poett)

### Tratamiento de imágenes

- Recorte cuadrado centrado en el producto, sobre fondo blanco o azul muy claro.
- Reducción de unos 4 MB a unos 150 KB (WebP o JPG optimizado).
- No se quita el fondo de forma perfecta; si se quiere un recorte profesional, se hace después con un servicio especializado.

## 4. Páginas

Inicio, Tienda, Categorías, Producto, Carrito, Finalizar compra, Nosotros, Contacto, Cómo comprar y despachos, Términos y privacidad.

## 5. Diseño visual

Estructura basada en el kit Furnatur: franja de título, tarjetas con fondo azul claro, mucho espacio en blanco, footer azul marino.

| Uso | Color |
|---|---|
| Azul marino de marca (header, footer, títulos) | `#0E2947` |
| Dorado de marca (botones y acentos) | `#FFB93D` (hover `#E6A020`) |
| Fondo de tarjetas y secciones | `#EEF2F8` |
| Texto | `#2B2B2B` |
| Fondo de página | `#FBFBFB` |
| Botones de WhatsApp | `#25D366` |

Paleta tomada del afiche de PROASIN (azul marino y dorado) en lugar del azul del kit Furnatur; decisión del usuario el 2026-10-14. Logo: escudo recortado del afiche, `assets/logo-escudo.png`.

- **Tipografía:** sans-serif de Google Fonts, parecida a la del kit (por ejemplo Rubik). La fuente exacta del kit no se confirmó.
- **Header:** logo PROASIN, menú (Inicio, Tienda, Nosotros, Contacto), buscador, carrito, ícono fijo de WhatsApp.
- **Inicio:** portada azul con mensaje y botón "Ver productos", 9 categorías como tarjetas con ícono, productos destacados (marcas propias), banda de confianza (Despacho, Pago por transferencia, Atención por WhatsApp) y cierre con contacto.
- **Tienda:** tarjetas cuadradas con foto, nombre, precio y "Agregar"; filtro por categoría.
- **Ficha de producto:** foto grande, selector de tamaño o aroma, precio, "Agregar al carrito" y "Pedir por WhatsApp".
- **Footer:** azul, con contacto, categorías y datos de pago y despacho.
- **No se replica del kit:** equipo, testimonios y blog.

## 6. Fases

1. **Base:** entrar al wp-admin, ver qué hay instalado, instalar WooCommerce y el tema, configurar CLP, Chile e IVA.
2. **Catálogo:** procesar las fotos, agrupar, crear categorías y productos.
3. **Diseño:** Inicio, Nosotros y Contacto; CSS de tienda y ficha; header y footer.
4. **Checkout:** instrucciones de transferencia, WhatsApp, correos de pedido.
5. **Cierre:** pruebas en celular, velocidad, SEO básico y cambio de contraseña de admin.

### Acceso al sitio

Una sola sesión de login con Playwright, sin reintentos. Si falla, se detiene el trabajo y se avisa al usuario, para no gatillar un bloqueo del hosting. Las credenciales no se guardan en este documento.

## 7. Datos pendientes del usuario

| Dato | Cuándo hace falta |
|---|---|
| WhatsApp de ventas: **+56 9 4055 7677 y +56 9 3581 4994** (confirmado, se usan los dos) | Hecho |
| Correo de contacto: **proasinchile@gmail.com** (confirmado) | Hecho |
| Logo: escudo del afiche `/home/jvalenzuela/Documentos/Proasin/Agosto.jpeg` | Hecho |
| Datos bancarios: banco, tipo y número de cuenta, RUT, titular | Fase 4 |
| Despacho: comunas, costo o retiro en local, compra mínima | Fase 4 |
| Público: **hogar y empresa** (según afiche); falta definir IVA incluido y factura | Fase 4 |
| Precios de los productos | Antes de publicar |

## 8. Riesgos

- **Contraseña de admin expuesta en el chat:** debe cambiarse al terminar.
- **Sitio real en construcción:** durante las fases 2 y 3 el sitio puede verse a medio armar para el público.
- **Nombres desde fotos:** algunas etiquetas manuscritas pueden estar mal leídas; el usuario valida la lista antes de cargarla.
- **Fotos de terceros:** revisar que las marcas revendidas se puedan mostrar con su nombre e imagen.
