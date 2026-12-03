# Tienda online PROASIN Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Dejar `puntoproasin.cl` funcionando como tienda WooCommerce con ~55-65 productos, pago por transferencia y pedido por WhatsApp.

**Architecture:** Un único login con Playwright en wp-admin para crear una Application Password. Desde ahí, todo lo que admite REST (plugins, ajustes de WooCommerce, categorías, productos, páginas, media) se hace con scripts Python contra `/wp-json`. Lo que no admite REST (instalar tema, CSS adicional, snippet PHP) se hace con Playwright en el wp-admin.

**Tech Stack:** WordPress, WooCommerce, Elementor (gratis), tema Astra, Python 3 (`requests`, `Pillow`, opcional `rembg`), Playwright MCP.

## Global Constraints

- Spec: `docs/superpowers/specs/2026-10-14-tienda-proasin-design.md`
- Moneda CLP, país Chile.
- Colores (afiche PROASIN): azul marino `#0E2947`, dorado `#FFB93D` (hover `#E6A020`), tinte `#EEF2F8`, texto `#2B2B2B`, fondo `#FBFBFB`, WhatsApp `#25D366`.
- WhatsApp: `56940557677` y `56935814994`. Correo: `proasinchile@gmail.com`. Logo: `assets/logo-escudo.png`.
- Pago: transferencia bancaria (BACS) y WhatsApp. Sin pasarela.
- Una sola sesión de login con Playwright, sin reintentos. Si falla, detenerse y avisar al usuario.
- No escribir la contraseña de admin en ningún archivo del proyecto. Los scripts leen `WP_USER` y `WP_APP_PASSWORD` del entorno.
- Los precios quedan vacíos hasta que el usuario los entregue; los productos se crean en estado `draft` hasta tener precio, salvo que el usuario pida publicarlos como "consultar".
- La carpeta no es un repositorio git: no hay pasos de commit.

## File Structure

- `tools/process_images.py`: lee `Fotos productos JPG/`, escribe `build/images/<IMG_xxxx>.webp`.
- `tools/wp.py`: cliente REST mínimo (sesión con auth, GET/POST/PUT, subida de media).
- `tools/import_catalog.py`: crea categorías y productos desde `catalog/catalog.json`.
- `catalog/catalog.json`: catálogo agrupado (lo revisa el usuario).
- `build/images/`: imágenes optimizadas (se puede borrar al terminar).
- `docs/superpowers/plans/`: este plan.

---

### Task 1: Acceso y Application Password

**Files:**
- Create: ninguno (el secreto va solo en variables de entorno de la sesión)

**Interfaces:**
- Produces: variables `WP_USER`, `WP_APP_PASSWORD`, `WP_BASE=https://puntoproasin.cl` para las tareas siguientes.

- [ ] **Step 1: Comprobar que el sitio responde, sin autenticar**

Run: `curl -s -o /dev/null -w "%{http_code}\n" https://puntoproasin.cl/wp-json/`
Expected: `200`. Si no es 200, detenerse y avisar al usuario.

- [ ] **Step 2: Login único con Playwright**

Abrir `https://puntoproasin.cl/wp-admin/` con `mcp__plugin_playwright_playwright__browser_navigate`. Pedir al usuario el usuario y la contraseña actuales si no están a mano en la conversación. Completar el formulario una sola vez. Si aparece error de credenciales, captcha, bloqueo o 2FA: **detenerse** y avisar al usuario. No reintentar.

- [ ] **Step 3: Crear la Application Password**

En el wp-admin ir a Usuarios → Perfil → "Application Passwords", nombre `claude-tienda`, pulsar "Add New Application Password" y copiar el valor mostrado. Exportarlo en la sesión de shell:

```bash
export WP_BASE=https://puntoproasin.cl
export WP_USER='<usuario admin>'
export WP_APP_PASSWORD='<valor copiado>'
```

