# PROASIN

Tienda online de artículos de aseo de **PROASIN** en <https://puntoproasin.cl>. Este repositorio guarda el código y los datos con que se construye y se mantiene el sitio. No es el sitio completo: WordPress corre en un hosting cPanel (TWD) y aquí solo está lo que se carga o se ejecuta contra él.

## Sistema

| Tema | Detalle |
|---|---|
| Plataforma | WordPress + WooCommerce, con Elementor gratis para Inicio, Nosotros y Contacto |
| Tema | Liviano compatible con WooCommerce (Astra), con CSS propio |
| Moneda y país | CLP, Chile |
| Pago | Transferencia bancaria (BACS) y pedido por WhatsApp. No hay pasarela de pago |
| Despacho | Solo Región Metropolitana (la comuna se elige de una lista en el checkout) |
| Catálogo | Más de 140 productos publicados, agrupados en 9 categorías |
| Entorno | Se trabaja directo sobre el sitio real, sin staging |

Marca: azul marino `#0E2947`, dorado `#FFB93D` (hover `#E6A020`), fondo de tarjetas `#EEF2F8`, texto `#2B2B2B`, fondo de página `#FBFBFB`, WhatsApp `#25D366`.

## Estructura del repositorio

| Carpeta | Contenido |
|---|---|
| `snippets/` | Fragmentos PHP/HTML que se pegan en el sitio (plugin de snippets): banners, barra móvil, checkout por comuna, correos del pedido, WhatsApp según horario, SEO, redirecciones, rol "Revisor", precio por litro, galería con hover, selector de formato 1 L / 5 L, etc. |
| `tools/` | Scripts Python que hablan con la REST API de WooCommerce y procesan imágenes. Ver abajo. |
| `catalog/` | `catalog.json` (categorías y productos agrupados), versión previa a la revisión y fotos de revisión. |
| `assets/` | Logo y favicon. |
| `docs/superpowers/` | Diseño (`specs/`) y plan de implementación (`plans/`) de la tienda. |

No se versionan (ver `.gitignore`): `acceso.txt` y cualquier credencial, las fotos originales (`Fotos productos JPG/`), los zip, los Excel, `exports/`, `build/` (imágenes generadas) y `backups/` (respaldos del sitio antes de cada cambio masivo).

## Scripts (`tools/`)

Requieren Python 3 con `requests`, `Pillow` y `openpyxl`. Los que hablan con el sitio leen la conexión del entorno:

```bash
export WP_BASE=https://puntoproasin.cl
export WP_USER='<usuario admin>'
export WP_APP_PASSWORD='<contraseña de aplicación>'
```

La contraseña de aplicación se crea en wp-admin → Usuarios → Perfil → Application Passwords. No se guarda en ningún archivo del repo.

| Script | Para qué sirve |
|---|---|
| `wp.py` | Cliente REST mínimo (sesión con autenticación, GET/POST/PUT, subida de media). Lo usan los demás. |
| `process_images.py` | Convierte las fotos originales en imágenes cuadradas y livianas (WebP, máx. 1200 px) en `build/images/`. |
| `import_catalog.py` | Crea categorías y productos desde `catalog/catalog.json`. |
| `make_price_sheet.py` | Genera el Excel de precios para completar. |
| `cargar_precios_excel.py` | Carga a la tienda los precios del Excel. |
| `aplicar_cambios_16_11.py` | Aplica el Excel y las fotos nuevas del 16-11 (precios, fotos y productos nuevos en borrador). |
| `separar_formatos.py` | Separa productos variables 1 L / 5 L en un producto por formato. |
| `formatos_csv.py` | Genera los CSV equivalentes para el importador de WooCommerce. |
| `set_favoritos.py`, `set_mas_vendidos.py`, `set_secciones.py`, `set_resenas_restantes.py` | Etiquetas, reseñas y secciones de la portada. |
| `set_example_prices.py` | Precios de ejemplo (marcados con meta `_precio_ejemplo`). |
| `make_cutouts.py`, `make_cutouts_extra.py`, `make_banners.py` | Siluetas PNG y composición de los banners de portada. |
| `carrusel_snippet.php`, `mas_vendidos_snippet.php` | Snippets de portada generados junto a los scripts. |

Los scripts que modifican la tienda funcionan en dos pasos: sin argumentos solo **revisan** y muestran el plan; con `--aplicar` ejecutan, y guardan antes un respaldo en `backups/`. Revisar siempre primero.

## Reglas de negocio

- **Precios en conflicto:** si el Excel del cliente y la tienda difieren, se queda el precio **mayor**. No bajar un precio sin orden expresa.
- **Borradores:** un producto sin precio o sin foto queda en borrador y no se publica.
- **Respaldo y reversión:** cada actualización masiva deja un registro en `backups/` (por ejemplo `aplicado-16-11.json`) con lo creado y el estado previo.

## Estado

- 2026-11-23: se aplicó el Excel y las fotos del 16-11 (100 productos nuevos en borrador, 37 con foto nueva).
- 2026-11-30: se publicaron 73 productos completos; la tienda pasó de 68 a 141 publicados.
- Pendiente: 27 productos en borrador por falta de precio o foto, a la espera de datos del cliente.

## Contacto de la tienda

WhatsApp: +56 9 4055 7677 y +56 9 3581 4994. Correo: proasinchile@gmail.com.