- [ ] **Step 4: Verificar la autenticación REST**

Run: `curl -s -u "$WP_USER:$WP_APP_PASSWORD" "$WP_BASE/wp-json/wp/v2/users/me" | python3 -c "import sys,json; print(json.load(sys.stdin)['name'])"`
Expected: el nombre del usuario admin. Si falla, revisar si el hosting bloquea REST o la cabecera `Authorization`; avisar al usuario antes de seguir.

---

### Task 2: Inventario del sitio e instalación de plugins y tema

**Files:**
- Create: `tools/wp.py`

**Interfaces:**
- Produces: `tools/wp.py` con `class WP` y los métodos:
  - `WP.from_env() -> WP`
  - `get(path, **params) -> dict | list`
  - `post(path, payload: dict) -> dict`
  - `put(path, payload: dict) -> dict`
  - `upload_media(file_path: str, title: str) -> int` (devuelve el id del media)

- [ ] **Step 1: Escribir el cliente**

```python
# tools/wp.py
import os
import mimetypes
import requests


class WP:
    def __init__(self, base, user, app_password):
        self.base = base.rstrip("/") + "/wp-json"
        self.s = requests.Session()
        self.s.auth = (user, app_password)

    @classmethod
    def from_env(cls):
        return cls(os.environ["WP_BASE"], os.environ["WP_USER"], os.environ["WP_APP_PASSWORD"])

    def _check(self, r):
        if not r.ok:
            raise RuntimeError(f"{r.request.method} {r.url} -> {r.status_code}: {r.text[:300]}")
        return r.json()

    def get(self, path, **params):
        return self._check(self.s.get(self.base + path, params=params, timeout=60))

    def post(self, path, payload):
        return self._check(self.s.post(self.base + path, json=payload, timeout=120))

    def put(self, path, payload):
        return self._check(self.s.put(self.base + path, json=payload, timeout=120))

    def upload_media(self, file_path, title):
        mime = mimetypes.guess_type(file_path)[0] or "application/octet-stream"
        with open(file_path, "rb") as f:
            r = self.s.post(
                self.base + "/wp/v2/media",
                data=f.read(),
                headers={
                    "Content-Type": mime,
                    "Content-Disposition": f'attachment; filename="{os.path.basename(file_path)}"',
                },
                timeout=300,
            )
        media = self._check(r)
        self.put(f"/wp/v2/media/{media['id']}", {"title": title, "alt_text": title})
        return media["id"]
```

- [ ] **Step 2: Inventariar el sitio**

```bash
cd /home/jvalenzuela/Desarollo/proasin && python3 -I -c "
import sys; sys.path.insert(0,'tools')
from wp import WP
w=WP.from_env()
print('plugins:',[(p['plugin'],p['status']) for p in w.get('/wp/v2/plugins')])
print('pages:',[(p['id'],p['slug'],p['status']) for p in w.get('/wp/v2/pages',per_page=50)])
print('posts:',len(w.get('/wp/v2/posts',per_page=50)))
print('theme:',[(t['stylesheet'],t['status']) for t in w.get('/wp/v2/themes')])
"
```
Expected: lista de plugins, páginas y tema activo. Mostrar el resultado al usuario. Si ya hay contenido real publicado, preguntar antes de borrar o reemplazar algo.

- [ ] **Step 3: Instalar y activar plugins**

```bash
python3 -I -c "
import sys; sys.path.insert(0,'tools')
from wp import WP
w=WP.from_env()
for slug in ['woocommerce','elementor','code-snippets']:
    r=w.post('/wp/v2/plugins',{'slug':slug,'status':'active'})
    print(slug, r['status'])
"
```
Expected: tres líneas con `active`. Si algún plugin ya estaba instalado, el POST fallará con "already installed": en ese caso activar con `w.put('/wp/v2/plugins/<plugin>', {'status':'active'})`.

- [ ] **Step 4: Instalar el tema Astra con Playwright**

En el wp-admin: Apariencia → Temas → Añadir nuevo → buscar "Astra" → Instalar → Activar. Verificar:

Run: `python3 -I -c "import sys; sys.path.insert(0,'tools'); from wp import WP; print([t['stylesheet'] for t in WP.from_env().get('/wp/v2/themes', status='active')])"`
Expected: `['astra']`

---

### Task 3: Ajustes de WooCommerce (CLP, Chile, transferencia)

**Files:**
- Create: ninguno

**Interfaces:**
- Consumes: `WP` de `tools/wp.py`. La API `/wc/v3` acepta la Application Password por HTTPS.

- [ ] **Step 1: Moneda, país y decimales**

```bash
python3 -I -c "
import sys; sys.path.insert(0,'tools')
from wp import WP
w=WP.from_env()
def s(g,i,v): w.put(f'/wc/v3/settings/{g}/{i}',{'value':v})
s('general','woocommerce_currency','CLP')
s('general','woocommerce_default_country','CL')
s('general','woocommerce_price_num_decimals','0')
s('general','woocommerce_currency_pos','left')
s('general','woocommerce_price_thousand_sep','.')
s('general','woocommerce_price_decimal_sep',',')
print({i['id']:i['value'] for i in w.get('/wc/v3/settings/general') if i['id'] in ('woocommerce_currency','woocommerce_default_country','woocommerce_price_num_decimals')})
"
```
Expected: `{'woocommerce_currency': 'CLP', 'woocommerce_default_country': 'CL', 'woocommerce_price_num_decimals': '0'}`

- [ ] **Step 2: Activar transferencia bancaria**

La cuenta bancaria real todavía no está entregada (spec, sección 7, fase 4). Activar el método con instrucciones genéricas y completar los datos después:

```bash
python3 -I -c "
import sys; sys.path.insert(0,'tools')
from wp import WP
w=WP.from_env()
r=w.put('/wc/v3/payment_gateways/bacs',{'enabled':True,'title':'Transferencia bancaria',
 'description':'Realiza tu pedido y te enviaremos los datos para transferir por WhatsApp o correo. Despachamos al confirmar el pago.'})
print(r['id'], r['enabled'])
"
```
Expected: `bacs True`

- [ ] **Step 3: Cuando el usuario entregue los datos bancarios**

Rellenar la cuenta en WooCommerce → Ajustes → Pagos → Transferencia bancaria → Detalles de la cuenta (por UI con Playwright, porque la API no expone las cuentas). Verificar en la página de confirmación de un pedido de prueba.

---

### Task 4: Procesar las imágenes

**Files:**
- Create: `tools/process_images.py`
- Create: `build/images/` (salida)

**Interfaces:**
- Produces: `build/images/IMG_xxxx.webp` por cada `IMG_xxxx.jpg`, lado mayor 1200 px, calidad 80.

- [ ] **Step 1: Probar rembg en 5 fotos**

```bash
python3 -m pip install --user pillow "rembg[cpu]" 2>&1 | tail -2
```
Si la instalación falla o el modelo no se puede descargar, saltar a Step 3 sin `--cutout`.

- [ ] **Step 2: Escribir el script**

```python
# tools/process_images.py
import argparse
import io
import pathlib
from PIL import Image

SRC = pathlib.Path("Fotos productos JPG")
OUT = pathlib.Path("build/images")
BG = (251, 251, 251)  # #FBFBFB
MAX_SIDE = 1200


def process(path, cutout):
    im = Image.open(path).convert("RGB")
    im.thumbnail((MAX_SIDE, MAX_SIDE))
    if cutout:
        from rembg import remove
        rgba = Image.open(io.BytesIO(remove(_to_png(im)))).convert("RGBA")
        canvas = Image.new("RGB", rgba.size, BG)
        canvas.paste(rgba, mask=rgba.split()[3])
        im = canvas
    out = OUT / (path.stem + ".webp")
    im.save(out, "WEBP", quality=80, method=6)
    return out


def _to_png(im):
    buf = io.BytesIO()
    im.save(buf, "PNG")
    return buf.getvalue()


if __name__ == "__main__":
    ap = argparse.ArgumentParser()
    ap.add_argument("--cutout", action="store_true", help="quitar fondo con rembg")
    ap.add_argument("--limit", type=int, default=0)
    a = ap.parse_args()
    OUT.mkdir(parents=True, exist_ok=True)
    files = sorted(SRC.glob("*.jpg"))
    if a.limit:
        files = files[: a.limit]
    for f in files:
        o = process(f, a.cutout)
        print(o, o.stat().st_size // 1024, "KB")
```

- [ ] **Step 3: Probar con 5 fotos y mirar el resultado**

Run: `cd /home/jvalenzuela/Desarollo/proasin && python3 -I tools/process_images.py --cutout --limit 5`
Expected: 5 líneas `build/images/IMG_76xx.webp <n> KB`, con n menor a 250. Abrir 2 o 3 con Read y comprobar a ojo que el producto quedó entero y sin restos del fondo. Si el recorte es malo (bordes comidos, tapas cortadas), repetir sin `--cutout` y usar esas versiones: la foto original en WebP sobre la tarjeta.

- [ ] **Step 4: Procesar las 112**

Run: `python3 -I tools/process_images.py --cutout` (o sin `--cutout` si se descartó en Step 3)
Expected: 112 archivos en `build/images/`.

Run: `ls build/images | wc -l && du -sh build/images`
Expected: `112` y un tamaño total bastante menor que 466 MB (esperable: menos de 30 MB).

---

### Task 5: Catálogo agrupado

**Files:**
- Create: `catalog/catalog.json`

**Interfaces:**
- Produces: `catalog/catalog.json` con esta forma, consumida por `tools/import_catalog.py`:

```json
{
  "categories": ["Ceras y mantenedores de pisos", "..."],
  "products": [
    {
      "name": "Cera líquida Pro-Wax Brillo Intenso",
      "category": "Ceras y mantenedores de pisos",
      "brand": "PROASIN",
      "images": ["IMG_7605", "IMG_7617"],
      "variations": [{"attribute": "Tamaño", "value": "5 L"}, {"attribute": "Tamaño", "value": "1 L"}],
      "featured": true
    }
  ]
}
```

- [ ] **Step 1: Agrupar las 112 fotos**

Con las hojas de contactos ya vistas (marcas y variantes en el spec, sección 3), asignar cada `IMG_xxxx` a un producto. Reglas:
- Misma marca y producto en 5 L y 1 L → un producto con atributo `Tamaño`.
- Mismo producto en otro aroma o color → atributo `Aroma` o `Color`.
- Fotos casi idénticas (mismo ángulo, mismo producto) → la primera es la imagen principal y las otras van a la galería.
- Etiquetas manuscritas ilegibles: nombre genérico "División Industrial – <contenido leído>" y marcarlo con `"needs_review": true`.
- `featured: true` solo para marcas propias PROASIN.

- [ ] **Step 2: Validar la estructura**

```bash
python3 -I -c "
import json,glob,os
c=json.load(open('catalog/catalog.json'))
cats=set(c['categories'])
used=[i for p in c['products'] for i in p['images']]
have={os.path.basename(f)[:-5] for f in glob.glob('build/images/*.webp')}
print('productos:',len(c['products']),'categorias:',len(cats))
print('categoria invalida:',[p['name'] for p in c['products'] if p['category'] not in cats])
print('sin imagen procesada:',sorted(set(used)-have))
print('fotos sin asignar:',sorted(have-set(used)))
print('duplicadas:',sorted({i for i in used if used.count(i)>1}))
"
```
Expected: `categoria invalida: []`, `sin imagen procesada: []`, `fotos sin asignar: []`, `duplicadas: []`.

- [ ] **Step 3: Revisión del usuario**

Mostrar al usuario una tabla `nombre | categoría | fotos | variantes` y los marcados `needs_review`. Aplicar sus correcciones a `catalog/catalog.json` y repetir Step 2. **No seguir a la Task 6 sin su visto bueno.**

---

### Task 6: Importar categorías y productos

**Files:**
- Create: `tools/import_catalog.py`

**Interfaces:**
- Consumes: `WP` de `tools/wp.py`; `catalog/catalog.json`; `build/images/*.webp`.
- Produces: categorías WooCommerce y productos `variable` en estado `draft`.

- [ ] **Step 1: Escribir el importador**

```python
# tools/import_catalog.py
import json
import pathlib
import sys

sys.path.insert(0, "tools")
from wp import WP

IMG = pathlib.Path("build/square")


def main(limit=0):
    w = WP.from_env()
    cat = json.load(open("catalog/catalog.json"))

    existing = {c["name"]: c["id"] for c in w.get("/wc/v3/products/categories", per_page=100)}
    for name in cat["categories"]:
        if name not in existing:
            existing[name] = w.post("/wc/v3/products/categories", {"name": name})["id"]

    done = {p["name"] for p in w.get("/wc/v3/products", per_page=100, status="any")}
    products = cat["products"][:limit] if limit else cat["products"]
    for p in products:
        if p["name"] in done:
            print("ya existe:", p["name"])
            continue
        media = [w.upload_media(str(IMG / f"{i}.webp"), p["name"]) for i in p["images"]]
        attrs = {}
        for v in p.get("variations", []):
            attrs.setdefault(v["attribute"], []).append(v["value"])
        body = {
            "name": p["name"],
            "type": "variable" if attrs else "simple",
            "status": "draft",
            "featured": bool(p.get("featured")),
            "categories": [{"id": existing[p["category"]]}],
            "images": [{"id": m} for m in media],
            "short_description": f"Marca: {p['brand']}" if p.get("brand") else "",
            "attributes": [
                {"name": n, "visible": True, "variation": True, "options": o}
                for n, o in attrs.items()
            ],
        }
        created = w.post("/wc/v3/products", body)
        for n, opts in attrs.items():
            for o in opts:
                w.post(f"/wc/v3/products/{created['id']}/variations",
                       {"attributes": [{"name": n, "option": o}]})
        print("creado:", created["id"], p["name"])


if __name__ == "__main__":
    main(int(sys.argv[1]) if len(sys.argv) > 1 else 0)
```

- [ ] **Step 2: Probar con 3 productos**

Run: `cd /home/jvalenzuela/Desarollo/proasin && python3 -I tools/import_catalog.py 3`
Expected: 3 líneas `creado: <id> <nombre>`. Abrir uno en wp-admin y comprobar que tiene imagen, categoría y variaciones.

- [ ] **Step 3: Importar el resto**

Run: `python3 -I tools/import_catalog.py`
Expected: una línea por producto (`ya existe:` para los 3 de la prueba). Si el hosting corta por tiempo, volver a ejecutar: el script es idempotente.

- [ ] **Step 4: Contar**

Run: `python3 -I -c "import sys; sys.path.insert(0,'tools'); from wp import WP; w=WP.from_env(); print(len(w.get('/wc/v3/products', per_page=100, status='any')))"`
Expected: igual al número de productos de `catalog/catalog.json` (si pasa de 100, paginar con `page=2`).

---

### Task 7: Diseño, páginas y WhatsApp (revisado 2026-10-14)

Se divide en 7a (marca, CSS, WhatsApp) y 7b (páginas, menú, inicio). Sin Elementor Pro: las páginas se arman con bloques de WordPress (Gutenberg) por REST, que es más estable que Elementor por API.

**Files:**
- Consume: `assets/logo-escudo.png`, `tools/wp.py`.

**Interfaces:**
- Produces: logo del sitio, 2 snippets activos en Code Snippets (`PROASIN estilos`, `PROASIN WhatsApp`), páginas y menú.

#### 7a: marca, estilos y WhatsApp

- [ ] **Step 1: Logo.** Subir `assets/logo-escudo.png` con `WP.upload_media`, y asignarlo con `PUT /wp/v2/settings {"site_logo": <media_id>}`. Si Astra no lo toma, Apariencia → Personalizar → Identidad del sitio con Playwright.
- [ ] **Step 2: Título y descripción del sitio.** `PUT /wp/v2/settings {"title":"PROASIN","description":"Soluciones de aseo para hogar y empresa"}`.
- [ ] **Step 3: Snippet de estilos.** Crear por la API de Code Snippets (`POST /code-snippets/v1/snippets`, comprobar la ruta con `GET /wp-json/` si difiere) un snippet PHP global y activo, con este código:

```php
add_action('wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Rubik:wght@400;500;600;700&display=swap" rel="stylesheet">';
    echo '<style id="proasin-css">
:root{--pa-navy:#0E2947;--pa-gold:#FFB93D;--pa-gold-dark:#E6A020;--pa-tint:#EEF2F8;--pa-text:#2B2B2B;--pa-bg:#FBFBFB;--pa-wa:#25D366;--ast-global-color-0:#0E2947;--ast-global-color-1:#FFB93D}
body{background:var(--pa-bg);color:var(--pa-text);font-family:"Rubik",sans-serif}
h1,h2,h3,h4{color:var(--pa-navy);font-family:"Rubik",sans-serif}
.site-header,.main-header-bar,.ast-primary-header-bar,.ast-builder-menu-1 .sub-menu{background:var(--pa-navy)!important}
.main-header-menu a,.ast-header-woo-cart a,.ast-site-identity a,.ast-header-account-wrap a{color:#fff!important}
.main-header-menu a:hover{color:var(--pa-gold)!important}
.custom-logo-link img{max-height:64px;width:auto}
.woocommerce ul.products li.product .woocommerce-loop-product__link img{background:var(--pa-tint);aspect-ratio:1/1;object-fit:contain;padding:8px;border-radius:8px}
.woocommerce ul.products li.product .woocommerce-loop-product__title{color:var(--pa-navy);font-weight:500}
.woocommerce ul.products li.product .button,.woocommerce a.button.alt,.woocommerce button.button.alt,.wp-block-button__link{background:var(--pa-gold);color:var(--pa-navy);border:0;border-radius:6px;font-weight:600}
.woocommerce ul.products li.product .button:hover,.woocommerce a.button.alt:hover,.woocommerce button.button.alt:hover,.wp-block-button__link:hover{background:var(--pa-gold-dark);color:var(--pa-navy)}
.woocommerce-products-header,.ast-archive-description{background:var(--pa-navy);color:#fff;padding:28px 20px;text-align:center}
.woocommerce-products-header h1{color:#fff;margin:0}
.site-footer,.site-footer .ast-builder-grid-row,.ast-small-footer{background:var(--pa-navy)!important;color:#fff}
.site-footer a{color:var(--pa-gold)}
.pa-band{background:var(--pa-tint);padding:28px 16px}
.pa-hero{background:var(--pa-navy);color:#fff;padding:56px 20px;text-align:center}
.pa-hero h1,.pa-hero h2{color:#fff}
.pa-card{background:#fff;border:1px solid #dfe6f0;border-radius:10px;padding:18px}
.proasin-wa{display:inline-block;background:var(--pa-wa);color:#fff!important;padding:12px 20px;font-weight:600;text-decoration:none;border-radius:6px;margin-top:12px}
.proasin-wa:hover{filter:brightness(.92)}
.proasin-wa-float{position:fixed;right:18px;bottom:18px;z-index:999;background:var(--pa-wa);color:#fff!important;border-radius:999px;padding:14px 18px;font-weight:700;text-decoration:none;box-shadow:0 4px 12px rgba(0,0,0,.25)}
</style>';
});
```
- [ ] **Step 4: Snippet de WhatsApp.** Segundo snippet PHP global y activo (`PROASIN WhatsApp`):

```php
function proasin_wa_url($text) {
    return 'https://wa.me/56940557677?text=' . rawurlencode($text);
}
add_action('woocommerce_after_add_to_cart_button', function () {
    global $product;
    $url = proasin_wa_url('Hola, quiero pedir: ' . $product->get_name() . ' ' . get_permalink($product->get_id()));
    echo '<a class="proasin-wa" target="_blank" rel="noopener" href="' . esc_url($url) . '">Pedir por WhatsApp</a>';
});
add_action('woocommerce_proceed_to_checkout', function () {
    echo '<a class="proasin-wa" target="_blank" rel="noopener" href="' . esc_url(proasin_wa_url('Hola, quiero hacer un pedido desde puntoproasin.cl')) . '">Pedir por WhatsApp</a>';
});
add_action('wp_footer', function () {
    echo '<a class="proasin-wa-float" target="_blank" rel="noopener" href="' . esc_url(proasin_wa_url('Hola, quiero consultar por sus productos')) . '">WhatsApp</a>';
});
```
- [ ] **Step 5: Verificar con Playwright** (sesión admin abierta; no hacer login de nuevo): abrir `https://puntoproasin.cl/`, capturar pantalla y comprobar: header azul marino con el escudo, botón flotante verde de WhatsApp, y que no haya errores de PHP en pantalla. Si el snippet rompe el sitio, desactivarlo de inmediato por API y reportarlo.

#### 7b: páginas, menú e inicio

- [ ] **Step 6: Páginas** (por `POST /wp/v2/pages`, `status: publish`, contenido en bloques Gutenberg): `Inicio`, `Nosotros`, `Contacto`, `Cómo comprar y despachos`, `Términos y privacidad`. Datos: WhatsApp +56 9 4055 7677 y +56 9 3581 4994 (enlaces `wa.me/56940557677` y `wa.me/56935814994`), correo proasinchile@gmail.com, "Hogar y empresa", "Envíos rápidos en la Región Metropolitana". No inventar precios, ofertas, dirección ni horarios.
- [ ] **Step 7: Inicio.** Bloques: portada `pa-hero` ("Soluciones de aseo para tu hogar y tu empresa", botón dorado "Ver productos" a `/tienda/`), cuadrícula de las 9 categorías con enlaces a `/categoria-producto/<slug>/`, bloque de productos destacados de WooCommerce, banda `pa-band` con tres puntos ("Envíos rápidos en la Región Metropolitana", "Pago por transferencia", "Atención por WhatsApp") y cierre con contacto.
- [ ] **Step 8: Portada y menú.** `PUT /wp/v2/settings {"show_on_front":"page","page_on_front":<id Inicio>}`. Crear menú `Principal` (`POST /wp/v2/menus`) con ítems Inicio, Tienda, Nosotros, Contacto, Cómo comprar (`POST /wp/v2/menu-items`) y asignarlo a la ubicación primaria del tema.
- [ ] **Step 9: Verificar.** Playwright a 1280 px y 390 px de ancho: Inicio, Contacto y `/tienda/`. Sin scroll horizontal, menú visible, enlaces de WhatsApp correctos. La tienda estará vacía hasta publicar productos (están en borrador sin precio): es lo esperado.

### Task 7c: Rediseño tipo Puntolimpieza con marca PROASIN (2026-10-14)

Decisión del usuario: formato inspirado en puntolimpieza.cl (solo colores y estructura; no copiar imágenes, textos ni logo), mezclado con la marca PROASIN. Incluye: barra azul superior con buscador, menú de categorías en una fila, carrusel de destacados. NO incluye preguntas frecuentes ni newsletter.

**Paleta final:** azul vivo `#0062EE` (barra superior, botones, enlaces), azul marino PROASIN `#0E2947` (títulos y pie), dorado `#FFB93D` solo en acentos pequeños (insignias, subrayado al pasar el mouse), fondo `#FFFFFF`, gris `#F7F7F7` para secciones, rojo `#DD1D1D` para insignias de oferta, WhatsApp `#25D366`, texto `#2B2B2B`. Tipografía: Cabin (Google Fonts).

- [ ] **Step 1: Barra superior** azul `#0062EE` con el texto "Envíos rápidos en la Región Metropolitana · Pedidos por WhatsApp +56 9 4055 7677" (enlace `wa.me/56940557677`), insertada con el hook `astra_header_before` o `astra_body_top` en un snippet PHP nuevo `PROASIN estructura`.
- [ ] **Step 2: Encabezado blanco** con el escudo, nombre PROASIN y carrito; texto en azul marino. Debajo, una fila con buscador de productos grande (formulario `get_product_search_form()` o formulario GET con `post_type=product`) con botón azul.
- [ ] **Step 3: Menú de categorías en una fila** bajo el buscador: las 9 categorías de WooCommerce (`get_terms('product_cat')`, excluir `uncategorized`), enlaces con `get_term_link`; en celular, fila con scroll horizontal.
- [ ] **Step 4: Carrusel de destacados** en Inicio: el bloque de productos destacados con scroll horizontal por CSS (`display:flex; overflow-x:auto; scroll-snap-type:x mandatory`), tarjetas de ancho fijo, botón azul "Agregar al carrito", insignia roja para ofertas.
- [ ] **Step 5: Reemplazar el CSS del snippet 'PROASIN estilos' (id 5)** por la paleta final y Cabin, conservando las clases `pa-*`, `proasin-wa*` y lo marcado `/*pa-extra*/` que siga siendo útil. Arreglar los huecos verticales de las tarjetas de categorías de Inicio. Pie en azul marino.
- [ ] **Step 6: Verificar** con capturas a 1280 px y 390 px de Inicio, `/tienda/` y Contacto. Sin scroll horizontal de página, buscador y categorías visibles, texto legible, escudo visible sobre el encabezado blanco.

### Task 8: Verificación y cierre

**Files:**
- Create: ninguno

- [ ] **Step 1: Verificar que la tienda carga**

Run: `for u in / /tienda/ /carrito/ /finalizar-compra/ /contacto/; do echo "$u $(curl -s -o /dev/null -w '%{http_code}' https://puntoproasin.cl$u)"; done`
Expected: `200` en todas. Si alguna da 404, guardar los enlaces permanentes en Ajustes → Enlaces permanentes y repetir.

- [ ] **Step 2: Pedido de prueba**

Con Playwright en el sitio público: agregar un producto al carrito, ir a finalizar compra con transferencia, y comprobar que llega el correo del pedido y que los botones de WhatsApp abren `wa.me` con el mensaje. Esto necesita al menos un producto con precio y publicado: pedir uno al usuario o ponerle precio de prueba y volver a dejarlo en borrador.

- [ ] **Step 3: Celular y velocidad**

Capturas con Playwright a 390x844 de Inicio, Tienda y Producto. Revisar que no haya scroll horizontal y que los botones se vean completos.

- [ ] **Step 4: Publicar con precios**

Cuando el usuario entregue precios, actualizar cada producto y pasarlo a `publish` (en lote con `PUT /wc/v3/products/<id>`).

- [ ] **Step 5: Seguridad**

Pedir al usuario cambiar la contraseña de admin y revocar la Application Password `claude-tienda` (Usuarios → Perfil → Application Passwords → Revocar). Borrar `build/images/` si ya no se necesita.
